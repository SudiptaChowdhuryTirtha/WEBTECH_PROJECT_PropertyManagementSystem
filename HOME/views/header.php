<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Property Management System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@700&display=swap" />
    <link rel="stylesheet" href="style.css?v=<?= filemtime(__DIR__ . '/../style.css') ?>" />
  </head>
  <body>
    <header class="navbar">
      <a href="index.php" class="brand">Property Management System</a>
      <nav>
        <a href="#listings">Homes</a>
        <a href="#how">How it works</a>
        <a href="../LOGIN/index.php">Log in</a>
        <a href="../LOGIN/index.php?page=register" class="btn">Register</a>
      </nav>
    </header>
