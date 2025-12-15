<?php
require_once '../../lib/auth.php';
require_once '../../lib/reservations.php';
require_login();
require_role('traveller');

$pdo = db_connect();
$message = '';

$roomId = (int)$_GET['room'];

$stmt = $pdo->prepare("SELECT * FROM rooms WHERE id = ?");
$stmt->execute([$roomId]);
$room = $stmt->fetch();

if (!$room) {
    die('Room not found');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $checkin = $_POST['checkin'];
    $checkout = $_POST['checkout'];

    if ($checkin >= $checkout) {
        $message = 'Invalid date range';
    } elseif (!room_is_available($roomId, $checkin, $checkout)) {
        $message = 'Room not available';
    } else {
        $days = (strtotime($checkout) - strtotime($checkin)) / 86400;
        $total = $days * $room['price_per_night'];

        $stmt = $pdo->prepare("
            INSERT INTO reservations
            (reference, user_id, room_id, guest_name, guest_email, guest_phone,
             status, checkin_date, checkout_date, total_price, hold_expires_at)
            VALUES (?,?,?,?,?,?,?,?,?,?, DATE_ADD(NOW(), INTERVAL 15 MINUTE))
        ");

        $stmt->execute([
            generate_reference(),
            $_SESSION['user_id'],
            $roomId,
            $_POST['guest_name'],
            $_POST['guest_email'],
            $_POST['guest_phone'],
            'pending',
            $checkin,
            $checkout,
            $total
        ]);

        $message = 'Reservation created';
    }
}
