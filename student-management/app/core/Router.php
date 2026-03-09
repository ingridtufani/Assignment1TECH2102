<?php

class Router
{
    public function route($url)
    {
        switch ($url) {
            case '':
            case '/':
                require_once '../app/controllers/AuthController.php';
                $controller = new AuthController();
                $controller->login();
                break;

            case 'register':
                require_once '../app/controllers/AuthController.php';
                $controller = new AuthController();
                $controller->register();
                break;

            case 'logout':
                require_once '../app/controllers/AuthController.php';
                $controller = new AuthController();
                $controller->logout();
                break;

            case 'students':
                require_once '../app/controllers/StudentController.php';
                $controller = new StudentController();
                $controller->index();
                break;

            case 'students/create':
                require_once '../app/controllers/StudentController.php';
                $controller = new StudentController();
                $controller->create();
                break;

            case 'students/delete':
                require_once '../app/controllers/StudentController.php';
                $controller = new StudentController();
                $controller->delete();
                break;

            default:
                echo "404 - Page not found";
                break;
        }
    }
}