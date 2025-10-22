<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Gestión de Tareas</title>
</head>
<body>
    <h1>Mis Tareas</h1>
    <?php $bp = defined('BASE_PATH') ? BASE_PATH : ''; ?>
    <a href="<?= $bp ?>/">Inicio</a> | <a href="<?= $bp ?>/create">Nueva Tarea</a>
    <hr>

    <?php include __DIR__ . '/../layout/header.php'; ?>

    <?php if (!isset($tasks) || !is_array($tasks)) { $tasks = []; } ?>

    <ul>
    <?php foreach ($tasks as $task): ?>
        <li>
            <?= htmlspecialchars($task['title']) ?>
            <?= $task['completed'] ? '(Completada)' : '' ?>
            <a href="<?= $bp ?>/complete?id=<?= $task['id'] ?>">✔</a>
            <a href="<?= $bp ?>/delete?id=<?= $task['id'] ?>">■</a>
        </li>
    <?php endforeach; ?>
    </ul>

    <?php
    ?>

</body>
</html>
