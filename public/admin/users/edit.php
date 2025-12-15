<?php
require_once __DIR__ . '/../../../lib/auth.php';
require_login();
require_role('admin');
require_once __DIR__ . '/../../../lib/db.php';

$pdo = db_connect();
$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$id]);
$user = $stmt->fetch();

if (!$user) { die("User not found."); }

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $role  = $_POST['role'];
    $password = $_POST['password'];

    if ($name === "" || $email === "") {
        $error = "Name and email required.";
    } else {
        if ($password !== "") {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET name=?, email=?, role=?, password_hash=? WHERE id=?");
            $stmt->execute([$name, $email, $role, $hash, $id]);
        } else {
            $stmt = $pdo->prepare("UPDATE users SET name=?, email=?, role=? WHERE id=?");
            $stmt->execute([$name, $email, $role, $id]);
        }
        header("Location: index.php");
        exit;
    }
}
include __DIR__ . '/../../../includes/header.php';
?>

<div class="container mt-4">
    <h2>Edit User</h2>
    <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
    <form method="POST">
        <div class="mb-3"><label>Name</label><input type="text" name="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" required></div>
        <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required></div>
        <div class="mb-3">
            <label>Role</label>
            <select name="role" class="form-select">
                <option value="traveller" <?= $user['role']==='traveller'?'selected':'' ?>>Traveller</option>
                <option value="admin" <?= $user['role']==='admin'?'selected':'' ?>>Admin</option>
            </select>
        </div>
        <div class="mb-3"><label>Reset Password (optional)</label><input type="password" name="password" class="form-control"></div>
        <button type="submit" class="btn btn-primary">Save</button>
        <a href="index.php" class="btn btn-secondary">Back</a>
    </form>
</div>

<?php include __DIR__ . '/../../../includes/footer.php'; ?>