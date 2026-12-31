<?php

require_once __DIR__ . "/../app/Core/Router.php";

$router = new Router();

$router->add("home", "HomeController", "index");

require __DIR__ . "/../app/Management/routes.php";

$router->dispatch();