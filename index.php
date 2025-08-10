<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cargar Excel</title>
</head>
<body>
    <h1>Subir archivo Excel</h1>
    <form action="process.php" method="post" enctype="multipart/form-data">
        <input type="file" name="excel_file" accept=".xlsx, .xls">
        <button type="submit">Cargar y Mostrar</button>
    </form>
</body>
</html>
