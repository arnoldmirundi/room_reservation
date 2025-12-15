<?php
require_once __DIR__ . '/../../../lib/auth.php';
require_login();
require_role('admin');
require_once __DIR__ . '/../../../lib/db.php';

$pdo = db_connect();

// Handle confirm/cancel actions
if (isset($_GET['confirm'])) {
    $stmt = $pdo->prepare("UPDATE reservations SET status='confirmed' WHERE id=?");
    $stmt->execute([$_GET['confirm']]);
}
if (isset($_GET['cancel'])) {
    $stmt = $pdo->prepare("UPDATE reservations SET status='cancelled' WHERE id=?");
    $stmt->execute([$_GET['cancel']]);
}

// Fetch reservations
$stmt = $pdo->query("
    SELECT r.id, r.reference, r.guest_name, r.checkin_date, r.checkout_date, r.status,
           u.name AS user_name, rm.code AS room_code
    FROM reservations r
    JOIN users u ON r.user_id = u.id
    JOIN rooms rm ON r.room_id = rm.id
    ORDER BY r.created_at DESC
");
$reservations = $stmt->fetchAll();

include_once __DIR__ . '/../../../includes/header.php';
?>

<div class="container mt-4">
    <h2>Reservations</h2>
    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Reference</th>
                <th>Room</th>
                <th>Guest</th>
                <th>User</th>
                <th>Check-in</th>
                <th>Check-out</th>
                <th>Status</th>
                <th style="width:150px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($reservations as $res): ?>
                <tr>
                    <td><?= htmlspecialchars($res['reference']) ?></td>
                    <td><?= htmlspecialchars($res['room_code']) ?></td>
                    <td><?= htmlspecialchars($res['guest_name']) ?></td>
                    <td><?= htmlspecialchars($res['user_name']) ?></td>
                    <td><?= htmlspecialchars($res['checkin_date']) ?></td>
                    <td><?= htmlspecialchars($res['checkout_date']) ?></td>
                    <td><?= htmlspecialchars($res['status']) ?></td>
                    <td>
                        <?php if ($res['status'] !== 'confirmed'): ?>
                            <a href="?confirm=<?= $res['id'] ?>" class="btn btn-success btn-sm">Confirm</a>
                        <?php endif; ?>
                        <?php if ($res['status'] !== 'cancelled'): ?>
                            <a href="?cancel=<?= $res['id'] ?>" class="btn btn-danger btn-sm">Cancel</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include_once __DIR__ . '/../../../includes/footer.php'; ?>