<?php

require_once __DIR__ . '/../models/task.php';

class TaskController {
    public function index() {
        $tasks = Task::all();
        include __DIR__ . '/../views/tasks/index.php';
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Task::create($_POST['title']);
            $location = (defined('BASE_PATH') ? BASE_PATH : '') . '/';
            header("Location: $location");
            exit;
        }
        include __DIR__ . '/../views/tasks/create.php';
    }

    public function complete($id) {
        Task::complete($id);
        $location = (defined('BASE_PATH') ? BASE_PATH : '') . '/';
        header("Location: $location");
        exit;
    }

    public function delete($id) {
        Task::delete($id);
        $location = (defined('BASE_PATH') ? BASE_PATH : '') . '/';
        header("Location: $location");
        exit;
    }
}
