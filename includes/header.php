<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../config.php';
$user = $_SESSION['user_name'] ?? null;
$role = $_SESSION['user_role'] ?? null;
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Room Reservation System</title>
    <style>
        body { font-family: Arial; margin: 0; padding: 0; }
        nav { background: #444; color: #fff; padding: 10px; }
        nav a { color: #fff; margin-right: 15px; text-decoration: none; }
        nav span { margin-right: 15px; }
        .container { padding: 20px; }
    </style>
</head>
<body>

<nav>
    <a href="<?= BASE_URL ?>/index.php">Home</a>
    <a href="<?= BASE_URL ?>/rooms.php">Rooms</a>

    <?php if ($user): ?>
        <span>Welcome, <?= htmlspecialchars($user) ?> (<?= htmlspecialchars($role) ?>)</span>
        <?php if ($role === 'admin'): ?>
            <a href="<?= BASE_URL ?>/admin/dashboard.php">Admin Dashboard</a>
        <?php else: ?>
            <a href="<?= BASE_URL ?>/traveller/home.php">My Home</a>
        <?php endif; ?>
        <a href="<?= BASE_URL ?>/auth/logout.php">Logout</a>
    <?php else: ?>
        <a href="<?= BASE_URL ?>/auth/login.php">Login</a>
        <a href="<?= BASE_URL ?>/auth/register.php">Register</a>
    <?php endif; ?>

</nav>
<div class="container">
