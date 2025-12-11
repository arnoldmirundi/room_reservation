<?php
require_once __DIR__ . '/../lib/db.php';
include_once __DIR__ . '/../includes/header.php';

$pdo = db_connect();
$rooms = $pdo->query("
    SELECT r.id, r.code, r.title, r.price, r.capacity, r.status, c.name AS category
    FROM rooms r
    LEFT JOIN room_categories c ON r.category_id = c.id
    ORDER BY r.id DESC
")->fetchAll();
?>

<h2>Available Rooms</h2>

<?php if (!$rooms): ?>
    <p>No rooms found.</p>
<?php else: ?>
    <table border="1" cellpadding="8">
        <tr>
            <th>Code</th>
            <th>Title</th>
            <th>Category</th>
            <th>Price</th>
            <th>Capacity</th>
            <th>Status</th>
        </tr>

        <?php foreach ($rooms as $r): ?>
            <tr>
                <td><?= htmlspecialchars($r['code']) ?></td>
                <td><?= htmlspecialchars($r['title']) ?></td>
                <td><?= htmlspecialchars($r['category']) ?></td>
                <td><?= htmlspecialchars($r['price']) ?></td>
                <td><?= htmlspecialchars($r['capacity']) ?></td>
                <td><?= htmlspecialchars($r['status']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>
