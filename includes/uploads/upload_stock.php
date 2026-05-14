<?php
// Include database connection
include '../db/db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_FILES['bulk_file']) || $_FILES['bulk_file']['error'] !== 0) {
        echo json_encode(["status" => "error", "message" => "No valid file uploaded."]);
        exit;
    }

    $fileTmpName = $_FILES['bulk_file']['tmp_name'];
    $ext = strtolower(pathinfo($_FILES['bulk_file']['name'], PATHINFO_EXTENSION));

    if ($ext !== 'csv') {
        echo json_encode(["status" => "error", "message" => "Only CSV files are allowed."]);
        exit;
    }

    $file = fopen($fileTmpName, 'r');
    $headerSkipped = false;
    $inserted = [];
    $errors = [];

    $rowIndex = 1;
    while (($row = fgetcsv($file)) !== false) {
        $rowIndex++;

        if (!$headerSkipped) {
            $headerSkipped = true;
            continue;
        }

        // Expected CSV columns: item_code, item_name, stock_in
        if (count($row) < 3) {
            $errors[] = ["row" => $rowIndex, "error" => "Missing columns (expected: item_code, item_name, stock_in)"];
            continue;
        }

        list($item_code, $item_name, $stock_in) = $row;

        if (empty($item_code)) {
            $errors[] = ["row" => $rowIndex, "error" => "Item code is required."];
            continue;
        }

        if (!is_numeric($stock_in)) {
            $errors[] = ["row" => $rowIndex, "error" => "Stock in must be numeric."];
            continue;
        }

        if ((float)$stock_in <= 0) {
            $errors[] = ["row" => $rowIndex, "error" => "Stock in must be greater than 0."];
            continue;
        }

        // Lookup item_id using item_code
        $itemQuery = $conn->prepare("SELECT id FROM items WHERE code = ?");
        $itemQuery->bind_param("s", $item_code);
        $itemQuery->execute();
        $result = $itemQuery->get_result();
        $itemQuery->close();

        if ($result->num_rows === 0) {
            $errors[] = ["row" => $rowIndex, "error" => "Item code not found: $item_code"];
            continue;
        }

        $item_id = $result->fetch_assoc()['id'];

        // Insert into stocks table
        $stmt = $conn->prepare("INSERT INTO stocks (item_id, quantity, stock_date) VALUES (?, ?, NOW())");
        if ($stmt) {
            $stmt->bind_param("id", $item_id, $stock_in);
            if ($stmt->execute()) {
                $inserted[] = [
                    "item_id" => $item_id,
                    "quantity" => $stock_in,
                    "stock_date" => date("Y-m-d H:i:s")
                ];
            } else {
                $errors[] = ["row" => $rowIndex, "error" => "Insert failed: " . $stmt->error];
            }
            $stmt->close();
        } else {
            $errors[] = ["row" => $rowIndex, "error" => "Prepare failed: " . $conn->error];
        }
    }

    fclose($file);

    echo json_encode([
        "status" => "done",
        "inserted" => $inserted,
        "errors" => $errors
    ]);
}
