<?php

require_once __DIR__ . "/../Core/Controller.php";

class HomeController extends Controller
{
    public function index()
    {
        $data = [
            "title" => "Attendance & Classroom Engagement Tracker"
        ];

        $this->view("home", $data);
    }
}