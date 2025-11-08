<?php
session_start();
require_once '../config/db.php';
if (empty($_SESSION['is_admin'])) { header("Location: ../index.php"); exit; }

$totalUsers = $pdo->query("SELECT COUNT(*) FROM app_user")->fetchColumn();
$totalRentals = $pdo->query("SELECT COUNT(*) FROM rental")->fetchColumn();
$totalRevenue = $pdo->query("SELECT COALESCE(SUM(total_cost),0) FROM rental")->fetchColumn();

$topBikes = $pdo->query("SELECT b.name, COUNT(r.bicycle_id) as rented_count 
                         FROM rental r JOIN bicycle b ON r.bicycle_id=b.bicycle_id 
                         GROUP BY b.name ORDER BY rented_count DESC LIMIT 5")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Reports | Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<?php include('navbar.php'); ?>
<div class="container mt-4">
  <h3>Rental Reports</h3>
  <div class="row text-center mb-4">
    <div class="col"><div class="card"><div class="card-body"><h5>Users</h5><h3><?= $totalUsers ?></h3></div></div></div>
    <div class="col"><div class="card"><div class="card-body"><h5>Rentals</h5><h3><?= $totalRentals ?></h3></div></div></div>
    <div class="col"><div class="card"><div class="card-body"><h5>Total Revenue</h5><h3>$<?= $totalRevenue ?></h3></div></div></div>
  </div>

  <h4>Top 5 Most Rented Bicycles</h4>
  <table class="table table-striped">
    <tr><th>Bicycle</th><th>Times Rented</th></tr>
    <?php foreach ($topBikes as $b): ?>
      <tr><td><?= htmlspecialchars($b['name']) ?></td><td><?= $b['rented_count'] ?></td></tr>
    <?php endforeach; ?>
  </table>
</div>
</body>
</html>
