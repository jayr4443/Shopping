<?php
include '../db/db_connection.php';

function responseError($data, $message)
{
    echo json_encode(["success" => false, "message" => $message, "data" => $data]);
    exit;
}

function responseSuccess($data, $message)
{
    echo json_encode(["success" => true, "message" => $message, "data" => $data]);
    exit;
}

function confirmOrder($conn, $items = [])
{
    $empid         = mysqli_real_escape_string($conn, $_POST['empid'] ?? '');
    $telephone     = mysqli_real_escape_string($conn, $_POST['telephone'] ?? '');
    $terms         = mysqli_real_escape_string($conn, $_POST['terms'] ?? '');
    $paymentLabel  = mysqli_real_escape_string($conn, $_POST['paymentLabel'] ?? '');
    $comments      = mysqli_real_escape_string($conn, $_POST['comments'] ?? '');
    $totalAmount   = mysqli_real_escape_string($conn, $_POST['totalAmount'] ?? '');
    $empno         = mysqli_real_escape_string($conn, $_POST['empno'] ?? '');
    $department    = mysqli_real_escape_string($conn, $_POST['department'] ?? '');

    if (empty($items) && isset($_POST['items'])) {
        $items = json_decode($_POST['items'], true);
    }

    if (!is_array($items)) {
        responseError([], "Invalid items format");
    }

    $updateUserSql = "
        UPDATE users
        SET
            employee_no = '$empno',
            department = '$department',
            telephone = '$telephone',
            updated_at = CURRENT_TIMESTAMP()
        WHERE id = '$empid'
    ";

    if (!mysqli_query($conn, $updateUserSql)) {
        responseError([], "Failed to update user: " . mysqli_error($conn));
        return;
    }

    $insertSql = ($paymentLabel === "Salary Deduction") ?
        "INSERT INTO reservations (
            employee_id, contact_no, reserved_date, modified_date,
            payment_type, terms, comment, sub_total
        ) VALUES (
            '$empid', '$telephone',NOW(),  NOW(), 
            '$paymentLabel', '$terms', '$comments', '$totalAmount'
        )" :
        "INSERT INTO reservations (
            employee_id, contact_no, reserved_date, modified_date,
            payment_type, comment, sub_total
        ) VALUES (
            '$empid', '$telephone', NOW(), NOW(), 
            '$paymentLabel', '$comments', '$totalAmount'
        )";

    if (mysqli_query($conn, $insertSql)) {
        $reserve_no = mysqli_insert_id($conn);
        $notInserted = detailedOrder($conn, $reserve_no, $items);

        if (!empty($notInserted)) {
            responseError($notInserted, "Some items could not be reserved due to stock issues or errors.");
        }

        // ? Send Emails
        sendEmailNotifications($conn, $empno, $reserve_no, $items, $totalAmount);

        responseSuccess(["reserve_no" => $reserve_no], "Order confirmed successfully.");
    } else {
        responseError([], "Insert failed: " . mysqli_error($conn));
    }
}

function detailedOrder($conn, $reserve_no, $items)
{
    $notInserted = [];

    foreach ($items as $item) {
        $ref_no   = mysqli_real_escape_string($conn, $item['refNo']);
        $quantity = (int)$item['quantity'];
        $price    = floatval($item['price']);

        // Check available stock and get item name
        $stockQuery = "
        SELECT 
            i.name,
            COALESCE(stock_summary.total_stock, 0) - COALESCE(reserve_summary.reserved_qty, 0) AS available_stock
        FROM items i
        LEFT JOIN (
            SELECT item_id, SUM(quantity) AS total_stock
            FROM stocks
            GROUP BY item_id
        ) AS stock_summary ON stock_summary.item_id = i.id
        LEFT JOIN (
            SELECT item_code, SUM(qty) AS reserved_qty
            FROM reservation_items
            GROUP BY item_code
        ) AS reserve_summary ON reserve_summary.item_code = i.id
        WHERE i.id = '$ref_no'
    ";

        $stockResult = mysqli_query($conn, $stockQuery);
        $stockRow = mysqli_fetch_assoc($stockResult);

        if (!$stockRow) {
            $notInserted[] = ['ref_no' => $ref_no, 'reason' => 'Item not found'];
            continue;
        }

        $item_name = $stockRow['name'];
        $availableStock = $stockRow['available_stock'] ?? 0;

        if ($availableStock < $quantity) {
            $notInserted[] = [
                'ref_no' => $ref_no,
                'item_name' => $item_name,
                'reason' => "Only $availableStock available"
            ];
            continue;
        }

        // Insert item into reservation
        $insertItem = "
            INSERT INTO reservation_items (reserve_no, item_code, qty, price)
            VALUES ('$reserve_no', '$ref_no', '$quantity', '$price')
        ";
        if (!mysqli_query($conn, $insertItem)) {
            $notInserted[] = [
                'ref_no' => $ref_no,
                'item_name' => $item_name,
                'reason' => 'Insert failed: ' . mysqli_error($conn)
            ];
        }
    }

    return $notInserted;
}


confirmOrder($conn);
function sendEmailNotifications($conn, $employee_no, $reserve_no, $items, $totalAmount)
{
    $adminEmail = "it-helpdesk@cobankiat.com.ph"; // Replace with actual admin email

    // Get employee email
    $empResult = mysqli_query($conn, "SELECT display_name, email FROM users WHERE employee_no = '$employee_no' LIMIT 1");
    $empRow = mysqli_fetch_assoc($empResult);
    if (!$empRow || empty($empRow['email'])) return "Employee email not found.";

    $employeeEmail = $empRow['email'];
    $employeeName = $empRow['display_name'];

    // Format item list with subtotal
    $itemList = "";
    foreach ($items as $item) {
        $ref = htmlspecialchars($item['name']);
        $qty = (int)$item['quantity'];
        $price = (float)$item['price'];
        $subtotal = $qty * $price;

        $priceFormatted = number_format($price, 2);
        $subtotalFormatted = number_format($subtotal, 2);

        $itemList .= "• Item: $ref | Qty: $qty | Price: $priceFormatted | Subtotal: $subtotalFormatted\n";
    }

    $formattedTotal = number_format((float)$totalAmount, 2);
    $subject = "Reservation #$reserve_no Confirmation";

    $employeeMessage = <<<EOD
Hello $employeeName,

Thank you for your reservation at E-Shopping!

Reservation Number: $reserve_no

Items:
$itemList

Total Amount: $formattedTotal

Please wait for the admin to review and confirm your order.
Visit the E-Shopping system again to track your order or reserve more items.

Thank you!
- E-Shopping Team
EOD;

    $adminMessage = <<<EOD
Hello Admin,

A new reservation has been placed.

Reservation Number: $reserve_no
Employee Number: $employee_no
Email: $employeeEmail

Items:
$itemList

Total Amount: $formattedTotal

Please check the system to review and approve the reservation.

Thank you!
EOD;

   // $from = "jhnlbtc@gmail.com";
$from = "it-helpdesk@cobankiat.com.ph";
$headers = "From: $from" . "\r\n";
$headers .= "Reply-To: $from" . "\r\n";
    // Send to employee
    $mailEmp = mail($employeeEmail, $subject, $employeeMessage, $headers);

    // Send to admin
    $mailAdmin = mail($adminEmail, "New Reservation #$reserve_no from Employee #$employee_no", $adminMessage, $headers);

    if (!$mailEmp || !$mailAdmin) {
        $error = error_get_last();
        return "Failed to send email(s). Error: " . ($error['message'] ?? 'Unknown error');
    }

    return "Email sent successfully.";
}

