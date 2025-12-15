<?php
require_once __DIR__ . '/../../../lib/auth.php';
require_login();
require_role('admin');
require_once __DIR__ . '/../../../lib/db.php';

$pdo = db_connect();

// Handle verification
if (isset($_POST['payment_id'], $_POST['action'])) {
    if ($_POST['action'] === 'verify') {
        $stmt = $pdo->prepare("
            UPDATE payments
            SET status = 'verified', verified_at = NOW()
            WHERE id = ?
        ");
        $stmt->execute([$_POST['payment_id']]);

        $stmt = $pdo->prepare("
            UPDATE reservations
            SET status = 'approved'
            WHERE id = (SELECT reservation_id FROM payments WHERE id = ?)
        ");
        $stmt->execute([$_POST['payment_id']]);
    } elseif ($_POST['action'] === 'reject') {
        $stmt = $pdo->prepare("
            UPDATE payments
            SET status = 'rejected'
            WHERE id = ?
        ");
        $stmt->execute([$_POST['payment_id']]);
    }
}

// Fetch payments
$stmt = $pdo->query("
    SELECT p.*, r.reference
    FROM payments p
    JOIN reservations r ON p.reservation_id = r.id
    ORDER BY p.created_at DESC
");
$payments = $stmt->fetchAll();

include __DIR__ . '/../../../includes/header.php';
?>

<div class="container mt-4">
    <h2>Payment Verification</h2>

    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Reference</th>
                <th>Amount</th>
                <th>Method</th>
                <th>Proof</th>
                <th>Status</th>
                <th>Verified At</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($payments as $p): ?>
                <tr>
                    <td><?= htmlspecialchars($p['reference']) ?></td>
                    <td>$<?= $p['amount'] ?></td>
                    <td><?= htmlspecialchars($p['method']) ?></td>
                    <td>
                        <a href="/room-reservation/uploads/payments/<?= htmlspecialchars($p['proof_file']) ?>" target="_blank">View</a>
                    </td>
                    <td><?= $p['status'] ?></td>
                    <td><?= $p['verified_at'] ?: '-' ?></td>
                    <td>
                        <?php if ($p['status'] === 'pending'): ?>
                            <form method="POST" class="d-inline">
                                <input type="hidden" name="payment_id" value="<?= $p['id'] ?>">
                                <button name="action" value="verify" class="btn btn-success btn-sm">Verify</button>
                                <button name="action" value="reject" class="btn btn-danger btn-sm">Reject</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../../../includes/footer.php'; ?>