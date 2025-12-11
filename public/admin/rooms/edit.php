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
    $cat = $_POST['category_id'];
    $num = trim($_POST['room_number']);
    $desc = trim($_POST['description']);
    $price = $_POST['price'];
    $avail = isset($_POST['is_available']) ? 1 : 0;

    $stmt = $pdo->prepare("
        UPDATE rooms
        SET category_id=?, room_number=?, description=?, price=?, is_available=?
        WHERE id=?
    ");
    $stmt->execute([$cat, $num, $desc, $price, $avail, $id]);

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
    <input type="text" name="room_number" value="<?= htmlspecialchars($room['room_number']) ?>" required><br><br>

    <label>Description:</label><br>
    <textarea name="description"><?= htmlspecialchars($room['description']) ?></textarea><br><br>

    <label>Price:</label><br>
    <input type="number" name="price" step="0.01" value="<?= $room['price'] ?>" required><br><br>

    <label>
        <input type="checkbox" name="is_available" <?= $room['is_available'] ? 'checked' : '' ?>>
        Available
    </label><br><br>

    <button type="submit">Update Room</button>
</form>

<?php include '../../../includes/footer.php'; ?>
