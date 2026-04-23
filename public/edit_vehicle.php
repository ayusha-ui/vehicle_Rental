<?php
require '../config/db.php';
include '../includes/header.php';

/* Only admin can edit vehicles */
requireAdmin();

$id = (int) ($_GET['id'] ?? 0);
$error = '';

/* Get vehicle details */
$stmt = $pdo->prepare("SELECT * FROM vehicles WHERE id = ?");
$stmt->execute([$id]);
$vehicle = $stmt->fetch();

if (!$vehicle) {
    $_SESSION['error'] = 'Vehicle not found.';
    header('Location: index.php');
    exit;
}

/* Handle form submission */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name   = trim($_POST['name']);
    $type   = trim($_POST['type']);
    $price  = trim($_POST['price']);
    $status = $_POST['status'];
    
    if (empty($name) || empty($type) || empty($price)) {
        $error = "All fields are required.";
    // Price must be valid
    } elseif (!is_numeric($price) || $price <= 0) {
        $error = 'Price must be a positive number.';
    } else {

        /* Update vehicle */
        $sql = "UPDATE vehicles
                SET name = ?, type = ?, price_per_day = ?, status = ?
                WHERE id = ?";

        $stmt = $pdo->prepare($sql);

        if ($stmt->execute([$name, $type, $price, $status, $id])) {
            $_SESSION['success'] = 'Vehicle updated successfully!';
            header('Location: index.php');
            exit;
        } else {
            $error = 'Failed to update vehicle. Please try again.';
        }
    }
}
?>

<div class="form-container">
    <h3>Edit Vehicle</h3>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= clean($error) ?></div>
    <?php endif; ?>

    <form method="POST">

        <div class="form-group">
            <label>Vehicle Name</label>
            <input type="text" name="name" required
                   value="<?= clean($vehicle['name']) ?>">
        </div>

        <div class="form-group">
            <label>Type</label>
            <select name="type" required>
                <option value="Car"   <?= $vehicle['type'] === 'Car'   ? 'selected' : '' ?>>Car</option>
                <option value="SUV"   <?= $vehicle['type'] === 'SUV'   ? 'selected' : '' ?>>SUV</option>
                <option value="Bike"  <?= $vehicle['type'] === 'Bike'  ? 'selected' : '' ?>>Bike</option>
                <option value="Van"   <?= $vehicle['type'] === 'Van'   ? 'selected' : '' ?>>Van</option>
                <option value="Truck" <?= $vehicle['type'] === 'Truck' ? 'selected' : '' ?>>Truck</option>
            </select>
        </div>

        <div class="form-group">
            <label>Price per Day</label>
            <input type="number" name="price" min="1" step="0.01" required
                   value="<?= $vehicle['price_per_day'] ?>">
        </div>

        <div class="form-group">
            <label>Status</label>
            <select name="status" required>
                <option value="available" <?= $vehicle['status'] === 'available' ? 'selected' : '' ?>>
                    Available
                </option>
                <option value="unavailable" <?= $vehicle['status'] === 'unavailable' ? 'selected' : '' ?>>
                    Unavailable
                </option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Update Vehicle</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php include '../includes/footer.php'; ?>