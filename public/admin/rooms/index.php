<?php
require_once '../../../lib/auth.php';
require_login();
require_admin();
require_once '../../../lib/db.php';

$pdo = db_connect();

// Select actual columns from schema
$stmt = $pdo->query("
    SELECT r.id, r.code, r.title, r.price, r.capacity, r.status, c.name AS category_name
    FROM rooms r
    JOIN room_categories c ON r.category_id = c.id
    ORDER BY r.id DESC
");
$rooms = $stmt->fetchAll();
?>

<?php include '../../../includes/header.php'; ?>

<h2>Room List</h2>
<a href="create.php" class="btn btn-primary">+ Add New Room</a>
<br><br>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Category</th>
            <th>Room Code</th>
            <th>Title</th>
            <th>Price</th>
            <th>Capacity</th>
            <th>Available</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($rooms as $r): ?>
        <tr>
            <td><?= $r['id'] ?></td>
            <td><?= htmlspecialchars($r['category_name']) ?></td>
            <td><?= htmlspecialchars($r['code']) ?></td>
            <td><?= htmlspecialchars($r['title']) ?></td>
            <td><?= number_format($r['price'], 2) ?></td>
            <td><?= $r['capacity'] ?></td>
            <td><?= ($r['status'] === 'available') ? 'Yes' : 'No' ?></td>
            <td>
                <a href="edit.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                <a href="images/index.php?room_id=<?= $r['id'] ?>">Images</a>
                <a href="delete.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-danger"
                   onclick="return confirm('Delete this room?');">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include '../../../includes/footer.php'; ?>