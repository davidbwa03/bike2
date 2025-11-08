<?php
session_start();
require_once '../config/db.php';

// ✅ Fetch only available bicycles
$stmt = $pdo->query("SELECT * FROM bicycle WHERE status = 'available' ORDER BY bicycle_id DESC");
$bicycles = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Available Bicycles | BikeBuddy</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
 <!-- <link rel="stylesheet" href="../assets/css/style.css"> -->
</head>
<body class="bg-light">

<?php include('navbar.php'); ?>

<div class="container mt-4">
  <h3 class="mb-4">🚴 Available Bicycles</h3>

  <?php if (count($bicycles) === 0): ?>
    <div class="alert alert-info">No bicycles available at the moment.</div>
  <?php else: ?>
    <div class="row">
      <?php foreach ($bicycles as $b): ?>
        <div class="col-md-4 mb-4">
          <div class="card shadow-sm h-100">
            <!-- ✅ Show the image correctly -->
            <img src="../<?= htmlspecialchars($b['image_url']) ?>" 
                 class="card-img-top" 
                 alt="Bicycle Image" 
                 style="height: 220px; object-fit: cover;"> 

            <div class="card-body d-flex flex-column">
              <h5><?= htmlspecialchars($b['name']) ?></h5>
              <p><?= htmlspecialchars($b['description']) ?></p>
              <p><strong>$<?= number_format($b['price_per_day'], 2) ?>/day</strong></p>

              <!-- ✅ Link to individual bicycle details -->
              <a href="bicycle_details.php?id=<?= $b['bicycle_id'] ?>" 
                 class="btn btn-primary btn-sm mt-auto">
                View Details
              </a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
