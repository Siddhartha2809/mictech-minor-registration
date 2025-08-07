<?php
require 'vendor/autoload.php'; // Make sure PhpSpreadsheet is installed
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Validate input
if (!isset($_GET['branch']) || trim($_GET['branch']) === "") {
    die('Branch not specified.');
}

$branch = trim($_GET['branch']);
$minor = isset($_GET['minor_course']) ? trim($_GET['minor_course']) : "";

// DB Connection
$conn = new mysqli('localhost', 'root', '', 'student_registration'); // Update DB name if different
if ($conn->connect_error) {
    die("Database connection failed.");
}

// Prepare query based on minor course filter
if ($minor !== "") {
    $stmt = $conn->prepare("SELECT name, regno, email, phone, minor_course 
                            FROM studentss 
                            WHERE branch = ? AND minor_course = ? 
                            ORDER BY name");
    $stmt->bind_param("ss", $branch, $minor);
    $filename = "students_{$branch}_{$minor}.xlsx";
} else {
    $stmt = $conn->prepare("SELECT name, regno, email, phone, minor_course 
                            FROM studentss 
                            WHERE branch = ? AND minor_course IS NOT NULL 
                            ORDER BY name");
    $stmt->bind_param("s", $branch);
    $filename = "students_{$branch}.xlsx";
}

$stmt->execute();
$res = $stmt->get_result();

// Create Spreadsheet
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Set header row
$sheet->setCellValue('A1', 'Name')
      ->setCellValue('B1', 'Reg No')
      ->setCellValue('C1', 'Email')
      ->setCellValue('D1', 'Phone')
      ->setCellValue('E1', 'Minor Course');

// Populate rows
$rowNum = 2;
while ($row = $res->fetch_assoc()) {
    $sheet->setCellValue('A' . $rowNum, $row['name'])
          ->setCellValue('B' . $rowNum, $row['regno'])
          ->setCellValue('C' . $rowNum, $row['email'])
          ->setCellValue('D' . $rowNum, $row['phone'])
          ->setCellValue('E' . $rowNum, $row['minor_course']);
    $rowNum++;
}

// Output as Excel
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment;filename=\"$filename\"");
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit();
?>
