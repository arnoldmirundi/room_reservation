<?php
require_once '../../../lib/auth.php';
require_login();
require_admin();
require_once '../../../lib/db.php';

$pdo = db_connect();
$message = "";

$categories = $pdo->query("SELECT * FROM room_categories ORDER BY name ASC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cat = $_POST['category_id'];
    $num = trim($_POST['room_number']);
    $desc = trim($_POST['description']);
    $price = $_POST['price'];
    $avail = isset($_POST['is_available']) ? 1 : 0;

    $stmt = $pdo->prepare("
        INSERT INTO rooms (category_id, room_number, description, price, is_available)
        VALUES (?,?,?,?,?)
    ");
    $stmt->execute([$cat, $num, $desc, $price, $avail]);

    header("Location: index.php");
    exit;
}
?>
<?php include '../../../includes/header.php'; ?>

<h2>Add New Room</h2>

<form method="POST">
    <label>Category:</label><br>
    <select name="category_id" required>
        <?php foreach ($categories as $c): ?>
            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Room Number:</label><br>
    <input type="text" name="room_number" required><br><br>

    <label>Description:</label><br>
    <textarea name="description"></textarea><br><br>

    <label>Price:</label><br>
    <input type="number" name="price" step="0.01" required><br><br>

    <label><input type="checkbox" name="is_available" checked> Available</label><br><br>

    <button type="submit">Save Room</button>
</form>

<?php include '../../../includes/footer.php'; ?>
