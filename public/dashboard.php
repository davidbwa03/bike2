<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Dashboard | BikeBuddy</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="#">BikeBuddy</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a href="bicycles.php" class="nav-link">Browse Bicycles</a></li>
        <li class="nav-item"><a href="my_rentals.php" class="nav-link">My Rentals</a></li>
        <li class="nav-item"><a href="profile.php" class="nav-link">Profile</a></li>
        <li class="nav-item"><a href="logout.php" class="nav-link">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-5">
    <h2>Welcome, <?= htmlspecialchars($username) ?> </h2>
    <p class="text-muted">Here’s your BikeBuddy dashboard.</p>

    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card shadow text-center p-3">
                <h5>Available Bicycles</h5>
                <p><a href="bicycles.php" class="btn btn-outline-primary btn-sm">View</a></p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow text-center p-3">
                <h5>My Rentals</h5>
                <p><a href="my_rentals.php" class="btn btn-outline-success btn-sm">View</a></p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow text-center p-3">
                <h5>Profile</h5>
                <p><a href="profile.php" class="btn btn-outline-secondary btn-sm">Edit</a></p>
            </div>
        </div>
    </div>
</div>

</body>
</html>
