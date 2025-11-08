<?php
session_start();
require_once '../config/db.php';
if (empty($_SESSION['is_admin'])) { header("Location: ../index.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = $_POST['supplier_name'];
  $contact = $_POST['contact_info'];
  $pdo->prepare("INSERT INTO supplier (supplier_name, contact_info) VALUES (:n, :c)")
      ->execute(['n'=>$name,'c'=>$contact]);
}
if (isset($_GET['delete'])) {
  $pdo->prepare("DELETE FROM supplier WHERE supplier_id=:id")->execute(['id'=>$_GET['delete']]);
}

$suppliers = $pdo->query("SELECT * FROM supplier ORDER BY supplier_id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Manage Suppliers | Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<?php include('navbar.php'); ?>
<div class="container mt-4">
  <h3>Manage Suppliers</h3>
  <form method="POST" class="mb-3 d-flex gap-2">
    <input class="form-control" name="supplier_name" placeholder="Supplier Name" required>
    <input class="form-control" name="contact_info" placeholder="Contact Info">
    <button class="btn btn-primary">Add Supplier</button>
  </form>
  <table class="table table-striped">
    <tr><th>ID</th><th>Name</th><th>Contact</th><th>Action</th></tr>
    <?php foreach ($suppliers as $s): ?>
      <tr>
        <td><?= $s['supplier_id'] ?></td>
        <td><?= htmlspecialchars($s['supplier_name']) ?></td>
        <td><?= htmlspecialchars($s['contact_info']) ?></td>
        <td><a href="?delete=<?= $s['supplier_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete supplier?')">Delete</a></td>
      </tr>
    <?php endforeach; ?>
  </table>
</div>
</body>
</html>
