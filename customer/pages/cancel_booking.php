<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}
require_once __DIR__ . '/../../config/db.php';

$customer_id = $_SESSION['customer_id'] ?? null;

if (!$customer_id) {
    $stmt = $conn->prepare("SELECT id FROM customers WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $customer = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$customer) {
        echo json_encode(['success' => false, 'message' => 'Customer not found.']);
        exit;
    }
    $customer_id = $customer['id'];
}

$data       = json_decode(file_get_contents('php://input'), true);
$booking_id = intval($data['booking_id'] ?? 0);
$reason     = trim($data['reason'] ?? '');

if (!$booking_id) {
    echo json_encode(['success' => false, 'message' => 'Invalid booking.']);
    exit;
}

$stmt = $conn->prepare("SELECT id, status, mechanic_id, service_type FROM service_bookings WHERE id = ? AND customer_id = ?");
$stmt->execute([$booking_id, $customer_id]);
$booking = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$booking) {
    echo json_encode(['success' => false, 'message' => 'Booking not found.']);
    exit;
}

if (!in_array($booking['status'], ['pending', 'accepted'])) {
    echo json_encode(['success' => false, 'message' => 'This booking can no longer be cancelled.']);
    exit;
}

// Use admin_note — cancel_reason column does not exist in your DB
$note = $reason ? 'Cancelled by customer: ' . $reason : 'Cancelled by customer.';
$stmt = $conn->prepare("UPDATE service_bookings SET status = 'cancelled', admin_note = ? WHERE id = ?");
$stmt->execute([$note, $booking_id]);

if (!empty($booking['mechanic_id'])) {
    $stmt = $conn->prepare("SELECT user_id FROM mechanics WHERE id = ?");
    $stmt->execute([$booking['mechanic_id']]);
    $mechanic = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($mechanic) {
        $message = "Booking for " . $booking['service_type'] . " has been cancelled by the customer.";
        if ($reason) {
            $message .= " Reason: $reason";
        }
        $stmt = $conn->prepare("INSERT INTO notifications (user_id, message, type) VALUES (?, ?, 'service')");
        $stmt->execute([$mechanic['user_id'], $message]);
    }
}

echo json_encode(['success' => true]);