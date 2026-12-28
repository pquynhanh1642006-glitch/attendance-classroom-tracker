<?php

require_once __DIR__ . "/../app/Core/Router.php";

$router = new Router();

$router->add("home", "HomeController", "index");

$router->dispatch();