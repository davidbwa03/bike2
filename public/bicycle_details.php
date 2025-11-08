<?php
session_start();
require_once '../config/db.php';

// ✅ Redirect if no bicycle ID is provided
if (!isset($_GET['id'])) {
    header("Location: bicycles.php");
    exit;
}

// ✅ Fetch bicycle details
$stmt = $pdo->prepare("SELECT * FROM bicycle WHERE bicycle_id = :id");
$stmt->execute(['id' => $_GET['id']]);
$bicycle = $stmt->fetch();

if (!$bicycle) {
    echo "Bicycle not found!";
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($bicycle['name']) ?> | BikeBuddy</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <style>
    body { background-color: #f8f9fa; }
    .bike-image {
      width: 100%;
      max-height: 400px;
      object-fit: cover;
      border-radius: 10px;
    }
  </style>
</head>
<body>
<?php include('navbar.php'); ?>

<div class="container mt-5">
  <div class="row">
    <div class="col-md-6">
      <!-- ✅ FIXED IMAGE PATH -->
      <img src="<?= htmlspecialchars('../' . $bicycle['image_url']) ?>" class="img-fluid bike-image shadow">

    </div>

    <div class="col-md-6">
      <h2><?= htmlspecialchars($bicycle['name']) ?></h2>
      <p><?= htmlspecialchars($bicycle['description']) ?></p>
      <h5 class="text-success fw-bold">$<?= htmlspecialchars($bicycle['price_per_day']) ?>/day</h5>

      <?php if ($bicycle['status'] === 'available'): ?>
        <a href="rent.php?bike_id=<?= $bicycle['bicycle_id'] ?>" class="btn btn-success mt-3">Rent this Bike</a>
      <?php else: ?>
        <button class="btn btn-secondary mt-3" disabled>Currently Unavailable</button>
      <?php endif; ?>

      <br><br>
      <a href="bicycles.php" class="btn btn-outline-primary">← Back to Bicycles</a>
    </div>
  </div>
</div>

</body>
</html>
