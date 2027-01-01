<?php
session_start();

if (($_SESSION["role"] ?? "") !== "admin") {
    header("Location: ../LOGIN/index.php");
    exit;
}

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/controllers/AdminController.php';

$controller = new AdminController($pdo);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    switch ($_POST["action"] ?? "") {
        case "save_property":
            $controller->saveProperty();
            break;
        case "delete_property":
            $controller->deleteProperty();
            break;
        case "set_status":
            $controller->setStatus();
            break;
        case "delete_user":
            $controller->deleteUser();
            break;
        default:
            header("Location: index.php");
    }
} else {
    $controller->dashboard();
}
