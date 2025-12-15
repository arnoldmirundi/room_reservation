<?php
require_once __DIR__ . '/../../lib/auth.php';
require_login();
require_role('traveller');

require_once __DIR__ . '/../../lib/db.php';
$pdo = db_connect();

$reservation_id = (int)($_GET['reservation_id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM reservations WHERE id=? AND user_id=?");
$stmt->execute([$reservation_id, $_SESSION['user_id']]);
$reservation = $stmt->fetch();

if (!$reservation) { die("Reservation not found."); }

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $method = $_POST['method'];
    $proof = $_FILES['proof_file']['name'] ?? null;

    if (!$method) {
        $error = "Payment method required.";
    } else {
        $stmt = $pdo->prepare("
            INSERT INTO payments (reservation_id, amount, method, status, proof_file, created_at)
            VALUES (?, ?, ?, 'pending', ?, NOW())
        ");
        $stmt->execute([$reservation_id, $reservation['total_price'], $method, $proof]);
        $success = "Payment submitted. Awaiting confirmation.";
    }
}

include __DIR__ . '/../../includes/header.php'; 
?>

<div class="container mt-4">
    <h2>Pay for Reservation <?= htmlspecialchars($reservation['reference']) ?></h2>

    <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Payment Method</label>
            <select name="method" class="form-select" required>
                <option value="Card">Card</option>
                <option value="Bank Transfer">Bank Transfer</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Upload Proof (optional)</label>
            <input type="file" name="proof_file" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">
            <i class="fa-solid fa-credit-card me-1"></i> Submit Payment
        </button>
        <a href="reservations.php" class="btn btn-secondary">Back</a>
    </form>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>