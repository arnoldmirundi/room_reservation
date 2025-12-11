<?php
require_once __DIR__ . '/../lib/db.php';
try {
    $pdo = db_connect();
    $stmt = $pdo->query('SELECT NOW() AS now');
    $row = $stmt->fetch();
    echo 'DB connected. Server time: ' . htmlspecialchars($row['now']);
} catch (Exception $e) {
    echo 'DB error: ' . htmlspecialchars($e->getMessage());
}
