<?php
require_once __DIR__ . '/../../lib/auth.php';
require_login();
require_role('traveller');

require_once __DIR__ . '/../../lib/db.php';
$pdo = db_connect();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM reservations WHERE id=? AND user_id=?");
$stmt->execute([$id, $_SESSION['user_id']]);
$reservation = $stmt->fetch();

if (!$reservation) {
    die("Reservation not found.");
}

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $checkin = trim($_POST['checkin_date'] ?? "");
    $checkout = trim($_POST['checkout_date'] ?? "");

    if ($checkin === "" || $checkout === "") {
        $error = "Check-in and check-out dates are required.";
    } else {
        $stmt = $pdo->prepare("
            UPDATE reservations 
            SET checkin_date=?, checkout_date=?, updated_at=NOW() 
            WHERE id=? AND user_id=?
        ");
        $stmt->execute([$checkin, $checkout, $id, $_SESSION['user_id']]);
        $success = "Reservation updated successfully.";
        // Refresh reservation data
        $stmt = $pdo->prepare("SELECT * FROM reservations WHERE id=? AND user_id=?");
        $stmt->execute([$id, $_SESSION['user_id']]);
        $reservation = $stmt->fetch();
    }
}

include __DIR__ . '/../../includes/header.php';
?>

<div class="container mt-4">
    <h2><i class="fa-solid fa-pen me-2"></i>Edit Reservation <?= htmlspecialchars($reservation['reference']) ?></h2>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Check-in Date</label>
            <input type="date" name="checkin_date" class="form-control"
                   value="<?= htmlspecialchars($reservation['checkin_date']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Check-out Date</label>
            <input type="date" name="checkout_date" class="form-control"
                   value="<?= htmlspecialchars($reservation['checkout_date']) ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-save me-1"></i> Save Changes
        </button>
        <a href="reservations.php" class="btn btn-secondary">Back</a>
    </form>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>