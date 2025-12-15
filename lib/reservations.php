<?php
require_once __DIR__ . '/db.php';

function generate_reference() {
    return strtoupper(bin2hex(random_bytes(4)));
}

function room_is_available($roomId, $checkIn, $checkOut) {
    $pdo = db_connect();

    $sql = "
        SELECT COUNT(*) FROM reservations
        WHERE room_id = ?
          AND status IN ('hold','pending','confirmed')
          AND NOT (
              checkout_date <= ? OR checkin_date >= ?
          )
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$roomId, $checkIn, $checkOut]);

    return $stmt->fetchColumn() == 0;
}
