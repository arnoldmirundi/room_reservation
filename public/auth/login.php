<?php
require_once __DIR__ . '/../../lib/auth.php';

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $res = login_user($email, $password);
    if (!empty($res['error'])) {
        $error = $res['error'];
    } else {
        // redirect by role
        if (!empty($res['role']) && $res['role'] === 'admin') {
            header('Location: ' . BASE_URL . '/admin/dashboard.php');
            exit;
        } else {
            header('Location: ' . BASE_URL . '/traveller/home.php');
            exit;
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Login - Room Reservation System</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Dark Theme -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/dark-theme.css">
</head>
<body class="bg-dark text-light d-flex align-items-center justify-content-center vh-100">

<div class="card shadow-lg p-4" style="max-width: 400px; width: 100%;">
    <h2 class="text-center mb-4"><i class="fa-solid fa-right-to-bracket me-2"></i>Login</h2>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input name="email" type="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input name="password" type="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">
            <i class="fa-solid fa-sign-in-alt me-2"></i>Login
        </button>
    </form>

    <p class="mt-3 text-center">
        Don’t have an account? 
        <a href="<?= htmlspecialchars(BASE_URL . '/auth/register.php') ?>" class="text-info">Register</a>
    </p>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>