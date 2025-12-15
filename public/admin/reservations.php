<?php
require_once '../../../lib/auth.php';
require_login();
require_role('admin');
require_once '../../../lib/db.php';

$pdo = db_connect();

// Confirm reservation
if (isset($_GET['confirm'])) {
    $stmt = $pdo->prepare("UPDATE reservations SET status='confirmed' WHERE id=?");
    $stmt->execute([$_GET['confirm']]);
}

// Cancel reservation
if (isset($_GET['cancel'])) {
    $stmt = $pdo->prepare("UPDATE reservations SET status='cancelled' WHERE id=?");
    $stmt->execute([$_GET['cancel']]);
}

// Fetch reservations
$stmt = $pdo->query("
    SELECT r.*, u.name AS user_name, rm.code AS room_code
    FROM reservations r
    JOIN users u ON r.user_id = u.id
    JOIN rooms rm ON r.room_id = rm.id
    ORDER BY r.created_at DESC
");
$reservations = $stmt->fetchAll();
?>