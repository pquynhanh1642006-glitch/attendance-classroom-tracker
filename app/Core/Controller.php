<?php

class Controller
{
    protected function view($name, $data = [])
    {
        extract($data, EXTR_SKIP);

        require __DIR__ . "/../Views/" . $name . ".php";
    }
}