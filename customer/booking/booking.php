<?php
session_start();
require_once "../../config/db.php";

// ── Auth guard ────────────────────────────────────────────────────────────────
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header("Location: ../../auth/login.php");
    exit;
}

// ── Get customer + vehicles ───────────────────────────────────────────────────
$customer_id = null;
$customer    = null;
$vehicles    = [];

$stmt = $conn->prepare("SELECT * FROM customers WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$customer = $stmt->fetch(PDO::FETCH_ASSOC);

if ($customer) {
    $customer_id = $customer['id'];

    $stmt = $conn->prepare("SELECT * FROM customer_vehicles WHERE customer_id = ?");
    $stmt->execute([$customer_id]);
    $vehicles = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// ── AJAX: mechanic matching ───────────────────────────────────────────────────
if (isset($_GET['ajax']) && $_GET['ajax'] === 'match') {
    require_once "ajax_match.php";
    exit;
}

// ── POST: submit booking ──────────────────────────────────────────────────────
$booking_success = false;
$booking_error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_booking'])) {
    require_once "submit_booking.php";
}

// ── Service types config ──────────────────────────────────────────────────────
$service_types = [
    'Engine Repair'       => ['icon' => 'fa-engine',       'color' => '#e74c3c'],
    'Oil Change'          => ['icon' => 'fa-oil-can',      'color' => '#e67e22'],
    'AC Service'          => ['icon' => 'fa-wind',         'color' => '#3498db'],
    'General Checkup'     => ['icon' => 'fa-stethoscope',  'color' => '#27ae60'],
    'General Maintenance' => ['icon' => 'fa-wrench',       'color' => '#8e44ad'],
    'Tire Service'        => ['icon' => 'fa-circle',       'color' => '#2c3e50'],
    'Battery Service'     => ['icon' => 'fa-car-battery',  'color' => '#f39c12'],
    'Brake Service'       => ['icon' => 'fa-stop-circle',  'color' => '#c0392b'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Book a Service – Auto Repair</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="booking.css">
</head>
<body>

<?php include "partials/topbar.php"; ?>

<div class="page-wrap">

    <?php if ($booking_success): ?>
        <?php include "partials/success.php"; ?>

    <?php else: ?>

        <?php if ($booking_error): ?>
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle" style="margin-top:2px;flex-shrink:0;"></i>
            <?= htmlspecialchars($booking_error) ?>
        </div>
        <?php endif; ?>

        <?php include "partials/steps_indicator.php"; ?>

        <?php include "partials/step1_service.php"; ?>
        <?php include "partials/step2_details.php"; ?>
        <?php include "partials/step3_mechanics.php"; ?>
        <?php include "partials/step4_confirm.php"; ?>

    <?php endif; ?>

</div>

<script>
// Pass PHP data to JS
const CUSTOMER_LAT = <?= $customer && $customer['latitude']  ? $customer['latitude']  : 'null' ?>;
const CUSTOMER_LNG = <?= $customer && $customer['longitude'] ? $customer['longitude'] : 'null' ?>;
</script>
<script src="booking.js"></script>
</body>
</html>
