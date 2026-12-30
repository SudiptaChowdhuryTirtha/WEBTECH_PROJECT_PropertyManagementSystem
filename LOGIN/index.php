<?php
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/controllers/AuthController.php';

$controller = new AuthController($pdo);
$page = $_GET["page"] ?? "login";

switch ($page) {
    case "register":
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $controller->register();
        } else {
            $controller->registerForm();
        }
        break;
    case "logout":
        $controller->logout();
        break;
    default:
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $controller->login();
        } else {
            $controller->loginForm();
        }
}
