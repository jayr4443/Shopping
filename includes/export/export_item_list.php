<?php
// Include database connection
// include '../db/db_connection.php';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=items_export.csv');

$output = fopen('php://output', 'w');

// CSV Header
fputcsv($output, [
    'Code',
    'Name',
    'Description',
    'Category',
    'Unit',
    'Price',
    'SRP'
]);

// $query = "SELECT name, description, category, unit, price, srp, image_path, added_type, added_by FROM items";
// $result = $conn->query($query);

// if ($result && $result->num_rows > 0) {
//     while ($row = $result->fetch_assoc()) {
//         fputcsv($output, [
//             $row['name'],
//             $row['description'],
//             $row['category'],
//             $row['unit'],
//             $row['price'],
//             $row['srp'],
//             $row['image_path'],
//             $row['added_type'],
//             $row['added_by']
//         ]);
//     }
// } else {
//     // Optional: write a message row if no data
//     fputcsv($output, ['No data found']);
// }

fclose($output);
exit;
?>
