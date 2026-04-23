<?php
require_once __DIR__ . '/../includes/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehicle Rental System</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/style.css">

    <script src="../assets/js/main.js" defer></script>
</head>
<body>
<header>
    <div class="header-content">
        <h2>Vehicle Rental System</h2>
        <div class="header-subtitle">Drive Comfort. Travel with Confidence.</div>
    </div>
    <nav>
        <div class="nav-section">
            <a href="index.php" class="nav-item">Home</a>
            <a href="search.php" class="nav-item">Search</a>
        </div>
        
        <?php if (isLoggedIn()): ?>
            <!-- Logged in user section -->
            <div class="nav-section">

                <?php if (isAdmin()): ?>
                    <a href="add_vehicle.php" class="nav-item admin-item">Add Vehicle</a>
                <?php endif; ?>

                <span class="user-welcome">
                    Welcome, <?= clean($_SESSION['username']) ?>

                    <?php if (isAdmin()): ?>
                        <span class="admin-badge">(Admin)</span>
                    <?php endif; ?>
                </span>
            </div>

            <div class="nav-section">
                <a href="logout.php" class="nav-item logout-item">Logout</a>
            </div>

        <?php else: ?>
            <!-- Guest user section -->
            <div class="nav-section">
                <a href="login.php" class="nav-item">Login</a>
                <a href="register.php" class="nav-item register-item">Register</a>
            </div>
        <?php endif; ?>
    </nav>
</header>

<main>

    <?php if (!empty($_SESSION['success'])): ?>
        <div class="alert alert-success">
            <?= clean($_SESSION['success']) ?>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['error'])): ?>
        <div class="alert alert-error">
            <?= clean($_SESSION['error']) ?>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>