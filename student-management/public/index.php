<?php

session_start();

require_once '../config/config.php';
require_once '../app/core/Database.php';
require_once '../app/core/Router.php';

$url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : '';

$router = new Router();
$router->route($url);