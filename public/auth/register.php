<?php
require_once __DIR__ . '/../../lib/auth.php';

$error = null;
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    // only traveller via public form
    $result = register_user($name, $email, $password, 'traveller');
    if (!empty($result['error'])) {
        $error = $result['error'];
    } else {
        $success = 'Registration successful. You may login.';
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Register</title></head>
<body>
<h2>Register</h2>
<?php if ($error): ?><p style="color:red"><?=htmlspecialchars($error)?></p><?php endif; ?>
<?php if ($success): ?><p style="color:green"><?=htmlspecialchars($success)?></p><?php endif; ?>

<form method="post" action="">
  <label>Name<br><input name="name" required></label><br><br>
  <label>Email<br><input type="email" name="email" required></label><br><br>
  <label>Password<br><input type="password" name="password" required></label><br><br>
  <button type="submit">Register</button>
</form>
<p><a href="<?=htmlspecialchars(BASE_URL . '/auth/login.php')?>">Login</a></p>
</body>
</html>
