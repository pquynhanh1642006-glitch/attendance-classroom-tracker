<?php

class Router
{
    private $routes = [];

    public function add($route, $controller, $method)
    {
        $this->routes[$route] = [$controller, $method];
    }

    public function dispatch()
    {
        $route = $_GET["route"] ?? "home";

        if (!is_string($route) || !isset($this->routes[$route])) {
            http_response_code(404);
            echo "404 - Page Not Found";
            return;
        }

        $controller = $this->routes[$route][0];
        $method = $this->routes[$route][1];

        require_once __DIR__ . "/../Controllers/" . $controller . ".php";

        $object = new $controller();
        $object->$method();
    }
}