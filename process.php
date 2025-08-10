<?php
// Cargar la librería de PHPSpreadsheet
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

if (isset($_FILES['excel_file'])) {
    $inputFileName = $_FILES['excel_file']['tmp_name'];

    try {
        // Cargar el archivo Excel
        $spreadsheet = IOFactory::load($inputFileName);
        $worksheet = $spreadsheet->getActiveSheet();
        $highestRow = $worksheet->getHighestRow(); // Obtener la última fila
        $highestColumn = $worksheet->getHighestColumn(); // Obtener la última columna

        // Mostrar la tabla en HTML
        echo '<form method="POST" action="save.php">';
        echo '<table border="1">';
        for ($row = 1; $row <= $highestRow; $row++) {
            echo '<tr>';
            for ($col = 'A'; $col <= $highestColumn; $col++) {
                $cellValue = $worksheet->getCell($col . $row)->getValue();
                // Imprimir la celda como un campo editable
                echo '<td><input type="text" name="data[' . $row . '][' . $col . ']" value="' . htmlspecialchars($cellValue) . '"></td>';
            }
            echo '</tr>';
        }
        echo '</table>';
        // Botón para guardar cambios
        echo '<button type="submit">Guardar Cambios</button>';
        echo '</form>';
    } catch (\PhpOffice\PhpSpreadsheet\Reader\Exception $e) {
        die('Error al cargar el archivo: ' . $e->getMessage());
    }
} else {
    echo "Por favor, sube un archivo Excel.";
}
?>
