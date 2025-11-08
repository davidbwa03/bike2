<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="dashboard.php">BikeBuddy</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <?php if (!empty($_SESSION['is_admin']) && $_SESSION['is_admin']): ?>
          <li class="nav-item"><a href="manage_bicycles.php" class="nav-link">Manage Bicycles</a></li>
          <li class="nav-item"><a href="manage_users.php" class="nav-link">Manage Users</a></li>
          <li class="nav-item"><a href="manage_suppliers.php" class="nav-link">Suppliers</a></li>
          <li class="nav-item"><a href="report.php" class="nav-link">Reports</a></li>
        <?php else: ?>
          <li class="nav-item"><a href="bicycles.php" class="nav-link">Bicycles</a></li>
          <li class="nav-item"><a href="my_rentals.php" class="nav-link">My Rentals</a></li>
          <li class="nav-item"><a href="profile.php" class="nav-link">Profile</a></li>
        <?php endif; ?>
        <li class="nav-item"><a href="logout.php" class="nav-link">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>
