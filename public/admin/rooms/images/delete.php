<?php
require_once '../../../../lib/auth.php';
require_login();
require_admin();
require_once '../../../../lib/db.php';

$pdo = db_connect();

$id = $_GET['id'] ?? 0;
$room_id = $_GET['room_id'] ?? 0;

// Fetch image
$stmt = $pdo->prepare("SELECT image_path FROM room_images WHERE id = ?");
$stmt->execute([$id]);
$image = $stmt->fetch();

if ($image) {
    $file = '../../../../uploads/rooms/' . $image['image_path'];
    if (file_exists($file)) {
        unlink($file);
    }

    $stmt = $pdo->prepare("DELETE FROM room_images WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: index.php?room_id=" . $room_id);
exit;
