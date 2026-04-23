<?php
require '../config/db.php';

$id    = (int) ($_GET['id'] ?? 0);
$start = $_GET['s'] ?? '';
$end   = $_GET['e'] ?? '';

if ($id <= 0 || empty($start) || empty($end)) {
    echo "Please select valid dates";
    exit;
}

/* Fetch vehicle details */
$sql = "SELECT name, price_per_day FROM vehicles WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);

$vehicle = $stmt->fetch();

if (!$vehicle) {
    echo 'Vehicle not found';
    exit;
}

/* Check if vehicle is already booked */
$sql = "SELECT 1 FROM bookings
        WHERE vehicle_id = ?
        AND start_date <= ?
        AND end_date >= ?";

$check = $pdo->prepare($sql);
$check->execute([$id, $end, $start]);

if ($check->rowCount() > 0) {
    echo 'Vehicle not available for selected dates';
    exit;
}

/* Calculate rental cost */
$days  = (strtotime($end) - strtotime($start)) / 86400 + 1;
$total = $days * $vehicle['price_per_day'];

echo "Available! Duration: {$days} day(s) | Total: NPR " . number_format($total, 2);
