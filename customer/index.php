<?php
// index.php — Customer Dashboard
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header("Location: ../auth/login.php");
    exit;
}
require_once __DIR__ . '/../config/db.php';
include 'includes/header.php';
// $customer, $customer_id set in header.php
?>

<div class="main">
    <?php include 'includes/stats.php'; ?>
    <!-- Row 2: Mechanics + History -->
    <div class="grid-2">
        <?php include 'includes/active_bookings.php'; ?>
        <?php include 'includes/mechanics_preview.php'; ?>
        <?php include 'includes/recent_history.php'; ?>
    </div>
</div>  

<?php include 'includes/footer.php'; ?>
