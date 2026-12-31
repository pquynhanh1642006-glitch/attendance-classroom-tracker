<?php
// Start session for CSRF protection
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../app/Core/Router.php";

$router = new Router();

$router->add("home", "HomeController", "index");
$router->add("interaction-logs", "InteractionLogController", "index");
$router->add("interaction-log-create", "InteractionLogController", "create");
$router->add("interaction-log-store", "InteractionLogController", "store");
$router->add("interaction-log-edit", "InteractionLogController", "edit");
$router->add("interaction-log-update", "InteractionLogController", "update");
$router->add("interaction-log-delete", "InteractionLogController", "delete");

$router->dispatch();
