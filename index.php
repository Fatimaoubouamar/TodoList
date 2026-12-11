<?php

declare(strict_types=1);

date_default_timezone_set('Africa/Tunis');

session_start();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/app/models/Task.php';
require_once __DIR__ . '/app/controllers/TaskController.php';

const ROUTES = [
    'index'  => 'GET',
    'add'    => 'POST',
    'edit'   => 'GET',
    'update' => 'POST',
    'toggle' => 'POST',
    'delete' => 'POST',
];

$action = $_GET['action'] ?? 'index';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

try {
    $controller = new TaskController(new Task(getPDO()));


    if (!is_string($action) || !array_key_exists($action, ROUTES)) {
        $controller->notFound();
        exit;
    }

    if (ROUTES[$action] !== $method) {
        http_response_code(405);
        header('Allow: ' . ROUTES[$action]);
        exit('405 - Méthode non autorisée.');
    }

    switch ($action) {
        case 'index':  $controller->index();  break;
        case 'add':    $controller->add();    break;
        case 'edit':   $controller->edit();   break;
        case 'update': $controller->update(); break;
        case 'toggle': $controller->toggle(); break;
        case 'delete': $controller->delete(); break;
    }
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo '<!DOCTYPE html><meta charset="utf-8"><title>Erreur</title>'
       . '<p>Une erreur est survenue. Vérifiez la configuration de la base de données (config/database.php).</p>';
}
