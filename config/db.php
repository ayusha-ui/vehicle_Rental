<<?php  
$host = 'localhost';
$db = 'vehicle_rental';
$username = 'root';
$password = '';

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_EMULATE_PREPARES => true,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
];

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db",
        $username,
        $password,
        $options
    );
} catch (PDOException $e) {
    die('Database connection failed.');
}
?>