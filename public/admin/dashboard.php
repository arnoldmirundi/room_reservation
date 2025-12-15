<?php
require_once __DIR__ . '/../../lib/auth.php';
require_login();
require_role('admin');
include_once __DIR__ . '/../../includes/header.php';
?>

<div class="container mt-4">
    <h2 class="mb-3">Admin Dashboard</h2>
    <p class="text-muted">Welcome to the administration panel. Use the options below to manage the system:</p>

    <div class="row">
        <!-- Rooms -->
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <h5 class="card-title">Rooms</h5>
                    <p class="card-text">Manage all rooms in the system.</p>
                    <a href="/room-reservation/public/admin/rooms/index.php" class="btn btn-primary">Go to Rooms</a>
                </div>
            </div>
        </div>

        <!-- Room Categories -->
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <h5 class="card-title">Room Categories</h5>
                    <p class="card-text">Organize rooms by category.</p>
                    <a href="/room-reservation/public/admin/categories/index.php" class="btn btn-primary">Go to Categories</a>
                </div>
            </div>
        </div>

        <!-- Reservations -->
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <h5 class="card-title">Reservations</h5>
                    <p class="card-text">View and manage reservations.</p>
                    <a href="/room-reservation/public/admin/reservations/index.php" class="btn btn-primary">Go to Reservations</a>
                </div>
            </div>
        </div>

        <!-- Payments -->
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <h5 class="card-title">Payments</h5>
                    <p class="card-text">Track and manage payments.</p>
                    <a href="/room-reservation/public/admin/payments/index.php" class="btn btn-primary">Go to Payments</a>
                </div>
            </div>
        </div>

        <!-- Reports -->
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <h5 class="card-title">Reports</h5>
                    <p class="card-text">Generate and view reports.</p>
                    <a href="/room-reservation/public/admin/reports/index.php" class="btn btn-primary">Go to Reports</a>
                </div>
            </div>
        </div>

        <!-- System Users -->
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <h5 class="card-title">System Users</h5>
                    <p class="card-text">Manage admin and traveller accounts.</p>
                    <a href="/room-reservation/public/admin/users/index.php" class="btn btn-primary">Go to Users</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../../includes/footer.php'; ?>