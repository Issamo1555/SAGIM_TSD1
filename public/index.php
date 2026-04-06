<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Controller\TaskController;

$controller = new TaskController();
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($path === '/add') {
        $controller->addTask($_POST);
        header('Location: /');
        exit;
    }
    if ($path === '/delete') {
        $controller->deleteTask($_POST);
        header('Location: /');
        exit;
    }
}

$controller->showTasks();
