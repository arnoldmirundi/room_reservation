<?php
require_once __DIR__ . '/../../lib/auth.php';
require_login();
require_role('admin');
include_once __DIR__ . '/../../includes/header.php';
?>

<h2>Admin Dashboard</h2>

<p>Welcome to the administration panel. From here you can manage:</p>

<ul>
    <li>Rooms</li>
    <li>Room Categories</li>
    <li>Reservations</li>
    <li>Payments</li>
    <li>Reports</li>
    <li>System Users</li>
</ul>

<?php include_once __DIR__ . '/../../includes/footer.php'; ?>
