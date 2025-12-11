<?php
require_once '../../../lib/auth.php';
require_login();
require_admin();
require_once '../../../lib/db.php';

$id = $_GET['id'] ?? 0;

$pdo = db_connect();
$stmt = $pdo->prepare("DELETE FROM rooms WHERE id = ?");
$stmt->execute([$id]);

header("Location: index.php");
exit;
