<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['rental_id'])) {
    $rental_id = $_GET['rental_id'];

    $pdo->beginTransaction();
    $rental = $pdo->prepare("SELECT bicycle_id FROM rental WHERE id=:id");
    $rental->execute(['id' => $rental_id]);
    $r = $rental->fetch();

    if ($r) {
        $pdo->prepare("UPDATE rental SET status='completed', return_date=NOW() WHERE id=:id")
            ->execute(['id' => $rental_id]);
        $pdo->prepare("UPDATE bicycle SET status='available' WHERE bicycle_id=:bike_id")
            ->execute(['bike_id' => $r['bicycle_id']]);
    }

    $pdo->commit();
    header("Location: my_rentals.php");
    exit;
}
?>
