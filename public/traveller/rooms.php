<?php
require_once '../../lib/auth.php';
require_login();
require_traveller();
require_once '../../lib/db.php';

$pdo = db_connect();

// fetch categories
$categories = $pdo->query("SELECT * FROM room_categories ORDER BY name ASC")->fetchAll();

// filter logic
$categoryFilter = $_GET['category'] ?? '';

$sql = "
    SELECT r.*, c.name AS category_name
    FROM rooms r
    JOIN room_categories c ON r.category_id = c.id
    WHERE r.status = 'available'
";

$params = [];

if ($categoryFilter) {
    $sql .= " AND r.category_id = ?";
    $params[] = $categoryFilter;
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rooms = $stmt->fetchAll();
?>

<?php include '../../includes/header.php'; ?>

<h2>Available Rooms</h2>

<form method="GET">
    <label>Filter by category:</label>
    <select name="category" onchange="this.form.submit()">
        <option value="">All Categories</option>
        <?php foreach ($categories as $c): ?>
            <option value="<?= $c['id'] ?>" <?= $categoryFilter == $c['id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($c['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>
</form>

<hr>

<?php if (empty($rooms)): ?>
    <p>No rooms available.</p>
<?php endif; ?>

<?php foreach ($rooms as $r): ?>
    <div style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">
        <h3><?= htmlspecialchars($r['code']) ?> (<?= htmlspecialchars($r['category_name']) ?>)</h3>
        <p><?= nl2br(htmlspecialchars($r['title'])) ?></p>
        <strong>Price: $<?= $r['price'] ?></strong><br><br>

        <a href="room.php?id=<?= $r['id'] ?>">View Details</a>
    </div>
<?php endforeach; ?>

<?php include '../../includes/footer.php'; ?>