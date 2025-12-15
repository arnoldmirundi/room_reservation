<?php
require_once '../../lib/auth.php';
require_login();
require_traveller();
require_once '../../lib/db.php';

$pdo = db_connect();
$id = $_GET['id'] ?? 0;

// fetch room
$stmt = $pdo->prepare("
    SELECT r.*, c.name AS category_name
    FROM rooms r
    JOIN room_categories c ON r.category_id = c.id
    WHERE r.id = ?
");
$stmt->execute([$id]);
$room = $stmt->fetch();

if (!$room) {
    echo "Room not found";
    exit;
}

// fetch images
$stmt = $pdo->prepare("SELECT * FROM room_images WHERE room_id = ?");
$stmt->execute([$id]);
$images = $stmt->fetchAll();
?>

<?php include '../../includes/header.php'; ?>

<h2><?= htmlspecialchars($room['code']) ?></h2>
<p><strong>Category:</strong> <?= htmlspecialchars($room['category_name']) ?></p>
<p><?= nl2br(htmlspecialchars($room['title'])) ?></p>
<p><strong>Price:</strong> $<?= $room['price'] ?></p>

<hr>

<h3>Room Images</h3>

<?php if (empty($images)): ?>
    <p>No images available.</p>
<?php endif; ?>

<?php foreach ($images as $img): ?>
    <img src="/room-reservation/uploads/rooms/<?= htmlspecialchars($img['image_path']) ?>"
         width="200" style="margin:10px;">
<?php endforeach; ?>

<hr>
<h3>Book This Room</h3>

<?php if (!empty($message)): ?>
    <p style="color:red"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<form method="POST">
    <label>Guest Name</label><br>
    <input name="guest_name" required><br><br>

    <label>Email</label><br>
    <input type="email" name="guest_email" required><br><br>

    <label>Phone</label><br>
    <input name="guest_phone" required><br><br>

    <label>Check-in</label><br>
    <input type="date" name="checkin" required><br><br>

    <label>Check-out</label><br>
    <input type="date" name="checkout" required><br><br>

    <button type="submit">Reserve Room</button>
</form>
<br>
<a href="rooms.php">← Back to Rooms</a>

<?php include '../../includes/footer.php'; ?>