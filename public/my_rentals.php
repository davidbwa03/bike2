<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Fetch rentals for this user
$stmt = $pdo->prepare("
    SELECT r.*, b.name, b.image_url, b.price_per_day, b.status
    FROM rental r
    JOIN bicycle b ON r.bicycle_id = b.bicycle_id
    WHERE r.user_id = :uid
    ORDER BY r.created_at DESC
");
$stmt->execute(['uid' => $_SESSION['user_id']]);
$rentals = $stmt->fetchAll();

// Helper for correct image path
function getImageUrl($path) {
    return '../' . $path; // relative to public/
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>My Rentals | BikeBuddy</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<?php include('navbar.php'); ?>

<div class="container mt-4">
    <h3>My Rentals</h3>
    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>Bike</th>
                <th>Period</th>
                <th>Total</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($rentals as $r): ?>
            <tr>
                <td>
                    <a href="bicycle_details.php?id=<?= $r['bicycle_id'] ?>">
                        <img src="<?= htmlspecialchars(getImageUrl($r['image_url'])) ?>" width="80" class="me-2" style="object-fit: cover;">
                        <?= htmlspecialchars($r['name']) ?>
                    </a>
                </td>
                <td><?= $r['start_date'] ?> → <?= $r['end_date'] ?? 'N/A' ?></td>
                <td>$<?= $r['total_cost'] ?? '0.00' ?></td>
                <td><?= ucfirst($r['status']) ?></td>
                <td>
                    <?php if ($r['status'] === 'active'): ?>
                        <a href="return.php?rental_id=<?= $r['id'] ?>" class="btn btn-sm btn-warning">Return</a>
                    <?php else: ?>
                        <span class="text-muted">-</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
