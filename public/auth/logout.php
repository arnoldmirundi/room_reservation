<?php
require_once __DIR__ . '/../../lib/auth.php';
logout_user();
header('Location: ' . BASE_URL . '/auth/login.php');
exit;
