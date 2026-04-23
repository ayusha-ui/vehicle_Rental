<?php
require '../config/db.php';

/* Only admin can delete vehicles */
// requireAdmin();

$id = (int) ($_GET['id'] ?? 0);

if ($id <= 0) {
    $_SESSION['error'] = 'Invalid vehicle ID.';
    header('Location: index.php');
    exit;
}

/* Get vehicle name */
$stmt = $pdo->prepare("SELECT name FROM vehicles WHERE id = ?");
$stmt->execute([$id]);
$vehicle = $stmt->fetch();

if (!$vehicle) {
    $_SESSION['error'] = 'Vehicle not found.';
    header('Location: index.php');
    exit;
}

/* Check if vehicle has bookings */
$stmt = $pdo->prepare(
    "SELECT COUNT(*) FROM bookings WHERE vehicle_id = ?"
);
$stmt->execute([$id]);
$bookingCount = $stmt->fetchColumn();

if ($bookingCount > 0) {
    $_SESSION['error'] =
        "Cannot delete vehicle '{$vehicle['name']}' - it has existing bookings.";
    header('Location: index.php');
    exit;
}

/* Delete vehicle */
$stmt = $pdo->prepare("DELETE FROM vehicles WHERE id = ?");

if ($stmt->execute([$id])) {
    $_SESSION['success'] =
        "Vehicle '{$vehicle['name']}' deleted successfully!";
} else {
    $_SESSION['error'] = 'Failed to delete vehicle. Please try again.';
}

header('Location: index.php');
exit;
