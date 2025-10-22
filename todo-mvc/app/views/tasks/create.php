<?php
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Nueva Tarea</title>
</head>
<body>
    <h1>Crear Tarea</h1>
    <?php $bp = defined('BASE_PATH') ? BASE_PATH : ''; ?>
    <a href="<?= $bp ?>/">Volver</a>

    <form method="POST" action="<?= $bp ?>/create">
        <input type="text" name="title" placeholder="Nueva tarea" required>
        <button type="submit">Guardar</button>
    </form>
</body>
</html>
