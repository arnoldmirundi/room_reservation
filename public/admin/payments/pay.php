<?php
require_once '../../lib/auth.php';
require_once '../../lib/db.php';

require_login();
require_role('traveller');

$pdo = db_connect();

$reservation_id = $_GET['reservation'] ?? 0;

// Fetch reservation belonging to logged-in traveller
$stmt = $pdo->prepare("
    SELECT * FROM reservations
    WHERE id = ? AND user_id = ?
");
$stmt->execute([$reservation_id, $_SESSION['user_id']]);
$reservation = $stmt->fetch();

if (!$reservation) {
    echo "Invalid reservation.";
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!isset($_FILES['proof']) || $_FILES['proof']['error'] !== 0) {
        $message = "Payment proof is required.";
    } else {

        $filename = time() . '_' . basename($_FILES['proof']['name']);
        $target = '../../uploads/payments/' . $filename;

        move_uploaded_file($_FILES['proof']['tmp_name'], $target);

        $stmt = $pdo->prepare("
            INSERT INTO payments
            (reservation_id, amount, method, status, proof_file, transaction_id, created_at)
            VALUES (?, ?, ?, 'pending', ?, NULL, NOW())
        ");

        $stmt->execute([
            $reservation_id,
            $reservation['total_price'],
            $_POST['method'],
            $filename
        ]);

        $message = "Payment submitted successfully. Await admin verification.";
    }
}
?>

<?php include '../../includes/header.php'; ?>

<h2>Make Payment</h2>

<p><strong>Reservation Reference:</strong> <?= htmlspecialchars($reservation['reference']) ?></p>
<p><strong>Total Amount:</strong> $<?= $reservation['total_price'] ?></p>

<?php if ($message): ?>
    <p><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">
    <label>Payment Method</label><br>
    <select name="method" required>
        <option value="Bank Transfer">Bank Transfer</option>
        <option value="Card">Card</option>
        <option value="Cash">Cash</option>
    </select><br><br>

    <label>Upload Payment Proof</label><br>
    <input type="file" name="proof" required><br><br>

    <button type="submit">Submit Payment</button>
</form>

<?php include '../../includes/footer.php'; ?>
