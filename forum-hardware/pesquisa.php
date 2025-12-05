<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/controllers/UserController.php';
require_once __DIR__ . '/controllers/FollowController.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id_follow'])) {
    $controller = new FollowController($pdo);
    $controller->toggle();
} else {
    $controller = new UserController($pdo);
    $controller->pesquisa();
}