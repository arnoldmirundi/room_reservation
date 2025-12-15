<?php
require_once '../../../lib/auth.php';
require_admin();
require_once '../../../lib/db.php';

$pdo = db_connect();   // <-- initialize PDO here

$id = $_GET['id'] ?? 0;

// fetch category
$stmt = $pdo->prepare("SELECT * FROM room_categories WHERE id = ?");
$stmt->execute([$id]);
$category = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$category) {
    die("Category not found.");
}

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);

    if ($name === "") {
        $error = "Name is required.";
    } else {
        $stmt = $pdo->prepare("UPDATE room_categories SET name=?, description=? WHERE id=?");
        $stmt->execute([$name, $description, $id]);
        $success = "Category updated successfully.";
    }
}

include '../../../includes/header.php';
?>

<div class="container">
    <h2>Edit Category</h2>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label>Category Name</label>
            <input type="text" name="name" class="form-control" 
                   value="<?php echo htmlspecialchars($category['name']); ?>" required>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control"><?php echo htmlspecialchars($category['description']); ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Save Changes</button>
        <a href="index.php" class="btn btn-secondary">Back</a>
    </form>
</div>

<?php include '../../../includes/footer.php'; ?>