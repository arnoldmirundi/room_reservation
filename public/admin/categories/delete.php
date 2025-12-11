<?php
require_once '../../../lib/auth.php';
require_admin();
require_once '../../../lib/db.php';

$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("DELETE FROM room_categories WHERE id = ?");
$stmt->execute([$id]);

header("Location: index.php");
exit;
