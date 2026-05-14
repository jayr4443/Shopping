<?php
include '../db/db_connection.php';
header('Content-Type: application/json');

ldapget($conn);

function ldapget($conn)
{
    $adServer = "CBKHIAD.cbkhi.group.local";
    $ldap = ldap_connect($adServer);

    if (!$ldap) {
        echo json_encode(['status' => 'error', 'message' => "Failed to connect to LDAP server"]);
        exit;
    }

    // Collect raw input (without trimming or sanitizing)
    $username = $_POST['un'] ?? '';
    $password = $_POST['up'] ?? '';

    // Input validation
    if ($username === '' || $password === '') {
        echo json_encode(['status' => 'error', 'message' => 'Username and password are required.']);
        exit;
    }

    $ldaprdn = $username . '@cbkhi.group.local';

    ldap_set_option($ldap, LDAP_OPT_PROTOCOL_VERSION, 3);
    ldap_set_option($ldap, LDAP_OPT_REFERRALS, 0);

    // Bind
    $bind = @ldap_bind($ldap, $ldaprdn, $password);

    if (!$bind) {
        echo json_encode([
            'status' => 'error',
            'message' => 'LDAP bind failed. Incorrect username or password.qwerewqrewrtewt',
            'ldap_error' => ldap_error($ldap),
            'debug' => [
                'username' => $username,
                'ldaprdn' => $ldaprdn,
                // 'password' => $password // ? Only for DEV debugging, remove in prod
            ]
        ]);
        exit;
    }

    $filter = "(sAMAccountName=$username)";
    $baseDN = "dc=cbkhi,dc=group,dc=local";
    $attributes = ["samaccountname", "cn", "displayname", "mail", "department", "telephonenumber"];
    $search = ldap_search($ldap, $baseDN, $filter, $attributes);

    if (!$search) {
        echo json_encode(['status' => 'error', 'message' => 'LDAP search failed.']);
        exit;
    }

    $entries = ldap_get_entries($ldap, $search);

    if ($entries["count"] <= 0) {
        echo json_encode(['status' => 'error', 'message' => 'User not found in LDAP.']);
        exit;
    }

    $user = $entries[0];
    $samaccountname = $user["samaccountname"][0] ?? '';
    $cn = $user["cn"][0] ?? '';
    $mail = $user["mail"][0] ?? '';
    $displayname = $user["displayname"][0] ?? '';
    $department = $user["department"][0] ?? '';
    $telephone = $user["telephonenumber"][0] ?? '';

    // Check if user already exists in DB
    $stmt = $conn->prepare("SELECT id, employee_no,telephone, level, status FROM users WHERE username = ?");
    $stmt->bind_param("s", $samaccountname);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (strtolower($row["status"]) !== 'active') {
            echo json_encode(['status' => 'error', 'message' => "Account is {$row['status']}"]);
            exit;
        }

        $response = [
            "id" => $row["id"],
            "employee_no" => $row["employee_no"],
            "username" => $samaccountname,
            "email" => $mail,
            "display_name" => $displayname,
            "department" => $department,
            "telephone" => $row["telephone"],
            "level" => $row["level"],
            "status" => $row["status"]
        ];


        echo json_encode(['status' => 'success', 'message' => 'Login successful', 'data' => $response]);
    } else {
        // Insert new user
        $level = 'User';
        $status = 'active';
        $employeeNo = null;

        $insert = $conn->prepare("INSERT INTO users (username, employee_no, level, status, email, display_name, department, telephone) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $insert->bind_param("ssssssss", $samaccountname, $employeeNo, $level, $status, $mail, $displayname, $department, $telephone);

        if ($insert->execute()) {
            $response = [
                "id" => $insert->insert_id,
                "employee_no" => $employeeNo,
                "username" => $samaccountname,
                "email" => $mail,
                "display_name" => $displayname,
                "department" => $department,
                "telephone" => $telephone,
                "level" => $level,
                "status" =>  $status
            ];


            echo json_encode(['status' => 'success', 'message' => 'Account created and login successful.', 'data' => $response]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to insert new user.', 'mysql_error' => $conn->error]);
        }

        $insert->close();
    }

    $stmt->close();
    $conn->close();
    ldap_unbind($ldap);
}
