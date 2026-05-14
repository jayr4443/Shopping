<?php
include '../db/db_connection.php';

$action = $_POST['action'];
switch ($action) {
    case 'getReservations':
        getReservations($conn);
        break;
    case 'changeStatus':
        changeStatus($conn);
        break;
    default:
        # code...
        break;
}
function changeStatus($conn)
{
    $reserveNo = isset($_POST['reserveNo']) ? (int)$_POST['reserveNo'] : 0;
    $empid = $_POST['empid'] ?? '';
    $status = $_POST['status'] ?? '';
    $instruction = $_POST['instruction_for_claim'] ?? '';
    $remarks = $_POST['remarks'] ?? '';
    $closed_type = $_POST['closed_type'] ?? '';
    $modifiedBy = $_POST['modifiedBy'] ?? '';
    $canceled_items = isset($_POST['canceled_items']) ? json_decode($_POST['canceled_items'], true) : [];

    $now = date('Y-m-d H:i:s');
    $today = date('Y-m-d');

    if ($reserveNo <= 0 || empty($status)) {
        echo json_encode(['status' => 'error', 'message' => 'Missing or invalid reservation number or status.']);
        exit;
    }

    if ($status === 'For Claim') {
        $stmt = $conn->prepare("UPDATE reservations 
            SET prepared_date = ?, 
                instruction_for_claim = ?, 
                modified_by = ?, 
                modified_date = ?, 
                status = 'Responsed', 
                progress = 'For Claim' 
            WHERE reserve_no = ?");
        $stmt->bind_param("ssssi", $today, $instruction, $modifiedBy, $now, $reserveNo);
    } elseif ($status === 'Closed') {
        if ($closed_type === "Canceled" && !empty($canceled_items)) {
            foreach ($canceled_items as $item) {
                $id = isset($item['id']) ? (int)$item['id'] : 0;
                $qty = isset($item['qty']) ? (int)$item['qty'] : 0;
                if ($id > 0 && $qty > 0) {
                    $insert = $conn->prepare("INSERT INTO stocks (item_id, quantity, stock_date) VALUES (?, ?, ?)");
                    $insert->bind_param("iis", $id, $qty, $today);
                    if (!$insert->execute()) {
                        echo json_encode(['status' => 'error', 'message' => 'Failed to insert canceled item: ' . $insert->error]);
                        exit;
                    }
                    $insert->close();
                }
            }
        }

        $stmt = $conn->prepare("UPDATE reservations 
            SET closed_date = ?, 
                remarks = ?, 
                modified_by = ?, 
                modified_date = ?, 
                status = ?, 
                progress = 'Closed' 
            WHERE reserve_no = ?");
        $stmt->bind_param("sssssi", $today, $remarks, $modifiedBy, $now, $closed_type, $reserveNo);
    } else {
        $stmt = $conn->prepare("UPDATE reservations 
            SET status = ?, 
                modified_by = ?, 
                modified_date = ?, 
                progress = NULL 
            WHERE reserve_no = ?");
        $stmt->bind_param("sssi", $status, $modifiedBy, $now, $reserveNo);
    }

    if ($stmt->execute()) {
        $result = sendEmailNotifications($conn, $empid, $reserveNo, $status, $instruction, $remarks, $closed_type);
        if ($result !== "Email sent successfully.") {
            // log error or show user
            echo $result;
        }

        echo json_encode(['status' => 'success', 'message' => 'Reservation updated successfully.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Execution failed: ' . $stmt->error]);
    }

    $stmt->close();
}
function sendEmailNotifications($conn, $employee_no, $reserve_no, $status, $instruction = '', $remarks = '', $closed_type = '')
{
    $adminEmail = "it-helpdesk@cobankiat.com.ph";

    // Get employee info
    $empQuery = "SELECT employee_no, display_name, email FROM users WHERE id = ? LIMIT 1";
    $stmtEmp = $conn->prepare($empQuery);
    if (!$stmtEmp) return "Failed to prepare employee query.";

    $stmtEmp->bind_param("i", $employee_no);
    if (!$stmtEmp->execute()) return "Failed to execute employee query.";

    $empResult = $stmtEmp->get_result();
    if ($empResult->num_rows === 0) return "Employee not found.";

    $empRow = $empResult->fetch_assoc();
    if (empty($empRow['email'])) return "Employee has no email.";

    $empNo = $empRow['employee_no'];
    $employeeEmail = $empRow['email'];
    $employeeName = $empRow['display_name'];
    $stmtEmp->close();

    // Get reservation items
    $itemQuery = $conn->prepare("
        SELECT itms.name, ritms.qty, ritms.price
        FROM reservation_items ritms
        LEFT JOIN items itms ON itms.id = ritms.item_code
        WHERE ritms.reserve_no = ?
    ");
    if (!$itemQuery) return "Failed to prepare item query.";

    $itemQuery->bind_param("i", $reserve_no);
    if (!$itemQuery->execute()) return "Failed to execute item query.";

    $itemResult = $itemQuery->get_result();
    if (!$itemResult) return "Failed to fetch item results.";

    $itemList = "";
    $totalAmount = 0;
    while ($row = $itemResult->fetch_assoc()) {
        $name = htmlspecialchars($row['name']);
        $qty = (int)$row['qty'];
        $price = (float)$row['price'];
        $subtotal = $qty * $price;
        $totalAmount += $subtotal;

        $itemList .= "• $name | Qty: $qty | Price: " . number_format($price, 2) . " | Subtotal: " . number_format($subtotal, 2) . "\n";
    }

    $itemQuery->close();
    $formattedTotal = number_format($totalAmount, 2);

    // Email subject & body
    $subject = "Reservation #$reserve_no Update";

    if ($status === 'For Claim') {
        $employeeMessage = "Hello $employeeName,\n\n"
            . "Your reservation #$reserve_no is now marked as *For Claim*.\n\n"
            . "Instruction: $instruction\n\n"
            . "Items:\n$itemList\n"
            . "Total Amount: $formattedTotal\n\n"
            . "Please follow the instruction for claiming your reservation.\n\n"
            . "Thank you!\n- E-Shopping Team";

        $adminMessage = "Hello Admin,\n\n"
            . "Reservation #$reserve_no from Employee #$empNo ($employeeName) is now marked as For Claim.\n\n"
            . "Instruction: $instruction\n\n"
            . "Items:\n$itemList\n"
            . "Total Amount: $formattedTotal\n\n"
            . "Please proceed with verification and release.\n\n"
            . "Thanks!";
    } elseif ($status === 'Closed') {
        $typeText = ($closed_type === 'Canceled') ? 'has been *Canceled*' : 'has been *Completed*';
        $adminTypeText = ($closed_type === 'Canceled') ? 'is now Canceled' : 'is now Completed';

        $employeeMessage = "Hello $employeeName,\n\n"
            . "Your reservation #$reserve_no $typeText.\n\n"
            . "Remarks: $remarks\n\n"
            . "Items:\n$itemList\n"
            . "Total Amount: $formattedTotal\n\n"
            . "Thank you for shopping with us!\n\n- E-Shopping Team";

        $adminMessage = "Hello Admin,\n\n"
            . "Reservation #$reserve_no by $employeeName (Emp No: $empNo) $adminTypeText.\n\n"
            . "Remarks: $remarks\n\n"
            . "Items:\n$itemList\n"
            . "Total Amount: $formattedTotal\n\n"
            . "Thank you!";
    } else {
        return "Status not handled.";
    }

   // $from = "jhnlbtc@gmail.com";
$from = "it-helpdesk@cobankiat.com.ph";
$headers = "From: $from" . "\r\n";
$headers .= "Reply-To: $from" . "\r\n";

    // Send emails
    $mailEmp = mail($employeeEmail, $subject, $employeeMessage, $headers);
    $mailAdmin = mail($adminEmail, "Reservation #$reserve_no Status Update", $adminMessage, $headers);

    if (!$mailEmp || !$mailAdmin) {
        $lastError = error_get_last();
        return "Failed to send email(s). Error: " . (isset($lastError['message']) ? $lastError['message'] : 'Unknown error');
    }

    return "Email sent successfully.";
}


function getReservations($conn)
{
    $response = [];

    // Get input values and sanitize
    $startDate = isset($_POST['startDate']) ? $conn->real_escape_string($_POST['startDate']) : '';
    $endDate = isset($_POST['endDate']) ? $conn->real_escape_string($_POST['endDate']) : '';
    $status = isset($_POST['status']) ? $conn->real_escape_string($_POST['status']) : '';
    $reserveNoFilter = isset($_POST['reserveNo']) ? $conn->real_escape_string($_POST['reserveNo']) : '';
    $searchEmployeeNo = isset($_POST['employeeNo']) ? $conn->real_escape_string($_POST['employeeNo']) : '';

    // Format dates
    if (!empty($startDate)) {
        $startDate = date('Y-m-d', strtotime($startDate));
    }
    if (!empty($endDate)) {
        $endDate = date('Y-m-d', strtotime($endDate));
    }

    // Start building the query
    $reservationQuery = "
        SELECT 
            rsrvtn.reserve_no,
            rsrvtn.employee_id,
            `user`.employee_no,
            `user`.display_name AS employee_name,
            rsrvtn.contact_no,
            rsrvtn.reserved_date,
            rsrvtn.prepared_date,
            rsrvtn.instruction_for_claim,
            rsrvtn.closed_date,
            rsrvtn.modified_by,
            rsrvtn.modified_date,
            rsrvtn.payment_type,
            rsrvtn.terms,
            rsrvtn.sub_total,
            rsrvtn.status,
            rsrvtn.progress,
            rsrvtn.remarks,
            rsrvtn.created_at
        FROM reservations rsrvtn
        LEFT JOIN users `user` ON `user`.id = rsrvtn.employee_id
    ";

    // Add filters
    $conditions = [];

    if (!empty($startDate) && !empty($endDate)) {
        $conditions[] = "DATE(rsrvtn.reserved_date) BETWEEN '$startDate' AND '$endDate'";
    }
    if (!empty($status)) {
        $conditions[] = "rsrvtn.progress = '$status'";
    }
    if (!empty($reserveNoFilter)) {
        $conditions[] = "rsrvtn.reserve_no = '$reserveNoFilter'";
    }
    if (!empty($searchEmployeeNo)) {
        $conditions[] = "`user`.employee_no = '$searchEmployeeNo'";
    }

    if (!empty($conditions)) {
        $reservationQuery .= " WHERE " . implode(" AND ", $conditions);
    }
    $reservationQuery .= " ORDER BY rsrvtn.modified_date DESC";

    // Execute the main reservation query
    $reservationResult = $conn->query($reservationQuery);

    if ($reservationResult === false) {
        echo json_encode(["status" => "error", "message" => "Failed to fetch reservations", "error" => $conn->error]);
        return;
    }

    while ($reservation = $reservationResult->fetch_assoc()) {
        $reserveNo = $reservation['reserve_no'];

        // Fetch item details with join on items
        $itemsQuery = "
            SELECT 
                rsrvtntms.reserve_item_id,
                items.id,
                items.code,
                items.name AS item_name,
                items.description,
                items.category,
                rsrvtntms.reserve_no,
                rsrvtntms.item_code,
                rsrvtntms.qty,
                rsrvtntms.price
            FROM reservation_items rsrvtntms
            LEFT JOIN items ON items.id = rsrvtntms.item_code
            WHERE rsrvtntms.reserve_no = '$reserveNo'
        ";

        $itemsResult = $conn->query($itemsQuery);

        if ($itemsResult === false) {
            echo json_encode(["status" => "error", "message" => "Failed to fetch reservation items", "reserve_no" => $reserveNo, "error" => $conn->error]);
            return;
        }

        $items = [];
        while ($item = $itemsResult->fetch_assoc()) {
            $items[] = $item;
        }

        $reservation['items'] = $items;
        $response[] = $reservation;
    }

    echo json_encode(["status" => "success", "data" => $response]);
}
