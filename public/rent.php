<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$bike_id = $_GET['bike_id'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bike_id = $_POST['bike_id'];
    $user_id = $_SESSION['user_id'];
    $start = $_POST['start_date'];
    $end = $_POST['end_date'];

    $stmt = $pdo->prepare("SELECT price_per_day FROM bicycle WHERE bicycle_id = :id");
    $stmt->execute(['id' => $bike_id]);
    $bike = $stmt->fetch();

    if ($bike) {
        $days = (strtotime($end) - strtotime($start)) / (60 * 60 * 24);
        if ($days <= 0) $days = 1;
        $total = $bike['price_per_day'] * $days;

        $stmt = $pdo->prepare("INSERT INTO rental (user_id, bicycle_id, start_date, end_date, total_cost) 
                               VALUES (:user_id, :bike_id, :start, :end, :total)");
        $stmt->execute(['user_id' => $user_id, 'bike_id' => $bike_id, 'start' => $start, 'end' => $end, 'total' => $total]);

        $pdo->prepare("UPDATE bicycle SET status='rented' WHERE bicycle_id=:id")->execute(['id' => $bike_id]);

        header("Location: my_rentals.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Rent Bicycle | BikeBuddy</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<?php include('navbar.php'); ?>
<div class="container mt-5">
  <h3>Rent a Bicycle</h3>
  <form method="POST">
    <input type="hidden" name="bike_id" value="<?= htmlspecialchars($bike_id) ?>">
    <div class="mb-3">
      <label>Start Date:</label>
      <input type="date" name="start_date" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>End Date:</label>
      <input type="date" name="end_date" class="form-control" required>
    </div>
    <button class="btn btn-success">Confirm Rental</button>
  </form>
</div>
</body>
</html>
