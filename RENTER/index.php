<?php
session_start();

if (($_SESSION["role"] ?? "") !== "renter") {
    header("Location: ../LOGIN/index.php");
    exit;
}

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/controllers/RenterController.php';

$controller = new RenterController($pdo, $_SESSION["renter"]);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["favorite_id"])) {
        $controller->toggleFavorite();
    } else {
        $controller->book();
    }
} else {
    $page = $_GET["page"] ?? "properties";
    switch ($page) {
        case "favorites":
            $controller->favorites();
            break;
        case "book":
            $controller->bookForm();
            break;
        case "appointments":
            $controller->appointments();
            break;
        default:
            $controller->properties();
    }
}
