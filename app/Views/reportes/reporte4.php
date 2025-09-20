<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Héroes por Editorial</title>
    <style>
        body { font-family: sans-serif; margin: 2rem; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ccc; border-radius: 8px; }
        h1 { text-align: center; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        select, button { width: 100%; padding: 10px; margin-bottom: 20px; border-radius: 5px; border: 1px solid #ccc; }
        button { background-color: #007bff; color: white; border: none; cursor: pointer; }
        button:hover { background-color: #0056b3; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Generar Reporte de Héroes</h1>
        <form action="/reportes/generar_pdf" method="get">
            <label for="publisher_id">Selecciona una Editorial:</label>
            <select name="publisher_id" id="publisher_id">
                <?php foreach($publishers as $publisher): ?>
                    <option value="<?= $publisher['id'] ?>"><?= $publisher['publisher_name'] ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit">Generar Reporte PDF</button>
        </form>
    </div>
</body>
</html>