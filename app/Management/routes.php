<?php

require_once __DIR__ . '/bootstrap.php';

$modules = [
    'users' => 'UserController',
    'courses' => 'CourseController'
];

foreach ($modules as $module => $controller) {

    $router->add($module, $controller, 'index');

    foreach (['create', 'store', 'edit', 'update', 'delete']
        as $action) {

        $router->add(
            $module . '/' . $action,
            $controller,
            $action
        );
    }
}

$router->add(
    'management/login',
    'ManagementAuthController',
    'login'
);

$router->add(
    'management/authenticate',
    'ManagementAuthController',
    'authenticate'
);

$router->add(
    'management/logout',
    'ManagementAuthController',
    'logout'
);