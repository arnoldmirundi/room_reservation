<?php
require_once '../../../lib/auth.php';
require_admin();
require_once '../../../lib/db.php';

$pdo = db_connect();   // <-- you must add this line to initialize PDO

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);

    if ($name === "") {
        $error = "Name is required.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO room_categories (name, description) VALUES (?, ?)");
        $stmt->execute([$name, $description]);
        $success = "Category created successfully.";
    }
}

include '../../../includes/header.php';
?>

<div class="container">
    <h2>Add Room Category</h2>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label>Category Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control"></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Create</button>
        <a href="index.php" class="btn btn-secondary">Back</a>
    </form>
</div>

<?php include '../../../includes/footer.php'; ?>