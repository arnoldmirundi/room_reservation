<?php
require_once __DIR__ . '/../../lib/auth.php';
require_login();
require_role('traveller');

require_once __DIR__ . '/../../lib/db.php';
$pdo = db_connect();

// Fetch reservations for the logged-in traveller
$stmt = $pdo->prepare("
    SELECT r.id, r.reference, r.checkin_date, r.checkout_date, r.status, r.total_price,
           rm.title AS room_title, rm.code AS room_code
    FROM reservations r
    LEFT JOIN rooms rm ON r.room_id = rm.id
    WHERE r.user_id = ?
    ORDER BY r.created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$reservations = $stmt->fetchAll();

 include __DIR__ . '/../../includes/header.php'; 

?>

<div class="container mt-4">
    <h2><i class="fa-solid fa-calendar-check me-2"></i>My Reservations</h2>

    <?php if (!$reservations): ?>
        <div class="alert alert-info">You have no reservations yet.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-dark table-striped table-bordered align-middle">
                <thead class="table-secondary">
                    <tr>
                        <th>Reference</th>
                        <th>Room</th>
                        <th>Check-in</th>
                        <th>Check-out</th>
                        <th>Status</th>
                        <th>Total Price</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reservations as $res): ?>
                        <tr>
                            <td><?= htmlspecialchars($res['reference']) ?></td>
                            <td><?= htmlspecialchars($res['room_title']) ?> (<?= htmlspecialchars($res['room_code']) ?>)</td>
                            <td><?= htmlspecialchars($res['checkin_date']) ?></td>
                            <td><?= htmlspecialchars($res['checkout_date']) ?></td>
                            <td>
                                <?php if ($res['status'] === 'pending'): ?>
                                    <span class="badge bg-warning">Pending</span>
                                <?php elseif ($res['status'] === 'confirmed'): ?>
                                    <span class="badge bg-success">Confirmed</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary"><?= htmlspecialchars($res['status']) ?></span>
                                <?php endif; ?>
                            </td>
                            <td>$<?= number_format($res['total_price'], 2) ?></td>
                            <td>
                                <a href="edit_reservation.php?id=<?= $res['id'] ?>" class="btn btn-sm btn-info">
                                    <i class="fa-solid fa-pen me-1"></i> Edit
                                </a>
                                <a href="pay.php?reservation_id=<?= $res['id'] ?>" class="btn btn-sm btn-success">
                                    <i class="fa-solid fa-credit-card me-1"></i> Pay
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>