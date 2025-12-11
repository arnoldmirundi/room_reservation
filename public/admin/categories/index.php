<?php
require_once '../../../lib/auth.php';
require_admin();
require_once '../../../lib/db.php';

$pdo = db_connect();
$stmt = $pdo->query("SELECT * FROM room_categories ORDER BY id DESC");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

include '../../../includes/header.php';
?>

<div class="container">
    <h2>Room Categories</h2>
    <a href="create.php" class="btn btn-primary">Add New Category</a>
    <br><br>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($categories as $cat): ?>
                <tr>
                    <td><?php echo $cat['id']; ?></td>
                    <td><?php echo htmlspecialchars($cat['name']); ?></td>
                    <td><?php echo nl2br(htmlspecialchars($cat['description'])); ?></td>
                    <td>
                        <a href="edit.php?id=<?php echo $cat['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="delete.php?id=<?php echo $cat['id']; ?>" class="btn btn-sm btn-danger" 
                           onclick="return confirm('Delete this category?');">
                           Delete
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include '../../../includes/footer.php'; ?>
