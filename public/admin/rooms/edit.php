<?php
require_once '../../../lib/auth.php';
require_login();
require_admin();
require_once '../../../lib/db.php';

$pdo = db_connect();

$id = $_GET['id'] ?? 0;

// fetch categories
$categories = $pdo->query("SELECT * FROM room_categories ORDER BY name ASC")->fetchAll();

// fetch room
$stmt = $pdo->prepare("SELECT * FROM rooms WHERE id = ?");
$stmt->execute([$id]);
$room = $stmt->fetch();

if (!$room) {
    echo "Room not found";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cat   = $_POST['category_id'];
    $code  = trim($_POST['code']);       // room number
    $title = trim($_POST['title']);      // description
    $price = $_POST['price'];
    $status = $_POST['status'];          // availability

    $stmt = $pdo->prepare("
        UPDATE rooms
        SET category_id=?, code=?, title=?, price=?, status=?
        WHERE id=?
    ");
    $stmt->execute([$cat, $code, $title, $price, $status, $id]);

    header("Location: index.php");
    exit;
}
?>
<?php include '../../../includes/header.php'; ?>

<h2>Edit Room</h2>

<form method="POST">
    <label>Category:</label><br>
    <select name="category_id">
        <?php foreach ($categories as $c): ?>
            <option value="<?= $c['id'] ?>" 
                <?= $c['id']==$room['category_id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($c['name']) ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Room Number:</label><br>
    <input type="text" name="code" value="<?= htmlspecialchars($room['code']) ?>" required><br><br>

    <label>Description:</label><br>
    <textarea name="title"><?= htmlspecialchars($room['title']) ?></textarea><br><br>

    <label>Price:</label><br>
    <input type="number" name="price" step="0.01" value="<?= $room['price'] ?>" required><br><br>

    <label>Status:</label><br>
    <select name="status" required>
        <option value="available" <?= $room['status'] === 'available' ? 'selected' : '' ?>>Available</option>
        <option value="booked" <?= $room['status'] === 'booked' ? 'selected' : '' ?>>Booked</option>
        <option value="maintenance" <?= $room['status'] === 'maintenance' ? 'selected' : '' ?>>Maintenance</option>
    </select><br><br>

    <button type="submit">Update Room</button>
</form>

<?php include '../../../includes/footer.php'; ?>