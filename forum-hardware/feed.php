<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/controllers/PostController.php';

$controller = new PostController($pdo);
$controller->feed();