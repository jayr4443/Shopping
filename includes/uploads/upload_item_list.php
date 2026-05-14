<?php
// Include database connection
include '../db/db_connection.php';


$response = [
    "inserted" => [],
    "updated" => [],
    "errors" => []
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_FILES['bulk_file']) && $_FILES['bulk_file']['error'] === 0) {
        $fileTmpName = $_FILES['bulk_file']['tmp_name'];
        $ext = strtolower(pathinfo($_FILES['bulk_file']['name'], PATHINFO_EXTENSION));

        if ($ext !== 'csv') {
            echo json_encode(["status" => "error", "message" => "Only CSV files are allowed"]);
            exit;
        }

        $addedType = "Upload";
        $addedBy =  "Jhonel";

        $file = fopen($fileTmpName, 'r');
        $rowCount = 0;

        while (($row = fgetcsv($file)) !== false) {
            $rowCount++;

            if ($rowCount === 1) continue; // skip header

            $itemCode    = preg_replace("/[^A-Za-z0-9]/", "", trim($row[0]));
            $name        = preg_replace("/[^A-Za-z0-9]/", "", trim($row[1]));
            $description = preg_replace("/[^A-Za-z0-9]/", "", trim($row[2]));
            $category    = preg_replace("/[^A-Za-z0-9]/", "", trim($row[3]));
            $unit        = preg_replace("/[^A-Za-z0-9]/", "", trim($row[4]));

            $price = floatval(preg_replace("/[^0-9.-]/", "", $row[5]));
            $srp   = floatval(preg_replace("/[^0-9.-]/", "", $row[6]));


            if (empty($itemCode) || empty($name) || empty($description)) {
                $response["errors"][] = [
                    "row" => $rowCount,
                    "message" => "Missing item_code, name or description"
                ];
                continue;
            }

            // Check for existing item using item_code
            $checkQuery = "SELECT id FROM items WHERE code = ?";
            $stmt = $conn->prepare($checkQuery);
            $stmt->bind_param("s", $itemCode);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                // Update existing
                $stmt->bind_result($existingId);
                $stmt->fetch();

                $updateQuery = "UPDATE items SET name=?, description=?, category=?, unit=?, price=?, srp=?, added_type=?, added_by=? WHERE id=?";
                $updateStmt = $conn->prepare($updateQuery);
                $updateStmt->bind_param("ssssddssi", $name, $description, $category, $unit, $price, $srp, $addedType, $addedBy, $existingId);

                if ($updateStmt->execute()) {
                    $response["updated"][] = [
                        "id" => $existingId,
                        "item_code" => $itemCode,
                        "name" => $name
                    ];
                } else {
                    $response["errors"][] = [
                        "row" => $rowCount,
                        "message" => "Failed to update: " . $updateStmt->error
                    ];
                }

                $updateStmt->close();
            } else {
                // Insert new
                $insertQuery = "INSERT INTO items (code, name, description, category, unit, price, srp, added_type, added_by)
                                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
                $insertStmt = $conn->prepare($insertQuery);
                $insertStmt->bind_param("sssssddss", $itemCode, $name, $description, $category, $unit, $price, $srp, $addedType, $addedBy);

                if ($insertStmt->execute()) {
                    $response["inserted"][] = [
                        "id" => $insertStmt->insert_id,
                        "code" => $itemCode,
                        "name" => $name
                    ];
                } else {
                    $response["errors"][] = [
                        "row" => $rowCount,
                        "message" => "Failed to insert: " . $insertStmt->error
                    ];
                }

                $insertStmt->close();
            }

            $stmt->close();
        }

        fclose($file);

        echo json_encode([
            "status" => "done",
            "inserted" => $response["inserted"],
            "updated" => $response["updated"],
            "errors"  => $response["errors"]
        ]);
    } else {
        echo json_encode(["status" => "error", "message" => "No file uploaded"]);
    }
}
