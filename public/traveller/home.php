<?php
require_once '../../lib/auth.php';
require_login();
require_role('traveller');
?>

<?php include '../../includes/header.php'; ?>

<div class="container mt-4">
    <div class="card shadow-lg bg-dark text-light">
        <div class="card-body">
            <h2 class="card-title">
                <i class="fa-solid fa-user me-2"></i>
                Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?>
            </h2>
            <p class="card-text">Choose an option below to continue:</p>

            <div class="list-group list-group-flush">
                <a href="<?= BASE_URL ?>/rooms.php" class="list-group-item list-group-item-action bg-dark text-light">
                    <i class="fa-solid fa-bed me-2"></i> Browse Rooms
                </a>
                <a href="<?= BASE_URL ?>/traveller/reservations.php" class="list-group-item list-group-item-action bg-dark text-light">
                    <i class="fa-solid fa-calendar-check me-2"></i> My Reservations
                </a>
                <a href="<?= BASE_URL ?>/auth/logout.php" class="list-group-item list-group-item-action bg-dark text-light">
                    <i class="fa-solid fa-right-from-bracket me-2"></i> Logout
                </a>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>