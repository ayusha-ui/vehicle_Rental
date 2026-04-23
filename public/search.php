<?php
require '../config/db.php';
include '../includes/header.php';
?>

<div class="form-container">
    <h3>Search Vehicles</h3>

    <form method="POST">

        <div class="form-group">
            <label>Vehicle Type</label>
            <select name="type">
                <option value="">All</option>
                <option value="Car">Car</option>
                <option value="Bike">Bike</option>
                <option value="Scooter">Scooter</option>
                <option value="Truck">Truck</option>
            </select>
        </div>

        <div class="form-group">
            <label>Max Price per Day</label>
            <input type="number" name="price">
        </div>

        <div class="form-group">
            <label>Status</label>
            <select name="status">
                <option value="">All</option>
                <option value="available">Available</option>
                <option value="unavailable">Unavailable</option>
            </select>
        </div>

        <button class="btn btn-primary">Search</button>
    </form>
</div>

<?php
/* Run search only after form submit */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $sql = "SELECT * FROM vehicles WHERE 1";
    $params = [];

    if (!empty($_POST['type'])) {
        $sql .= " AND type = ?";
        $params[] = $_POST['type'];
    }

    if (!empty($_POST['price'])) {
        $sql .= " AND price_per_day <= ?";
        $params[] = $_POST['price'];
    }

    if (!empty($_POST['status'])) {
        $sql .= " AND status = ?";
        $params[] = $_POST['status'];
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    if ($stmt->rowCount() > 0) {

        echo "<div class='vehicle-grid'>";

        while ($vehicle = $stmt->fetch()) {
            ?>
            <div class="vehicle-card">
                <h4><?= clean($vehicle['name']) ?></h4>
                <p>Type: <?= clean($vehicle['type']) ?></p>
                <p>Price: NPR<?= number_format($vehicle['price_per_day'], 2) ?>/day</p>
                <p>Status: <?= ucfirst($vehicle['status']) ?></p>

                <?php if (isLoggedIn() && $vehicle['status'] === 'available'): ?>
                    <a href="book_vehicle.php?id=<?= $vehicle['id'] ?>" class="btn">Book Now</a>

                <?php elseif ($vehicle['status'] === 'unavailable'): ?>
                    <span class="btn disabled">Unavailable</span>

                <?php else: ?>
                    <a href="login.php" class="btn">Login to Book</a>
                <?php endif; ?>
            </div>
            <?php
        }

        echo "</div>";

    } else {
        echo "<p>No vehicles found.</p>";
    }
}
?>

<?php include '../includes/footer.php'; ?>
