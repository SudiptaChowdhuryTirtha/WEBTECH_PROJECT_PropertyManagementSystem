
<?php

session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "owner") {
    header("Location: ../LOGIN/index.php");
    exit();
}

require_once '../config/db.php';
require_once 'controllers/OwnerController.php';

$ownerId = $_SESSION["user_id"];

$controller = new OwnerController($pdo, $ownerId);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $action = $_POST["action"] ?? "save";

    if ($action == "save") {
        $controller->save();

    } elseif ($action == "delete") {
        $controller->delete();

    } elseif ($action == "approve") {
        $controller->updateAppointmentStatus("Approved");

    } elseif ($action == "reject") {
        $controller->updateAppointmentStatus("Rejected");

    } else {
        header("Location: index.php");
        exit();
    }

} else {
    $controller->dashboard();
}
