<?php
// ajax/submit_booking.php
session_start();
require_once __DIR__ . '/../../config/db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    echo json_encode(['success'=>false,'message'=>'Unauthorized']); exit;
}

$d = json_decode(file_get_contents('php://input'), true);

$service_type = trim($d['service_type'] ?? '');
$vehicle_id   = !empty($d['vehicle_id'])  ? (int)$d['vehicle_id']  : null;
$mechanic_id  = !empty($d['mechanic_id']) ? (int)$d['mechanic_id'] : null;
$service_date = $d['service_date'] ?? date('Y-m-d H:i:s', strtotime('+1 day'));
$description  = trim($d['description'] ?? '');

if (!$service_type) {
    echo json_encode(['success'=>false,'message'=>'Service type required']); exit;
}

// Get customer_id
$c = $conn->prepare("SELECT id FROM customers WHERE user_id = ?");
$c->execute([$_SESSION['user_id']]);
$customer_id = (int)$c->fetchColumn();

if (!$customer_id) {
    echo json_encode(['success'=>false,'message'=>'Customer not found']); exit;
}

// Validate vehicle belongs to this customer
if ($vehicle_id) {
    $vc = $conn->prepare("SELECT id FROM customer_vehicles WHERE id = ? AND customer_id = ?");
    $vc->execute([$vehicle_id, $customer_id]);
    if (!$vc->fetchColumn()) $vehicle_id = null;
}

// ✅ FIXED: Only check mechanic exists and account is active — remove availability/verified check
if ($mechanic_id) {
    $mc = $conn->prepare("
        SELECT m.id FROM mechanics m
        JOIN users u ON u.id = m.user_id
        WHERE m.id = ? AND u.status = 'active'
    ");
    $mc->execute([$mechanic_id]);
    if (!$mc->fetchColumn()) $mechanic_id = null;
}

try {
    $stmt = $conn->prepare("
        INSERT INTO service_bookings
            (customer_id, mechanic_id, vehicle_id, service_type, problem_description, status, service_date)
        VALUES (?, ?, ?, ?, ?, 'pending', ?)
    ");
    $stmt->execute([$customer_id, $mechanic_id, $vehicle_id, $service_type, $description, $service_date]);

    $booking_id = $conn->lastInsertId();

    // Notify customer
    $conn->prepare("
        INSERT INTO notifications (user_id, message, is_read, type)
        VALUES (?, ?, 0, 'general')
    ")->execute([$_SESSION['user_id'], "Your booking for $service_type has been submitted."]);

    // ✅ Notify the chosen mechanic
    if ($mechanic_id) {
        $mu = $conn->prepare("SELECT user_id FROM mechanics WHERE id = ?");
        $mu->execute([$mechanic_id]);
        $mechanic_user_id = $mu->fetchColumn();
        if ($mechanic_user_id) {
            $conn->prepare("
                INSERT INTO notifications (user_id, message, is_read, type)
                VALUES (?, ?, 0, 'general')
            ")->execute([$mechanic_user_id, "New service booking request received for $service_type"]);
        }
    }

    echo json_encode(['success' => true]);

} catch (Exception $e) {
    echo json_encode(['success'=>false,'message'=>'Database error: '.$e->getMessage()]);
}