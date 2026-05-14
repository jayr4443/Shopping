<?php

/** Error reporting */
error_reporting(E_ALL);
ini_set('display_errors', TRUE);
ini_set('display_startup_errors', TRUE);
date_default_timezone_set('Asia/Manila');

if (PHP_SAPI == 'cli')
    die('This example should only be run from a Web Browser');

// Include database connection
include 'db/db_connection.php';

/** Include PHPExcel */
require_once 'PHPExcel.php';

// Create new PHPExcel object
$objPHPExcel = new PHPExcel();
// $reserved = $objPHPExcel->getActiveSheet();


// $objPHPExcel->setActiveSheetIndex(0);
// Set document properties
$objPHPExcel->getProperties()->setCreator("receive")
    ->setLastModifiedBy("receive")
    ->setTitle("Office 2007 XLSX Reserved")
    ->setSubject("Reserved Report")
    ->setDescription("Reserved Excel Report")
    ->setKeywords("office 2007 openxml php")
    ->setCategory("Excel result file");


// Create a new sheet for Job Order Particulars
$reservedSheet = $objPHPExcel->createSheet(0);


// Fetch parameters
$startDate = $conn->real_escape_string($_GET['startDate']);
$endDate = $conn->real_escape_string($_GET['endDate']);
// $edp = isset($_GET['edp']) ? $conn->real_escape_string($_GET['edp']) : '';
$status = isset($_GET['status']) ? $conn->real_escape_string($_GET['status']) : '';
$reserveNoFilter = isset($_GET['reserve_no']) ? $conn->real_escape_string($_GET['reserve_no']) : '';
$searchEmployeeNo = isset($_GET['employee_no']) ? $conn->real_escape_string($_GET['employee_no']) : '';

    // Format dates
    if (!empty($startDate)) {
        $startDate = date('Y-m-d', strtotime($startDate));
    }
    if (!empty($endDate)) {
        $endDate = date('Y-m-d', strtotime($endDate));
    }


// $startDate = date('F j, Y', strtotime($startDate));
// $endDate = date('F j, Y', strtotime($endDate));

// $startDate = date('Y-m-d', strtotime($startDate));
// $endDate = date('Y-m-d', strtotime($endDate));

// Adjust title based on date
if (empty($startDate) || empty($endDate)) {
    $reportTitle = "Reserve - No Date Filter";
} elseif ($startDate === $endDate) {
    $reportTitle = "Reserve as of $startDate";
} else {
    $reportTitle = "Reserve from $startDate to $endDate";
}


$employeeFilter = !empty($searchEmployeeNo) ? "FOR Employee: $searchEmployeeNo" : "FOR ALL EMPLOYEES";
$filename = "reserveds_{$startDate}" . ($startDate !== $endDate ? "_to_{$endDate}" : "") . (!empty($edp) ? "_EMP$edp" : "") . ".xlsx";

// **Styles**
$styleRed = [
    'font' => ['bold' => true, 'size' => 14, 'color' => ['rgb' => 'FF0000']],
    'alignment' => ['horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER],
];

$styleGold = [
    'font' => [
        'bold' => true,
        'size' => 12,
        'color' => ['rgb' => 'FFFFFF'] // White text
    ],
    'alignment' => [
        'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER
    ],
    'borders' => [
        'allborders' => ['style' => PHPExcel_Style_Border::BORDER_THIN]
    ],
    'fill' => [
        'type' => PHPExcel_Style_Fill::FILL_SOLID,
        'color' => ['rgb' => '215C98'] // Deep Blue Background
    ]
];


// **Set Headers**
$reservedSheet->mergeCells('B1:I1')->setCellValue('B1', 'Reserved Summary Report.');
$logo2 = new PHPExcel_Worksheet_Drawing();
$logo2->setName('Logo');
$logo2->setDescription('Company Logo');
$logo2->setPath('logo.png'); // Update with your actual logo file path
$logo2->setHeight(70);
$logo2->setCoordinates('A1');
$logo2->setWorksheet($reservedSheet);

$reservedSheet->mergeCells('B2:I2')->setCellValue('B2', $reportTitle);
$reservedSheet->mergeCells('B3:I3')->setCellValue('B3', $employeeFilter);

$reservedSheet->getStyle("B1")->applyFromArray($styleRed)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
$reservedSheet->getStyle("B2")->applyFromArray($styleRed)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
$reservedSheet->getStyle("B3")->applyFromArray($styleRed)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);

// **Column Headers**
$headers = ["RESERVED NO.", "EMPLOYEE ID", "DATE", "CONTACT", "PAYMENT TYPE", "STATUS", "INSTRUCTION TO CLAIM", "REMARKS", "PROGRESS"];

$row = 4;
$col = 'A';
foreach ($headers as $header) {
    $reservedSheet->setCellValue($col . $row, $header);
    $col++;
}

$reservedSheet->getStyle("A$row:I$row")->applyFromArray($styleGold);

// **Fetch Reserved**
$reservationQuery = "
SELECT 
    rsrvtn.reserve_no,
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
    // $conditions[] = "DATE(rsrvtn.reserved_date) BETWEEN '$startDate' AND '$endDate'";
        $conditions[] = "rsrvtn.reserved_date BETWEEN '{$startDate} 00:00:00' AND '{$endDate} 23:59:59'";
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
$reservationQuery .= " ORDER BY rsrvtn.reserve_no DESC";

// Execute the main reservation query
$reservationResult = $conn->query($reservationQuery);

if ($reservationResult === false) {
    header('Content-Type: application/json');
    echo json_encode(["status" => "error", "message" => "Failed to fetch job orders", "error" => $conn->error]);
    exit;
}

// **Populate Job Order Particulars Data**
$row++;
while ($itemReserve = $reservationResult->fetch_assoc()) {
    $reserveNos[] = $itemReserve['reserve_no']; // collect reserve_no
    $colitemReserves = 'A';
    $reservedSheet->setCellValue($colitemReserves++ . $row, $itemReserve['reserve_no']);
    $reservedSheet->setCellValue($colitemReserves++ . $row, $itemReserve['employee_no']);
    $reservedSheet->setCellValue($colitemReserves++ . $row, date('Y-m-d', strtotime($itemReserve['reserved_date'])));
    $reservedSheet->setCellValue($colitemReserves++ . $row, $itemReserve['contact_no']);
    $reservedSheet->setCellValue($colitemReserves++ . $row, $itemReserve['payment_type']);
    $reservedSheet->setCellValue($colitemReserves++ . $row, $itemReserve['status']);
    $reservedSheet->setCellValue($colitemReserves++ . $row, $itemReserve['instruction_for_claim']);
    $reservedSheet->setCellValue($colitemReserves++ . $row, $itemReserve['remarks']);
    $reservedSheet->setCellValue($colitemReserves++ . $row, $itemReserve['progress']);
    $row++;
}


foreach (range('A', 'H') as $columnID) {
    $reservedSheet->getColumnDimension($columnID)->setAutoSize(true);
}

// // **Finalize Excel File**
$reservedSheet->setTitle("Reseerved Summary");

// Create a new sheet for Job Order Particulars
$itemsReservedSheet = $objPHPExcel->createSheet(1);



// **Set Headers**
$itemsReservedSheet->mergeCells('B1:H1')->setCellValue('B1', 'Reserved Detailed Report');
$logo2 = new PHPExcel_Worksheet_Drawing();
$logo2->setName('Logo');
$logo2->setDescription('Company Logo');
$logo2->setPath('logo.png'); // Update with your actual logo file path
$logo2->setHeight(70);
$logo2->setCoordinates('A1');
$logo2->setWorksheet($itemsReservedSheet);

$itemsReservedSheet->mergeCells('B2:H2')->setCellValue('B2', $reportTitle);
$itemsReservedSheet->mergeCells('B3:H3')->setCellValue('B3', $employeeFilter);

// Apply style (assuming you have a predefined style for headers)
$itemsReservedSheet->getStyle("B1")->applyFromArray($styleRed)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
$itemsReservedSheet->getStyle("B2")->applyFromArray($styleRed)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
$itemsReservedSheet->getStyle("B3")->applyFromArray($styleRed)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);


// Prepare string for SQL IN clause
$reserveNosStr = "'" . implode("','", $reserveNos) . "'";

$itemReserveSQL = "
    SELECT 
        rsrvtntms.reserve_no,
        rsrvtntms.reserve_item_id,
        items.code,
        items.name AS item_name,
        items.description,
        items.category,
        rsrvtntms.qty,
        items.unit,
        rsrvtntms.price
    FROM reservation_items rsrvtntms
    LEFT JOIN reservations rsrv ON rsrv.reserve_no = rsrvtntms.reserve_no
    LEFT JOIN items ON items.id = rsrvtntms.item_code
    LEFT JOIN users ON users.id = rsrv.employee_id
    WHERE rsrvtntms.reserve_no IN ($reserveNosStr) ORDER BY rsrvtntms.reserve_no DESC
    ";

$itemReserveResult = $conn->query($itemReserveSQL);


if ($itemReserveResult === false) {

    header('Content-Type: application/json');
    echo json_encode(["status" => "error", "message" => "Failed to fetch particulars", "error" => $conn->error]);
    exit;
}

// **Set Headers for Particulars Sheet**
$headersitemReserve = ["Reserve No", "Item Code", "Item Name", "Description", "Quantity", "Unit", "Price", "Category"];

$rowitemReserve = 4;
$colParticulars = 'A';

foreach ($headersitemReserve as $header) {
    $itemsReservedSheet->setCellValue($colParticulars . $rowitemReserve, $header);
    $colParticulars++;
}

$itemsReservedSheet->getStyle("A$rowitemReserve:H$rowitemReserve")->applyFromArray($styleGold);

// **Populate Job Order Particulars Data**
$rowitemReserve++;

while ($itemReserve = $itemReserveResult->fetch_assoc()) {
    $colitemReserves = 'A';
    $itemsReservedSheet->setCellValue($colitemReserves++ . $rowitemReserve, $itemReserve['reserve_no']);
    $itemsReservedSheet->setCellValue($colitemReserves++ . $rowitemReserve, $itemReserve['code']);
    $itemsReservedSheet->setCellValue($colitemReserves++ . $rowitemReserve, $itemReserve['item_name']);
    $itemsReservedSheet->setCellValue($colitemReserves++ . $rowitemReserve, $itemReserve['description']);
    $itemsReservedSheet->setCellValue($colitemReserves++ . $rowitemReserve, $itemReserve['qty']);
    $itemsReservedSheet->setCellValue($colitemReserves++ . $rowitemReserve, $itemReserve['unit']);
    $itemsReservedSheet->setCellValue($colitemReserves++ . $rowitemReserve, $itemReserve['price']);
    $itemsReservedSheet->setCellValue($colitemReserves++ . $rowitemReserve, $itemReserve['category']);
    $rowitemReserve++;
}

foreach (range('A', 'H') as $columnID) {
    $itemsReservedSheet->getColumnDimension($columnID)->setAutoSize(true);
}
foreach (range('A', 'I') as $columnID) {
    $reservedSheet->getColumnDimension($columnID)->setAutoSize(true);
}


$itemsReservedSheet->setTitle("Reserved Details");

// Set active sheet to first before saving
$objPHPExcel->setActiveSheetIndex(0);
$objPHPExcel->removeSheetByIndex(2);
// Redirect output to client browser (Excel2007)
// Output to browser
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$filename\"");
header('Cache-Control: max-age=0');

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$objWriter->save('php://output');
exit;