
<?php

require_once __DIR__ . "/../app/Core/Router.php";

$router = new Router();

// Trang chủ
$router->add("home", "HomeController", "index");

// Attendance Records
$router->add(
    "attendance",
    "AttendanceRecordController",
    "index"
);

$router->add(
    "attendance-create",
    "AttendanceRecordController",
    "create"
);

$router->add(
    "attendance-store",
    "AttendanceRecordController",
    "store"
);

$router->add(
    "attendance-edit",
    "AttendanceRecordController",
    "edit"
);

$router->add(
    "attendance-update",
    "AttendanceRecordController",
    "update"
);

$router->add(
    "attendance-delete",
    "AttendanceRecordController",
    "delete"
);

// Điều hướng request
$router->dispatch();
