<?php
require '../config/db.php';
include '../includes/header.php';
?>

<h3>Available Vehicles</h3>

<?php if (isAdmin()): ?>
    <div class="alert alert-info">
        <strong>Admin Mode:</strong> You can manage all vehicles from this dashboard.
    </div>
<?php endif; ?>

<div class="vehicle-grid">
    <?php
    $stmt = $pdo->query("SELECT * FROM vehicles ORDER BY id DESC");
    while ($vehicle = $stmt->fetch()):
    ?>
        <div class="vehicle-card">

            <h4><?= clean($vehicle['name']) ?></h4>
            <div class="type"><?= clean($vehicle['type']) ?></div>
            <div class="color">Color: <?= clean($vehicle['color']) ?></div>
            <div class="number-plate">Plate: <?= clean($vehicle['number_plate']) ?></div>
            <div class="price">
                NPR<?= number_format($vehicle['price_per_day'], 2) ?>/day
            </div>

            <div class="status-badge status-<?= $vehicle['status'] ?>">
                <?= ucfirst($vehicle['status']) ?>
            </div>

            <div class="card-actions">

                <?php if (isAdmin()): ?>
                    <a href="edit_vehicle.php?id=<?= $vehicle['id'] ?>"
                       class="btn btn-small btn-edit">Edit</a>

                    <a href="delete_vehicle.php?id=<?= $vehicle['id'] ?>"
                       class="btn btn-small btn-delete"
                       onclick="return confirm('Are you sure you want to delete this vehicle?')">
                        Delete
                    </a>
                <?php endif; ?>

                <?php if (isLoggedIn() && $vehicle['status'] === 'available'): ?>
                    <a href="book_vehicle.php?id=<?= $vehicle['id'] ?>"
                       class="btn btn-small btn-book">
                        Book Now
                    </a>

                <?php elseif ($vehicle['status'] === 'unavailable'): ?>
                    <span class="btn btn-small"
                          style="background:#666;color:#fff;cursor:not-allowed;">
                        Unavailable
                    </span>

                <?php elseif (!isLoggedIn()): ?>
                    <a href="login.php" class="btn btn-small btn-outline">
                        Login to Book
                    </a>
                <?php endif; ?>

            </div>
        </div>
    <?php endwhile; ?>
</div>

<?php if ($stmt->rowCount() === 0): ?>
    <div class="no-data">
        <p>No vehicles available at the moment.</p>

        <?php if (isAdmin()): ?>
            <p>
                <a href="add_vehicle.php" class="btn btn-primary">
                    Add First Vehicle
                </a>
            </p>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
