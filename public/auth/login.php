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
<html>
<head><meta charset="utf-8"><title>Login</title></head>
<body>
<h2>Login</h2>
<?php if ($error): ?><p style="color:red"><?=htmlspecialchars($error)?></p><?php endif; ?>
<form method="post">
  <label>Email<br><input name="email" type="email" required></label><br><br>
  <label>Password<br><input name="password" type="password" required></label><br><br>
  <button type="submit">Login</button>
</form>
<p><a href="<?=htmlspecialchars(BASE_URL . '/auth/register.php')?>">Register</a></p>
</body>
</html>
