<?php
// lib/auth.php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/../config.php';

function register_user($name, $email, $password, $role = 'traveller') {
    $pdo = db_connect();

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['error' => 'Invalid email'];
    }
    if (strlen($password) < 6) {
        return ['error' => 'Password must be at least 6 characters'];
    }

    // check existing
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    if ($stmt->fetch()) return ['error' => 'Email already registered'];

    $hash = password_hash($password, PASSWORD_BCRYPT);

    $stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash, role, email_verified, created_at) VALUES (?,?,?,?,1,NOW())');
    $stmt->execute([$name, $email, $hash, $role]);

    return ['success' => true];
}

function login_user($email, $password) {
    $pdo = db_connect();
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $u = $stmt->fetch();
    if (!$u) return ['error' => 'Invalid credentials'];

    if (!password_verify($password, $u['password_hash'])) {
        return ['error' => 'Invalid credentials'];
    }

    if (!intval($u['email_verified'])) {
        return ['error' => 'Email not verified'];
    }

    // set session
    session_regenerate_id(true);
    $_SESSION['user_id'] = $u['id'];
    $_SESSION['user_role'] = $u['role'];
    $_SESSION['user_name'] = $u['name'];

    return ['success' => true, 'role' => $u['role']];
}

function logout_user() {
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    session_unset();
    session_destroy();
}

function current_user() {
    if (empty($_SESSION['user_id'])) return null;
    $pdo = db_connect();
    $stmt = $pdo->prepare('SELECT id, name, email, role FROM users WHERE id = ? LIMIT 1');
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}

function require_login() {
    if (empty($_SESSION['user_id'])) {
        header('Location: ' . BASE_URL . '/auth/login.php');
        exit;
    }
}

function require_role($roleName) {
    if (empty($_SESSION['user_role']) || strtolower($_SESSION['user_role']) !== strtolower($roleName)) {
        http_response_code(403);
        echo 'Access denied';
        exit;
    }
}


function require_admin() {
    if (empty($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
        http_response_code(403);
        echo "Access denied";
        exit;
    }
}


function require_traveller() {
    if (empty($_SESSION['user_role']) || $_SESSION['user_role'] !== 'traveller') {
        http_response_code(403);
        echo "Access denied";
        exit;
    }
}
