<?php
require_once __DIR__ . '/../../lib/auth.php';
require_login();
require_role('traveller');
include_once __DIR__ . '/../../includes/header.php';
?>

<h2>Traveller Home</h2>
<p>This is your personal area. From here you can:</p>
<ul>
    <li>View available rooms</li>
    <li>Make a reservation</li>
    <li>View your bookings</li>
</ul>

<?php include_once __DIR__ . '/../../includes/footer.php'; ?>
