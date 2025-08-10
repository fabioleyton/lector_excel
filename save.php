<?php
// Cargar la librería de PHPSpreadsheet
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

if (isset($_POST['data'])) {
    // Crear un nuevo archivo Excel
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Recorrer los datos enviados desde el formulario
    foreach ($_POST['data'] as $row => $columns) {
        foreach ($columns as $col => $value) {
            // Asignar el valor a cada celda en el nuevo archivo Excel
            $sheet->setCellValue($col . $row, $value);
        }
    }

    // Crear el archivo Excel para descargar
    $writer = new Xlsx($spreadsheet);
    $filename = 'modified_excel.xlsx';

    // Cabeceras para la descarga
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="' . $filename . '"');
    header('Cache-Control: max-age=0');

    // Guardar el archivo y enviarlo al navegador para descargar
    $writer->save('php://output');
    exit;
} else {
    echo "No hay datos enviados para guardar.";
}
?>
