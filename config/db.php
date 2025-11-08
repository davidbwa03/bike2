<?php
$host = 'localhost';
$port = '3306'; // default MySQL port used by HeidiSQL
$dbname = 'bikebuddy';
$username = 'root';
$password = '12345';

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";
    $pdo = new PDO($dsn, $username, $password, $options);
    //echo "Connected successfully to MySQL database!";
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
