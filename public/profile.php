<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = $_POST['username'];
  $email = $_POST['email'];

  $stmt = $pdo->prepare("UPDATE app_user SET username=:u, email=:e WHERE user_id=:id");
  $stmt->execute(['u' => $username, 'e' => $email, 'id' => $user_id]);
  $message = "Profile updated successfully.";
}

$stmt = $pdo->prepare("SELECT username, email FROM app_user WHERE user_id=:id");
$stmt->execute(['id' => $user_id]);
$user = $stmt->fetch();
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Profile | BikeBuddy</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<?php include('navbar.php'); ?>
<div class="container mt-4">
  <h3>My Profile</h3>
  <?php if (!empty($message)): ?><div class="alert alert-success"><?= $message ?></div><?php endif; ?>
  <form method="POST">
    <div class="mb-3">
      <label>Username</label>
      <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" required>
    </div>
    <div class="mb-3">
      <label>Email</label>
      <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
    </div>
    <a href="change_password.php" class="btn btn-secondary">Change Password</a>
    <button class="btn btn-primary">Save Changes</button>
  </form>
</div>
</body>
</html>
