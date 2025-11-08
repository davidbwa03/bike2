<?php
session_start();

// Include DB from the new relative path
require_once 'config/db.php';

// Redirect based on user role
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['is_admin']) {
        header("Location: public/manage_bicycles.php");
    } else {
        header("Location: public/dashboard.php");
    }
    exit;
}

// If not logged in, go to login page inside public
header("Location: public/login.php");
exit;
?>
