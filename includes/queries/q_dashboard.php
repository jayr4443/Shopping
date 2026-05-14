<?php
include '../db/db_connection.php';    

header('Content-Type: application/json'); // Always return JSON

// Receive filter: 'day', 'month', 'year'
$filter = $_POST['filter'] ?? 'day'; 

// Build WHERE condition based on filter
$whereCondition = "1"; // Default: no filter
if ($filter === 'day') {
    $whereCondition = "DATE(r.modified_date) = CURDATE()";
} elseif ($filter === 'month') {
    $whereCondition = "MONTH(r.modified_date) = MONTH(CURDATE()) AND YEAR(r.modified_date) = YEAR(CURDATE())";
} elseif ($filter === 'year') {
    $whereCondition = "YEAR(r.modified_date) = YEAR(CURDATE())";
}

// ====== Get Total Counts (Reserved, For Claim, Closed) ======
$countQuery = "
    SELECT
        SUM(CASE WHEN r.progress = 'Reserved' THEN 1 ELSE 0 END) AS reserved_count,
        SUM(CASE WHEN r.progress = 'For Claim' THEN 1 ELSE 0 END) AS for_claim_count,
        SUM(CASE WHEN r.progress = 'Closed' AND r.status = 'Completed' THEN 1 ELSE 0 END) AS closed_completed_count
    FROM reservations r
    WHERE $whereCondition
";
$countResult = mysqli_query($conn, $countQuery);
$countData = $countResult ? mysqli_fetch_assoc($countResult) : [];

// ====== Get Total Sales ======
$salesQuery = "
    SELECT 
        COALESCE(SUM(r.sub_total), 0) AS total_sales
    FROM 
        reservations r
    WHERE 
        r.status IS NOT NULL 
        AND r.status != 'Canceled'
        AND $whereCondition
";

$salesResult = mysqli_query($conn, $salesQuery);
$salesData = $salesResult ? mysqli_fetch_assoc($salesResult) : [];
$totalSales = $salesData['total_sales'] ?? 0;

// ====== Top 10 Employees ======
$topEmployees = [];
$employeeQuery = "
    SELECT 
        u.display_name AS name,
        COUNT(r.employee_id) AS count
    FROM reservations r
    LEFT JOIN users u ON u.id = r.employee_id
    WHERE $whereCondition and progress = 'Closed'
    GROUP BY r.employee_id
    ORDER BY count DESC
    LIMIT 10
";
$empResult = mysqli_query($conn, $employeeQuery);
if ($empResult) {
    while ($row = mysqli_fetch_assoc($empResult)) {
        $topEmployees[] = $row;
    }
}

// ====== Top 10 Items ======
$topItems = [];
$itemQuery = "
    SELECT 
        i.name AS name,
        SUM(ri.qty) AS qty
    FROM reservation_items ri
    LEFT JOIN items i ON i.id = ri.item_code
    LEFT JOIN reservations r ON r.reserve_no = ri.reserve_no
    WHERE $whereCondition and progress = 'Closed'
    GROUP BY ri.item_code
    ORDER BY qty DESC
    LIMIT 10
";
$itemResult = mysqli_query($conn, $itemQuery);
if ($itemResult) {
    while ($row = mysqli_fetch_assoc($itemResult)) {
        $topItems[] = $row;
    }
}

// ====== Send JSON Response ======
echo json_encode([
    'reserved'     => (int) ($countData['reserved_count'] ?? 0),
    'forClaim'     => (int) ($countData['for_claim_count'] ?? 0),
    'closed'       => (int) ($countData['closed_completed_count'] ?? 0),
    'sales'        => (float) $totalSales,
    'topEmployees' => $topEmployees,
    'topItems'     => $topItems
]);
?>
