<?php
require_once '../../lib/auth.php';
require_once '../../lib/db.php';

require_login();
require_role('admin');

$pdo = db_connect();

// date filters
$from = $_GET['from'] ?? '';
$to   = $_GET['to'] ?? '';

$where = '';
$params = [];

if ($from && $to) {
    $where = "WHERE checkin_date >= ? AND checkout_date <= ?";
    $params = [$from, $to];
}

/* ===============================
   REPORT 1: RESERVATION STATUS
   =============================== */
$stmt = $pdo->prepare("
    SELECT status, COUNT(*) AS total
    FROM reservations
    $where
    GROUP BY status
");
$stmt->execute($params);
$statusReport = $stmt->fetchAll();

/* ===============================
   REPORT 2: TOTAL REVENUE
   =============================== */
$stmt = $pdo->prepare("
    SELECT SUM(total_price) AS revenue
    FROM reservations
    $where AND status = 'approved'
");
$stmt->execute($params);
$revenue = $stmt->fetchColumn() ?? 0;

/* ===============================
   REPORT 3: OCCUPANCY PER ROOM
   =============================== */
$stmt = $pdo->prepare("
    SELECT r.room_number, COUNT(res.id) AS bookings
    FROM rooms r
    LEFT JOIN reservations res ON res.room_id = r.id
    $where
    GROUP BY r.id
");
$stmt->execute($params);
$occupancy = $stmt->fetchAll();
?>

<?php include '../../includes/header.php'; ?>

<h2>System Reports</h2>

<form method="GET">
    <label>From:</label>
    <input type="date" name="from" value="<?= htmlspecialchars($from) ?>">

    <label>To:</label>
    <input type="date" name="to" value="<?= htmlspecialchars($to) ?>">

    <button type="submit">Filter</button>
</form>

<hr>

<h3>Reservation Status Summary</h3>
<table border="1" cellpadding="5">
    <tr>
        <th>Status</th>
        <th>Total</th>
    </tr>
    <?php foreach ($statusReport as $row): ?>
        <tr>
            <td><?= htmlspecialchars($row['status']) ?></td>
            <td><?= $row['total'] ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<hr>

<h3>Total Revenue (Approved Bookings)</h3>
<p><strong>$<?= number_format($revenue, 2) ?></strong></p>

<hr>

<h3>Room Occupancy</h3>
<table border="1" cellpadding="5">
    <tr>
        <th>Room</th>
        <th>Total Bookings</th>
    </tr>
    <?php foreach ($occupancy as $row): ?>
        <tr>
            <td><?= htmlspecialchars($row['room_number']) ?></td>
            <td><?= $row['bookings'] ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<?php include '../../includes/footer.php'; ?>
