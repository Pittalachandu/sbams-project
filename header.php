<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SBAMS</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="layout">

    <aside class="sidebar">
        <div class="brand">
            <div class="brand-icon">🏢</div>
            <div>
                <h2>SBAMS</h2>
                <p>Smart Building</p>
            </div>
        </div>

        <nav class="nav-links">
            <a href="index.php">Dashboard</a>
            <a href="rooms.php">Rooms</a>
            <a href="energy.php">Energy Logs</a>
            <a href="maintenance.php">Maintenance</a>
            <a href="security.php">Security</a>
            <a href="logout.php" class="logout-link">Logout</a>
        </nav>
    </aside>

    <main class="main-content">
        <div class="topbar">
            <div>
                <h1>Smart Building Automation & Monitoring System</h1>
                <p>Professional monitoring dashboard for building operations</p>
            </div>
            <div class="user-badge">
                <?= htmlspecialchars($_SESSION['full_name'] ?? 'Admin') ?>
            </div>
        </div>