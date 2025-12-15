<?php
require_once __DIR__ . '/../../lib/auth.php';
require_once __DIR__ . '/../../lib/db.php';

require_login();
require_role('admin');

$pdo = db_connect();

// Handle verification
if (isset($_POST['payment_id'], $_POST['action'])) {
    $payment_id = (int)$_POST['payment_id'];

    if ($_POST['action'] === 'verify') {
        // Verify payment
        $stmt = $pdo->prepare("
            UPDATE payments
            SET status = 'verified', verified_at = NOW()
            WHERE id = ?
        ");
        $stmt->execute([$payment_id]);

        // Confirm reservation
        $stmt = $pdo->prepare("
            UPDATE reservations
            SET status = 'confirmed', updated_at = NOW()
            WHERE id = (
                SELECT reservation_id FROM payments WHERE id = ?
            )
        ");
        $stmt->execute([$payment_id]);

    } elseif ($_POST['action'] === 'reject') {
        $stmt = $pdo->prepare("
            UPDATE payments
            SET status = 'rejected', verified_at = NOW()
            WHERE id = ?
        ");
        $stmt->execute([$payment_id]);
    }
}

// Fetch payments
$stmt = $pdo->query("
    SELECT p.*, r.reference, r.guest_name
    FROM payments p
    JOIN reservations r ON p.reservation_id = r.id
    ORDER BY p.created_at DESC
");
$payments = $stmt->fetchAll();

include __DIR__ . '/../../includes/header.php';
?>

<div class="container mt-4">
    <h2><i class="fa-solid fa-credit-card me-2"></i>Payment Verification</h2>

    <div class="table-responsive">
        <table class="table table-dark table-striped table-bordered align-middle">
            <thead class="table-secondary">
                <tr>
                    <th>Reference</th>
                    <th>Guest</th>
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
                    <td><?= htmlspecialchars($p['guest_name']) ?></td>
                    <td>$<?= number_format($p['amount'], 2) ?></td>
                    <td><?= htmlspecialchars($p['method']) ?></td>
                    <td>
                        <?php if ($p['proof_file']): ?>
                            <a href="<?= BASE_URL ?>/uploads/payments/<?= htmlspecialchars($p['proof_file']) ?>" target="_blank">View</a>
                        <?php else: ?>
                            <span class="text-muted">None</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($p['status'] === 'pending'): ?>
                            <span class="badge bg-warning">Pending</span>
                        <?php elseif ($p['status'] === 'verified'): ?>
                            <span class="badge bg-success">Verified</span>
                        <?php elseif ($p['status'] === 'rejected'): ?>
                            <span class="badge bg-danger">Rejected</span>
                        <?php endif; ?>
                    </td>
                    <td><?= $p['verified_at'] ?: '-' ?></td>
                    <td>
                        <?php if ($p['status'] === 'pending'): ?>
                            <form method="POST" class="d-inline">
                                <input type="hidden" name="payment_id" value="<?= $p['id'] ?>">
                                <button name="action" value="verify" class="btn btn-sm btn-success">
                                    <i class="fa-solid fa-check me-1"></i> Verify
                                </button>
                                <button name="action" value="reject" class="btn btn-sm btn-danger">
                                    <i class="fa-solid fa-xmark me-1"></i> Reject
                                </button>
                            </form>
                        <?php else: ?>
                            <span class="text-muted">No action</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>