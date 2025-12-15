<?php
require_once '../../../../lib/auth.php';
require_login();
require_admin();
require_once '../../../../lib/db.php';

$pdo = db_connect();

$room_id = $_GET['room_id'] ?? 0;

// Fetch room
$stmt = $pdo->prepare("SELECT * FROM rooms WHERE id = ?");
$stmt->execute([$room_id]);
$room = $stmt->fetch();

if (!$room) {
    echo "Room not found";
    exit;
}

// Fetch images
$stmt = $pdo->prepare("SELECT * FROM room_images WHERE room_id = ?");
$stmt->execute([$room_id]);
$images = $stmt->fetchAll();

// Upload handling
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {
    $file = $_FILES['image'];

    if ($file['error'] === 0) {
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array($ext, $allowed)) {
            $filename = uniqid() . '.' . $ext;
            $destination = '../../../../uploads/rooms/' . $filename;

            if (move_uploaded_file($file['tmp_name'], $destination)) {
                $stmt = $pdo->prepare(
                    "INSERT INTO room_images (room_id, image_path) VALUES (?, ?)"
                );
                $stmt->execute([$room_id, $filename]);

                header("Location: index.php?room_id=" . $room_id);
                exit;
            }
        }
    }
}
?>

<?php include '../../../../includes/header.php'; ?>

<h2>Room Images — Room <?= htmlspecialchars($room['room_number']) ?></h2>

<a href="../index.php">← Back to Rooms</a>
<br><br>

<h3>Upload New Image</h3>
<form method="POST" enctype="multipart/form-data">
    <input type="file" name="image" required>
    <button type="submit">Upload</button>
</form>

<hr>

<h3>Existing Images</h3>

<?php if (empty($images)): ?>
    <p>No images uploaded.</p>
<?php endif; ?>

<?php foreach ($images as $img): ?>
    <div style="display:inline-block; margin:10px; text-align:center;">
        <img src="/room-reservation/uploads/rooms/<?= htmlspecialchars($img['image_path']) ?>"
             width="150" style="display:block;"><br>

        <a href="delete.php?id=<?= $img['id'] ?>&room_id=<?= $room_id ?>"
           onclick="return confirm('Delete image?');">Delete</a>
    </div>
<?php endforeach; ?>

<?php include '../../../../includes/footer.php'; ?>
