<?php
include '../db/db_connection.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'get_available_items') {
    $search = isset($_POST['search']) ? trim($_POST['search']) : '';
    $page = isset($_POST['page']) ? (int) $_POST['page'] : 1;
    $limit = isset($_POST['limit']) ? (int) $_POST['limit'] : 8;
    $offset = ($page - 1) * $limit;

    // Count total
    $countSql = "
        SELECT COUNT(*) AS total
        FROM items itms
        WHERE (itms.name LIKE ? OR itms.description LIKE ?)
        AND (
            COALESCE((SELECT SUM(quantity) FROM stocks WHERE item_id = itms.id), 0) -
            COALESCE((SELECT SUM(qty) FROM reservation_items WHERE item_code = itms.id), 0)
        ) > 0
    ";
    $stmt = $conn->prepare($countSql);
    $like = "%$search%";
    $stmt->bind_param('ss', $like, $like);
    $stmt->execute();
    $total = $stmt->get_result()->fetch_assoc()['total'];

    // Main query with LIMIT
    $sql = "
      SELECT 
        itms.id AS item_id,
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
    WHERE (itms.name LIKE ? OR itms.description LIKE ?)
    GROUP BY 
        itms.id, itms.name, itms.description, itms.category, itms.unit, 
        itms.price, itms.srp, itms.image_path, itms.created_at
    HAVING available_stock > 0
    ORDER BY itms.created_at DESC, itms.name
    LIMIT ? OFFSET ?
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ssii', $like, $like, $limit, $offset);
    $stmt->execute();
    $result = $stmt->get_result();

    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[] = [
            'id' => $row['item_id'],
            'name' => $row['name'],
            'description' => $row['description'],
            'category' => $row['category'],
            'unit' => $row['unit'],
            'price' => $row['price'],
            'srp' => $row['srp'],
            'image' => 'includes/images/' . (!empty($row['image_path']) ? $row['image_path'] : 'noimg.jpg'),
            'is_new' => (bool) $row['is_new'],
            'is_sale' => (bool) $row['is_sale'],
            'available_stock' => $row['available_stock']
        ];
    }

    echo json_encode([
        'products' => $products,
        'total' => $total,
        'start' => $offset + 1,
        'end' => $offset + count($products),
        'pages' => ceil($total / $limit),
        'current' => $page
    ]);
    exit;
}






if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'get_item_details') {
    $itemId = intval($_POST['item_id']); // Sanitize input

    $sql = "
    SELECT 
        itms.id AS item_id,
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
    WHERE itms.id = $itemId
    ORDER BY itms.created_at DESC, itms.name;
";
    $result = $conn->query($sql);
    $products = [];

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $products[] = [
                'id' => $row['item_id'],
                'name' => $row['name'],
                'description' => $row['description'],
                'category' => $row['category'],
                'unit' => $row['unit'],
                'price' => $row['price'],
                'srp' => $row['srp'],
                 'image' => 'includes/images/' . (!empty($row['image_path']) ? $row['image_path'] : 'noimg.jpg'),
     
                'is_new' => (bool) $row['is_new'],
                'is_sale' => (bool) $row['is_sale'],
                'available_stock' => $row['available_stock']
            ];
        }
    }

    echo json_encode($products);
    exit;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'get_item_stock') {
    $itemId = intval($_POST['item_id']); // Sanitize input
    $sql = "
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
        WHERE i.id = '$itemId'
    ";

    $result = $conn->query($sql);
    $stock = [];

    while ($row = $result->fetch_assoc()) {
        $stock[] = [
            'available_stock' => $row['available_stock']
        ];
    }

    echo json_encode($stock);
    exit;
}
// // fallback
// echo json_encode([]);
// exit;
