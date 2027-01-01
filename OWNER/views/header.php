
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Owner Dashboard</title>
    <link rel="stylesheet" href="owner.css">
</head>

<body>

    <div class="owner-container">

        <div class="owner-sidebar">

            <h2>Owner Panel</h2>

            <p>
                Welcome,
                <?php echo htmlspecialchars($_SESSION["name"]); ?>
            </p>

            <nav>
                <button onclick="ownerShowSection('owner-dashboard')">
                    Dashboard
                </button>

                <button onclick="ownerShowSection('owner-my-properties')">
                    My Properties
                </button>

                <button onclick="ownerShowSection('owner-add-property')">
                    Add Property
                </button>

                <button onclick="ownerShowSection('owner-appointments')">
                    Appointments
                </button>

                <a href="../LOGIN/index.php?page=logout">
                    Logout
                </a>
            </nav>

        </div>

        <div class="owner-main-content">
