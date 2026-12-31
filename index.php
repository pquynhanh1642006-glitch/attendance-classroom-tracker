<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/controllers/QuizSessionController.php';

$db = (new Database())->connect();
$controller = new QuizSessionController($db);
$controller->handle();
