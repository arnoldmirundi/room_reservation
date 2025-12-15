<?php
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'room_reservation_db');
define('DB_USER', 'root');
define('DB_PASS', '');

define('BASE_URL', 'http://localhost:800/room-reservation/public');

define('PROJECT_ROOT', __DIR__);
define('UPLOAD_DIR', PROJECT_ROOT . '/uploads');
define('TMP_DIR', PROJECT_ROOT . '/tmp');

if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
if (!is_dir(TMP_DIR)) mkdir(TMP_DIR, 0755, true);

define('EMAIL_FROM', 'noreply@example.com');
define('EMAIL_NAME', 'Room Reservation System');

/**
 * Session configuration must be set BEFORE session_start()
 */
ini_set('session.cookie_httponly', 1);
ini_set('session.use_strict_mode', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('Europe/Berlin');