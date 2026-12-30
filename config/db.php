<?php
// Shared database connection. Any PHP page can use it with:
//   require_once __DIR__ . '/../config/db.php';   ->  gives $pdo

// XAMPP default settings
$host   = "localhost";
$port   = 3306;
$user   = "root";
$pass   = "";
$dbname = "property_management";

// If one PC has a different port or password, create config/db.local.php
// there and set only the values that differ. That file is not in git.
if (file_exists(__DIR__ . '/db.local.php')) {
    require __DIR__ . '/db.local.php';
}

try {
    $pdo = new PDO("mysql:host=$host;port=$port;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

    // First run on a new PC: create the database, tables and sample data
    $stmt = $pdo->prepare(
        "SELECT COUNT(*) FROM information_schema.tables
         WHERE table_schema = ? AND table_name IN ('users', 'properties', 'appointments', 'favorites')"
    );
    $stmt->execute([$dbname]);

    if ($stmt->fetchColumn() < 4) {
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4");
        $pdo->exec("USE `$dbname`");

        $sql = file_get_contents(__DIR__ . '/../database/property_management.sql');
        foreach (explode(";", $sql) as $query) {
            if (trim($query) !== "") {
                $pdo->exec($query);
            }
        }
    }

    $pdo->exec("USE `$dbname`");
} catch (PDOException $e) {
    die("Database connection failed. Start MySQL in the XAMPP Control Panel and check config/db.php.<br>"
        . htmlspecialchars($e->getMessage()));
}
