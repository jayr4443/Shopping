<?php
// Include database connection
include '../db/db_connection.php';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=stock_export.csv');

$output = fopen('php://output', 'w');

// CSV Header
fputcsv($output, [
    'code',
    'name',
    'quantity'
]);

$query = "
   SELECT 
        i.code, 
        i.name
    FROM items i
    LEFT JOIN (
        SELECT s.stock_id, MAX(s.stock_date) AS latest_stock_date
        FROM stocks s
        GROUP BY s.stock_id
    ) latest ON latest.stock_id = i.id
    ORDER BY latest.latest_stock_date DESC
";

$result = $conn->query($query);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, [
            $row['code'],
            $row['name'],
            0
        ]);
    }
} else {
    fputcsv($output, ['No data available']);
}

fclose($output);
exit;
