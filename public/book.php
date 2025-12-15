<?php
require_once __DIR__ . '/../lib/auth.php';
require_login();
require_role('traveller');

require_once __DIR__ . '/../lib/db.php';
include_once __DIR__ . '/../includes/header.php';

$pdo = db_connect();
$rooms = $pdo->query("
    SELECT r.id, r.code, r.title, r.price, r.capacity, r.status, c.name AS category
    FROM rooms r
    LEFT JOIN room_categories c ON r.category_id = c.id
    ORDER BY r.id DESC
")->fetchAll();
?>

<div class="container mt-4">
    <h2 class="mb-4"><i class="fa-solid fa-bed me-2"></i>Available Rooms</h2>

    <?php if (!$rooms): ?>
        <div class="alert alert-warning">No rooms found.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-dark table-striped table-bordered align-middle">
                <thead class="table-secondary">
                    <tr>
                        <th>Code</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Capacity</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rooms as $r): ?>
                        <tr>
                            <td><?= htmlspecialchars($r['code']) ?></td>
                            <td><?= htmlspecialchars($r['title']) ?></td>
                            <td><?= htmlspecialchars($r['category']) ?></td>
                            <td>$<?= number_format($r['price'], 2) ?></td>
                            <td><?= htmlspecialchars($r['capacity']) ?></td>
                            <td>
                                <?php if ($r['status'] === 'available'): ?>
                                    <span class="badge bg-success">Available</span>
                                <?php elseif ($r['status'] === 'occupied'): ?>
                                    <span class="badge bg-danger">Occupied</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary"><?= htmlspecialchars($r['status']) ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($r['status'] === 'available'): ?>
                                    <a href="book.php?room_id=<?= $r['id'] ?>" class="btn btn-sm btn-primary">
                                        <i class="fa-solid fa-calendar-plus me-1"></i> Book Now
                                    </a>
                                <?php else: ?>
                                    <button class="btn btn-sm btn-secondary" disabled>Not Available</button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php include_once __DIR__ . '/../includes/footer.php'; ?>