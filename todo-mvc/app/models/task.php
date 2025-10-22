<?php

require_once __DIR__ . '/../core/database.php';

class Task {
    public static function all() {
        $stmt = Database::getConnection()->query("SELECT * FROM tasks ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function create($title) {
        $stmt = Database::getConnection()->prepare("INSERT INTO tasks (title) VALUES (?)");
        return $stmt->execute([$title]);
    }

    public static function complete($id) {
        $stmt = Database::getConnection()->prepare("UPDATE tasks SET completed = 1 WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public static function delete($id) {
        $stmt = Database::getConnection()->prepare("DELETE FROM tasks WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
