<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $current = $_POST['current_password'];
  $new = $_POST['new_password'];
  $confirm = $_POST['confirm_password'];

  $stmt = $pdo->prepare("SELECT password FROM app_user WHERE user_id=:id");
  $stmt->execute(['id' => $_SESSION['user_id']]);
  $user = $stmt->fetch();

  if (!password_verify($current, $user['password'])) {
    $error = "Current password is incorrect.";
  } elseif ($new !== $confirm) {
    $error = "New passwords do not match.";
  } else {
    $hash = password_hash($new, PASSWORD_BCRYPT);
    $pdo->prepare("UPDATE app_user SET password=:p WHERE user_id=:id")
        ->execute(['p' => $hash, 'id' => $_SESSION['user_id']]);
    $success = "Password updated successfully.";
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Change Password | BikeBuddy</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<?php include('navbar.php'); ?>
<div class="container mt-4">
  <h3>Change Password</h3>
  <?php if (!empty($error)): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
  <?php if (!empty($success)): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
  <form method="POST">
    <div class="mb-3">
      <label>Current Password</label>
      <input type="password" name="current_password" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>New Password</label>
      <input type="password" name="new_password" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Confirm New Password</label>
      <input type="password" name="confirm_password" class="form-control" required>
    </div>
    <button class="btn btn-primary">Update Password</button>
  </form>
</div>
</body>
</html>
