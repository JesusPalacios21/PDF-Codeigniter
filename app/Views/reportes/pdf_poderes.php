<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Poderes de <?= $hero_name ?></title>
</head>
<body>

    <?= $estilos ?>

    <div class="text-center mb-1">
        <h1>Poderes de <?= $hero_name ?></h1>
    </div>

    <p><strong>Poderes (IDs):</strong></p>
    <ul>
    <?php if (empty($powers)): ?>
        <li>Este superhéroe no tiene poderes registrados.</li>
    <?php else: ?>
        <?php foreach($powers as $power): ?>
            <li><?= $power['power_id'] ?></li>
        <?php endforeach; ?>
    <?php endif; ?>
    </ul>

</body>
</html>
