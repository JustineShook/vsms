<?php
// ajax/update_booking_status.php
session_start();
require_once __DIR__ . '/../../config/db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'mechanic') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$user_id = (int) $_SESSION['user_id'];

// Get mechanic id
$stmt = $conn->prepare("SELECT id FROM mechanics WHERE user_id = ?");
$stmt->execute([$user_id]);
$mech = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$mech) {
    echo json_encode(['success' => false, 'message' => 'Mechanic not found']);
    exit;
}
$mechanic_id = (int) $mech['id'];

$data       = json_decode(file_get_contents('php://input'), true) ?? [];
$booking_id = (int) ($data['booking_id'] ?? 0);
$new_status = $data['status'] ?? '';

$allowed = ['accepted','on_the_way','arrived','in_progress','completed','awaiting_rating','cancelled'];
if (!in_array($new_status, $allowed)) {
    echo json_encode(['success' => false, 'message' => 'Invalid status']);
    exit;
}

// Verify booking belongs to this mechanic
$stmt = $conn->prepare("SELECT id, customer_id, service_type FROM service_bookings WHERE id = ? AND mechanic_id = ?");
$stmt->execute([$booking_id, $mechanic_id]);
$booking = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$booking) {
    echo json_encode(['success' => false, 'message' => 'Booking not found or unauthorized']);
    exit;
}

// If completing a booking — set to awaiting_rating for customer to rate
$actual_status = $new_status === 'completed' ? 'awaiting_rating' : $new_status;

try {
    $conn->beginTransaction();

    // Update booking status
    $stmt = $conn->prepare("UPDATE service_bookings SET status = ? WHERE id = ?");
    $stmt->execute([$actual_status, $booking_id]);

    // Notifications
    $customer_id = (int) $booking['customer_id'];
    // Get customer's user_id
    $stmt2 = $conn->prepare("SELECT user_id FROM customers WHERE id = ?");
    $stmt2->execute([$customer_id]);
    $cust_user_id = (int) $stmt2->fetchColumn();

    $mechanic_name = '';
    $nm = $conn->prepare("SELECT full_name FROM mechanics WHERE id = ?");
    $nm->execute([$mechanic_id]);
    $mechanic_name = $nm->fetchColumn();

    $messages = [
        'accepted'       => "Your booking has been accepted by $mechanic_name.",
        'on_the_way'     => "Your mechanic $mechanic_name is on the way.",
        'arrived'        => "Your mechanic $mechanic_name has arrived at your location.",
        'in_progress'    => "Your service with $mechanic_name has started.",
        'awaiting_rating'=> "Your service with $mechanic_name has been completed.",
        'cancelled'      => "Your booking has been cancelled by the mechanic.",
    ];

    if (isset($messages[$actual_status]) && $cust_user_id) {
        $notif = $conn->prepare("INSERT INTO notifications (user_id, message, is_read, type) VALUES (?,?,0,'service')");
        $notif->execute([$cust_user_id, $messages[$actual_status]]);
    }

    $conn->commit();
    echo json_encode(['success' => true, 'new_status' => $actual_status]);

} catch (Exception $e) {
    $conn->rollBack();
    echo json_encode(['success' => false, 'message' => 'Database error']);
}
