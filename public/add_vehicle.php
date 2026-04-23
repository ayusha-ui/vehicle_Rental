<?php
require '../config/db.php';
include '../includes/header.php';

/* Only admin can access this page */
requireAdmin();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    /* CSRF protection */
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        die('Invalid CSRF token');
    }

    // Get and clean form values
    $name         = trim($_POST['name']);
    $type         = trim($_POST['type']);
    $color        = trim($_POST['color']);
    $number_plate = trim($_POST['number_plate']);
    $price        = trim($_POST['price']);

    // Basic empty field check
    if (empty($name) || empty($type) || empty($price) || empty($number_plate)) {
        $error = "All fields are required.";
    // Price must be a valid positive number
    } elseif (!is_numeric($price) || $price <= 0) {
        $error = "Price must be a positive number.";

    } else {

        /* Insert vehicle into database */
        $sql = "INSERT INTO vehicles 
                (name, type, color, price_per_day, status, number_plate)
                VALUES (?, ?, ?, ?, 'available', ?)";

        $stmt = $pdo->prepare($sql);

        if ($stmt->execute([$name, $type, $color, $price, $number_plate])) {
            $_SESSION['success'] = 'Vehicle added successfully!';
            header('Location: index.php');
            exit;
        } else {
            $error = 'Failed to add vehicle.';
        }
    }
}
?>

<div class="form-container">
    <h3>Add New Vehicle</h3>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= clean($error) ?></div>
    <?php endif; ?>

    <form method="POST">

        <input type="hidden" name="csrf_token" value="<?= generateCSRFToken(); ?>">

        <div class="form-group">
            <label>Vehicle Name</label>
            <input type="text" name="name" required
                   value="<?= clean($_POST['name'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Vehicle Type</label>
            <select name="type" required>
                <option value="">Select</option>
                <option value="Car">Car</option>
                <option value="Bike">Bike</option>
                <option value="Scooter">Scooter</option>
                <option value="Truck">Truck</option>
            </select>
        </div>

        <div class="form-group">
            <label>Color</label>
            <input type="text" name="color"
                   value="<?= clean($_POST['color'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Number Plate</label>
            <input type="text" name="number_plate" required
                   value="<?= clean($_POST['number_plate'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Price per Day (NRP)</label>
            <input type="number" name="price" min="1" required
                   value="<?= clean($_POST['price'] ?? '') ?>">
        </div>

        <button type="submit" class="btn btn-primary">Add Vehicle</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php include '../includes/footer.php'; ?>