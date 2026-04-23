<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require '../config/db.php';
require '../includes/functions.php';

requireLogin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$error = '';

// Fetch vehicle
$stmt = $pdo->prepare("SELECT * FROM vehicles WHERE id = ?");
$stmt->execute([$id]);
$vehicle = $stmt->fetch();

if (!$vehicle) {
    $_SESSION['error'] = "Vehicle not found.";
    header("Location: index.php");
    exit;
}

if ($vehicle['status'] === 'unavailable') {
    $_SESSION['error'] = "This vehicle is already booked.";
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_name = trim($_POST['name']);
    $start_date = $_POST['start'];
    $end_date   = $_POST['end'];

    if (empty($customer_name) || empty($start_date) || empty($end_date)) {
        $error = "All fields are required.";
    } elseif ($start_date < date('Y-m-d')) {
        $error = "Start date cannot be in the past.";
    } elseif ($end_date < $start_date) {
        $error = "End date must be after start date.";
    } else {
        $stmt = $pdo->prepare(
            "SELECT 1 FROM bookings 
             WHERE vehicle_id = ? 
             AND NOT (end_date < ? OR start_date > ?)"
        );
        $stmt->execute([$id, $start_date, $end_date]);

        if ($stmt->rowCount() > 0) {
            $error = "Vehicle is not available for selected dates.";
        } else {
            $days = (strtotime($end_date) - strtotime($start_date)) / 86400 + 1;
            $total_price = $days * $vehicle['price_per_day'];

            $stmt = $pdo->prepare(
                "INSERT INTO bookings 
                 (vehicle_id, user_id, customer_name, start_date, end_date, total_price)
                 VALUES (?, ?, ?, ?, ?, ?)"
            );

            if ($stmt->execute([
                $id,
                $_SESSION['user_id'],
                $customer_name,
                $start_date,
                $end_date,
                $total_price
            ])) {
                $pdo->prepare(
                    "UPDATE vehicles SET status = 'unavailable' WHERE id = ?"
                )->execute([$id]);

                $_SESSION['success'] =
                    "Booking successful! Total: $" .
                    number_format($total_price, 2) .
                    " for $days day(s)";

                header("Location: index.php");
                exit;
            } else {
                $error = "Booking failed. Please try again.";
            }
        }
    }
}
include '../includes/header.php';

?>

<div class="form-container">
    <h3>Book Vehicle: <?= clean($vehicle['name']) ?></h3>

    <div class="alert alert-info">
        <strong>Vehicle Details:</strong><br>
        <strong>Type:</strong> <?= clean($vehicle['type']) ?><br>
        <strong>Price:</strong> $<?= number_format($vehicle['price_per_day'], 2) ?>/day
    </div>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= clean($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Your Name:</label>
            <input type="text" name="name" required
                   value="<?= isset($_POST['name']) ? clean($_POST['name']) : clean($_SESSION['username']) ?>">
        </div>

        <div class="form-group">
            <label>Start Date:</label>
            <input type="date" id="start" name="start" required
                   min="<?= date('Y-m-d') ?>"
                   value="<?= $_POST['start'] ?? date('Y-m-d') ?>">
        </div>

        <div class="form-group">
            <label>End Date:</label>
            <input type="date" id="end" name="end" required
                   min="<?= date('Y-m-d') ?>"
                   value="<?= $_POST['end'] ?? '' ?>">
        </div>

        <div id="availability-status" class="alert" style="display:none;"></div>

        <button class="btn btn-primary">Confirm Booking</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>


<script>
// Enhanced Ajax availability check
document.addEventListener('DOMContentLoaded', function() {
    const startInput = document.getElementById('start');
    const endInput = document.getElementById('end');
    const statusDiv = document.getElementById('availability-status');
    const vehicleId = <?= $id ?>;
    
    function checkAvailability() {
        const startDate = startInput.value;
        const endDate = endInput.value;
        
        if (startDate && endDate && endDate >= startDate) {
            statusDiv.style.display = 'block';
            statusDiv.innerHTML = 'Checking availability...';
            statusDiv.className = 'alert alert-info';
            
            fetch(`ajax_check.php?id=${vehicleId}&s=${startDate}&e=${endDate}`)
                .then(res => res.text())
                .then(data => {
                    if (data.includes('Available')) {
                        statusDiv.innerHTML = data;
                        statusDiv.className = 'alert alert-success';
                    } else {
                        statusDiv.innerHTML = data;
                        statusDiv.className = 'alert alert-error';
                    }
                })
                .catch(err => {
                    statusDiv.innerHTML = 'Error checking availability';
                    statusDiv.className = 'alert alert-error';
                    console.error('Error:', err);
                });
        } else {
            statusDiv.style.display = 'none';
        }
    }
    
    startInput.addEventListener('change', checkAvailability);
    endInput.addEventListener('change', checkAvailability);
});
</script>

<?php include '../includes/footer.php'; ?>
