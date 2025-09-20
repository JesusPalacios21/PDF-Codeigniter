<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Héroes</title>
</head>
<body>

    <?= $estilos ?>

    <div class="text-center mb-1">
        <h1>Reporte de Superhéroes</h1>
        <h2>Editorial: <?= $publisher_name ?></h2>
    </div>

    <table class="table mb-2">
        <colgroup>
            <col style="width:25%">
            <col style="width:75%">
        </colgroup>
        <thead>
            <tr class="bg-secondary">
                <th>Superhéroe</th>
                <th>Poderes</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($rows)): ?>
                <tr>
                    <td colspan="2" class="text-center">No se encontraron héroes para esta editorial.</td>
                </tr>
            <?php else: ?>
                <?php foreach($rows as $row): ?>
                <tr>
                    <td><?= $row['superhero_name']?></td>
                    <td><?= $row['poderes']?></td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>