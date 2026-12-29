<?php
require __DIR__ . '/vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Set Header
$headers = ['NIM', 'Nama', 'Email', 'No HP', 'Prodi'];
$col = 'A';
foreach ($headers as $header) {
    $sheet->setCellValue($col . '1', $header);
    $sheet->getStyle($col . '1')->getFont()->setBold(true);
    $sheet->getStyle($col . '1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFFFFF00'); // Yellow background for header
    $col++;
}

// Set Example Row 1
$sheet->setCellValue('A2', '23122357');
$sheet->setCellValue('B2', 'MOCH. RIJAL SYAFRUDIN');
$sheet->setCellValue('C2', 'mochrijalsyafrudin73430@gmail.com');
$sheet->setCellValue('D2', '08123456789');
$sheet->setCellValue('E2', 'SI-A');

// Set Example Row 2
$sheet->setCellValue('A3', '23132442');
$sheet->setCellValue('B3', 'MOH. ALI IMRON');
$sheet->setCellValue('C3', 'aliimron82476@gmail.com');
$sheet->setCellValue('D3', '08987654321');
$sheet->setCellValue('E3', 'SI-B');

// Auto size columns
foreach (range('A', 'E') as $columnID) {
    $sheet->getColumnDimension($columnID)->setAutoSize(true);
}

$writer = new Xlsx($spreadsheet);
$filePath = __DIR__ . '/public/template/template_mahasiswa.xlsx';

if (!file_exists(dirname($filePath))) {
    mkdir(dirname($filePath), 0777, true);
}

$writer->save($filePath);
echo "Berhasil membuat file Excel di " . $filePath . "\n";
