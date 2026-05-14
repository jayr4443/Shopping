<?php
// Include database connection
include '../db/db_connection.php';
$action = $_POST['action'];
switch ($action) {
    case 'manualsaveitem':
        manualsaveItem($conn);
        break;
    case 'getitems':
        getItems($conn);
        break;
    case 'delete_item':
        deleteitem($conn);
        break;
    case 'bulkUploadItems':
        bulkUploadItems($conn);
        break;
    case 'add_stock':
        addStock($conn);
        break;
    default:
        # code...
        break;
}



function addStock($conn)
{

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_stock') {
        $itemId = $_POST['item_id'] ?? null;
        $quantity = $_POST['quantity'] ?? null;

        if (empty($itemId) || empty($quantity) || $quantity <= 0) {
            echo json_encode([
                'success' => false,
                'message' => 'Invalid item ID or quantity.'
            ]);
            exit;
        }

        try {
            $stmt = $conn->prepare("INSERT INTO stocks (item_id, quantity, stock_date) VALUES (?, ?, NOW())");
            $stmt->bind_param("ii", $itemId, $quantity);

            if ($stmt->execute()) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Stock added successfully.'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to add stock. Error: ' . $stmt->error
                ]);
            }

            $stmt->close();
            $conn->close();
        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => 'Exception: ' . $e->getMessage()
            ]);
        }
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid request.'
        ]);
    }
}
function bulkUploadItems($conn)
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['bulk_file'])) {
        $file = $_FILES['bulk_file']['tmp_name'];
        $uploadFolder = '../images/';
        $added_by = isset($_POST['added_by']) ? $_POST['added_by'] : 'Unknown'; // get from POST
        $added_type = 'bulk';

        if (($handle = fopen($file, "r")) !== false) {
            $row = 0;
            $successCount = 0;
            $errorCount = 0;

            while (($data = fgetcsv($handle, 1000, ",")) !== false) {
                // Skip header row
                if ($row === 0) {
                    $row++;
                    continue;
                }

                // Expected columns in CSV: name, description, category, price, srp, image_name (optional), unit, quantity
                $name        = trim($data[0]);
                $description = trim($data[1]);
                $category    = trim($data[2]);
                $price       = floatval($data[3]);
                $srp         = floatval($data[4]);
                $image_name  = trim($data[5]); // Optional: assumes image already exists in folder
                $unit        = trim($data[6] ?? '');
                $quantity    = intval($data[7] ?? 0);

                // Basic validation
                if ($name === '' || $category === '') {
                    $errorCount++;
                    continue;
                }

                // Insert into DB
                $sql = "INSERT INTO items (name, description, category, unit, quantity, price, srp, image_path, added_type, added_by)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

                $stmt = $conn->prepare($sql);
                $stmt->bind_param(
                    'ssssiddsss',
                    $name,
                    $description,
                    $category,
                    $unit,
                    $quantity,
                    $price,
                    $srp,
                    $image_name, // assumes it's a valid image in folder
                    $added_type,
                    $added_by
                );

                if ($stmt->execute()) {
                    $successCount++;
                } else {
                    $errorCount++;
                }

                $row++;
            }

            fclose($handle);
            echo "Bulk upload complete. Success: $successCount, Errors: $errorCount";
        } else {
            echo "Error: Unable to open uploaded file.";
        }
    } else {
        echo "Invalid request or file missing.";
    }
}



function deleteitem($conn)
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
        $id = intval($_POST['id']);

        // Get old image path if updating
        $imagePath = null;
        // Fetch image path
        $stmt = $conn->prepare("SELECT image_path FROM items WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->bind_result($imagePath);
        $stmt->fetch();
        $stmt->close();

        // Delete image file if exists
        if ($imagePath && file_exists("../images/" . $imagePath)) {
            unlink("../images/" . $imagePath);
        }

        // Delete from DB
        $stmt = $conn->prepare("DELETE FROM items WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            echo "Success: Item deleted.";
        } else {
            echo "Error: Failed to delete item.";
        }
    } else {
        echo "Invalid request.";
    }
}
function manualsaveItem($conn)
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = isset($_POST['item_id']) ? intval($_POST['item_id']) : 0;

        $name        = preg_replace("/[^A-Za-z0-9\s\-\.\,\(\)]/", "", trim($_POST['item_name']));
        $code        = preg_replace("/[^A-Za-z0-9]/", "", trim($_POST['item_code']));
        $description = preg_replace("/[^A-Za-z0-9\s\-\.\,\(\)]/", "", trim($_POST['item_description']));
        $category    = preg_replace("/[^A-Za-z0-9\s]/", "", trim($_POST['item_category']));
        $unit        = preg_replace("/[^A-Za-z0-9]/", "", trim($_POST['item_uom']));

        $price = floatval(preg_replace("/[^0-9.\-]/", "", $_POST['item_price']));
        $srp   = floatval(preg_replace("/[^0-9.\-]/", "", $_POST['item_srp']));

        $added_by = isset($_POST['added_by']) ? $_POST['added_by'] : 'Unknown'; // get from POST

        $image_path = null;
        $uploadFolder = '../images/';

        // Get old image path if updating
        $old_image = null;
        if ($id > 0) {
            $stmt = $conn->prepare("SELECT image_path FROM items WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->bind_result($old_image);
            $stmt->fetch();
            $stmt->close();
        }

        // Handle image upload
        if (isset($_FILES['item_image']) && $_FILES['item_image']['error'] === UPLOAD_ERR_OK) {
            // Delete old image if it exists and is not default
            if (!empty($old_image) && file_exists($uploadFolder . $old_image)) {
                unlink($uploadFolder . $old_image);
            }

            $originalName = basename($_FILES['item_image']['name']);
            $imageName = uniqid() . '_' . $originalName;
            $targetFile = $uploadFolder . $imageName;

            if (move_uploaded_file($_FILES['item_image']['tmp_name'], $targetFile)) {
                $image_path = $imageName;
            } else {
                echo json_encode([
                    'status' => 'error',
                    'data' => [
                        'message' => 'Failed to upload image',
                        'error_details' => 'Error moving the uploaded file.'
                    ]
                ]);
                exit;
            }
        }

        // $added_by = 'User123';
        $added_type = 'manual';

        if ($id > 0) {
            // Update item
            $query = "UPDATE items SET name=?, description=?, category=?, unit=?, price=?, srp=?, added_type=?, added_by=?";
            $types = 'ssssddss';
            $params = [$name, $description, $category, $unit, $price, $srp, $added_type, $added_by];

            if ($image_path) {
                $query .= ", image_path=?";
                $types .= 's';
                $params[] = $image_path;
            }

            $query .= " WHERE id=?";
            $types .= 'i';
            $params[] = $id;

            $stmt = $conn->prepare($query);
            $stmt->bind_param($types, ...$params);

            if ($stmt->execute()) {
                echo json_encode([
                    'status' => 'success',
                    'data' => [
                        'message' => 'Item updated successfully.'
                    ]
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'data' => [
                        'message' => 'Failed to update item',
                        'error_details' => $stmt->error
                    ]
                ]);
            }
        } else {
            // Insert new item
            $sql = "INSERT INTO items (code, name, description, category, unit, price, srp, image_path, added_type, added_by)
                    VALUES (?,?, ?, ?, ?,  ?, ?, ?, ?, ?)";

            $stmt = $conn->prepare($sql);
            $stmt->bind_param(
                'sssssddsss',
                $code,
                $name,
                $description,
                $category,
                $unit,
                $price,
                $srp,
                $image_path,
                $added_type,
                $added_by
            );

            if ($stmt->execute()) {
                echo json_encode([
                    'status' => 'success',
                    'data' => [
                        'message' => 'New item has been added.'
                    ]
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'data' => [
                        'message' => 'Failed to insert item',
                        'error_details' => $stmt->error
                    ]
                ]);
            }
        }
    } else {
        echo json_encode([
            'status' => 'error',
            'data' => [
                'message' => 'Invalid request method.'
            ]
        ]);
    }
}





function getItems($conn)
{
    $sql = "SELECT 
        itms.id AS item_id,
        itms.code,
        itms.name,
        itms.description,
        itms.category,
        COALESCE(stock_summary.total_stock, 0) - COALESCE(reserve_summary.reserved_qty, 0) AS available_stock,
        itms.unit,
        itms.price,
        itms.srp,
        CASE WHEN itms.srp < itms.price THEN TRUE ELSE FALSE END AS is_sale,
        CASE WHEN itms.created_at >= CURDATE() - INTERVAL 3 DAY THEN TRUE ELSE FALSE END AS is_new,
        itms.image_path
    FROM items itms
    LEFT JOIN (
        SELECT item_id, SUM(quantity) AS total_stock
        FROM stocks
        GROUP BY item_id
    ) AS stock_summary ON stock_summary.item_id = itms.id
    LEFT JOIN (
        SELECT item_code, SUM(qty) AS reserved_qty
        FROM reservation_items
        GROUP BY item_code
    ) AS reserve_summary ON reserve_summary.item_code = itms.id
    GROUP BY 
        itms.id, itms.name, itms.description, itms.category, itms.unit, 
        itms.price, itms.srp, itms.image_path, itms.created_at
    -- HAVING available_stock > 0
    ORDER BY itms.created_at DESC, itms.created_at;";

    $result = $conn->query($sql);

    if (!$result) {
        die("SQL Error: " . $conn->error);
    }
    $html = '';
    while ($row = $result->fetch_assoc()) {
        $imagePath = !empty($row['image_path']) ? htmlspecialchars($row['image_path']) : 'noimg.jpg';
        $fullImageUrl = 'includes/images/' . $imagePath;

        $html .= '<tr>
            <td class="goods-page-image">
                <a href="' . $fullImageUrl . '" class="fancybox-button" data-rel="fancybox-button" title="' . htmlspecialchars($row['name']) . '">
                    <img src="' . $fullImageUrl . '" alt="Item Image" style="width: 80px;" class="img-thumbnail"/>
                </a>
            </td>
            <td class="goods-page-code"><h4>' . htmlspecialchars($row['code']) . '</h4></td>
            <td class="goods-page-item"><h4>' . htmlspecialchars($row['name']) . '</h4></td>
            <td class="goods-page-description"><h4>' . htmlspecialchars($row['description']) . '</h4></td>
            <td class="goods-page-price"><span><strong>' . htmlspecialchars($row['available_stock']) . '</strong></span></td>
            <td class="goods-page-unit"><h4>' . htmlspecialchars($row['unit']) . '</h4></td>
            <td class="goods-page-price"><strong><span>₱</span>' . number_format($row['price'], 2) . '</strong></td>
            <td class="goods-page-price"><strong><span>₱</span>' . number_format($row['srp'], 2) . '</strong></td>
            <td class="goods-page-category"><span class="label label-info">' . htmlspecialchars($row['category']) . '</span></td>
            <td class="goods-page-action text-center">
                <a href="#" class="btn btn-sm btn-gold edit-btn" data-id="' . $row['item_id'] . '" title="Edit">
                    <i class="fa fa-edit text-dark"></i>
                </a>
                <a href="#" class="btn btn-sm btn-red delete-btn" data-id="' . $row['item_id'] . '" title="Delete">
                    <i class="fa fa-trash text-white"></i>
                </a>
                <a href="#" class="btn btn-sm btn-light-success add-stock-btn" data-id="' . $row['item_id'] . '" title="Add Stock">
                    <i class="fa fa-plus-circle fs-6 me-1"></i>
                </a>
            </td>
        </tr>';
    }



    echo $html;
}
