<?php
require_once __DIR__ . '/../../../lib/auth.php';
require_login();
require_role('admin');
require_once __DIR__ . '/../../../lib/db.php';

$pdo = db_connect();
$id = $_GET['id'] ?? 0;

// Prevent deleting yourself
if ($id == $_SESSION['user_id']) {
    die("You cannot delete your own account.");
}

// Prevent deleting last admin
$stmt = $pdo->prepare("SELECT role FROM users WHERE id=?");
$stmt->execute([$id]);
$role = $stmt->fetchColumn();
if ($role === 'admin') {
    $countAdmins = $pdo->query("SELECT COUNT(*) FROM users WHERE role='admin'")->fetchColumn();
    if ($countAdmins <= 1) {
        die("Cannot delete the last admin.");
    }
}

$stmt = $pdo->prepare("DELETE FROM users WHERE id=?");
$stmt->execute([$id]);

header("Location: index.php");
exit;