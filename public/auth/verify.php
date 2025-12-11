<?php
// public/auth/verify.php
require_once __DIR__ . '/../../lib/auth.php';
require_once __DIR__ . '/../../config.php';

$token = $_GET['token'] ?? '';

if (!$token) {
    echo 'Token missing';
    exit;
}

$result = verify_email_by_token($token);

if ($result === true) {
    echo 'Email verified successfully. You may <a href="' . htmlspecialchars(BASE_URL . '/auth/login.php') . '">login now</a>.';
    exit;
}

// error
echo 'Verification failed: ' . htmlspecialchars($result);
