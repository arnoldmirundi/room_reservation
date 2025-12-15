<?php
require_once '../../lib/auth.php';
require_once '../../lib/db.php';

require_login();
require_role('traveller');

$pdo = db_connect();

// Fetch payments belonging to logged-in traveller
$stmt = $pdo->prepare("
    SELECT p.*, r.reference
    FROM payments p
    JOIN reservations r ON p.reservation_id = r.id
    WHERE r.user_id = ?
    ORDER BY p.created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$payments = $stmt->fetchAll();

include '../../includes/header.php';
?>

<div class="container mt-4">
    <h2>My Payment History</h2>

    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Reservation Ref</th>
                <th>Amount</th>
                <th>Method</th>
                <th>Proof</th>
                <th>Status</th>
                <th>Submitted At</th>
                <th>Verified At</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($payments as $p): ?>
                <tr>
                    <td><?= htmlspecialchars($p['reference']) ?></td>
                    <td>$<?= htmlspecialchars($p['amount']) ?></td>
                    <td><?= htmlspecialchars($p['method']) ?></td>
                    <td>
                        <?php if ($p['proof_file']): ?>
                            <a href="/room-reservation/uploads/payments/<?= htmlspecialchars($p['proof_file']) ?>" target="_blank">View</a>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($p['status']) ?></td>
                    <td><?= htmlspecialchars($p['created_at']) ?></td>
                    <td><?= $p['verified_at'] ?: '-' ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include '../../includes/footer.php'; ?>