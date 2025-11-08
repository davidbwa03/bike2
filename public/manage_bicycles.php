<?php
session_start();
require_once '../config/db.php';

// ==============================
// ✅ DELETE BICYCLE
// ==============================
if (isset($_GET['delete'])) {
    $bicycle_id = intval($_GET['delete']);

    // ✅ Fetch the bicycle image path first (so we can delete it from /assets/images)
    $stmt = $pdo->prepare("SELECT image_url FROM bicycle WHERE bicycle_id = ?");
    $stmt->execute([$bicycle_id]);
    $bike = $stmt->fetch();

    if ($bike) {
        $imagePath = '../' . $bike['image_url']; // relative to this admin file
        if (file_exists($imagePath)) {
            unlink($imagePath); // delete the image file
        }

        // ✅ Delete record from database
        $deleteStmt = $pdo->prepare("DELETE FROM bicycle WHERE bicycle_id = ?");
        $deleteStmt->execute([$bicycle_id]);

        // ✅ Redirect back to avoid resubmission
        header("Location: manage_bicycles.php");
        exit;
    }
}

// ==============================
// ✅ ADD NEW BICYCLE
// ==============================
if (isset($_POST['add_bicycle'])) {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = $_POST['price_per_day'];
    $status = 'available';

    // ✅ Handle image upload
    $targetDir = "../assets/images/";
    $fileName = basename($_FILES["image"]["name"]);
    $targetFilePath = $targetDir . $fileName;

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath)) {
        $imagePath = "assets/images/" . $fileName; // relative path for display (used in both user/admin)

        $stmt = $pdo->prepare("INSERT INTO bicycle (name, description, price_per_day, status, image_url) 
                               VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $description, $price, $status, $imagePath]);
    } else {
        echo "<div class='alert alert-danger'>❌ Error uploading image.</div>";
    }
}

// ==============================
// ✅ FETCH ALL BICYCLES
// ==============================
$stmt = $pdo->query("SELECT * FROM bicycle ORDER BY bicycle_id DESC");
$bicycles = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Bicycles - BikeBuddy Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include('navbar.php'); ?>

<div class="container mt-5">
  <h2 class="mb-4">Manage Bicycles</h2>

  <!-- ✅ Add Bicycle Form -->
  <form method="POST" enctype="multipart/form-data" class="mb-4">
    <div class="row g-2">
      <div class="col-md-3">
        <input type="text" name="name" class="form-control" placeholder="Bicycle Name" required>
      </div>
      <div class="col-md-3">
        <input type="text" name="description" class="form-control" placeholder="Description" required>
      </div>
      <div class="col-md-2">
        <input type="number" name="price_per_day" class="form-control" placeholder="Price/day" step="0.01" required>
      </div>
      <div class="col-md-3">
        <input type="file" name="image" class="form-control" accept="image/*" required>
      </div>
      <div class="col-md-1">
        <button type="submit" name="add_bicycle" class="btn btn-success w-100">Add</button>
      </div>
    </div>
  </form>

  <!-- ✅ Bicycle List -->
  <div class="row">
    <?php foreach ($bicycles as $b): ?>
      <div class="col-md-4 mb-4">
        <div class="card shadow-sm h-100">
          <img src="../<?= htmlspecialchars($b['image_url']) ?>" class="card-img-top" alt="Bicycle"
               style="height: 220px; object-fit: cover;">
          <div class="card-body d-flex flex-column">
            <h5><?= htmlspecialchars($b['name']) ?></h5>
            <p><?= htmlspecialchars($b['description']) ?></p>
            <p><strong>$<?= $b['price_per_day'] ?>/day</strong></p>
            <a href="?delete=<?= $b['bicycle_id'] ?>" 
               class="btn btn-danger btn-sm mt-auto"
               onclick="return confirm('Are you sure you want to delete this bicycle?');">
              Delete
            </a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
