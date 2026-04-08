<?php
// ajax/submit_rating.php
session_start();
require_once __DIR__ . '/../../config/db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    echo json_encode(['success'=>false,'message'=>'Unauthorized']); exit;
}

$d           = json_decode(file_get_contents('php://input'), true);
$booking_id  = (int)($d['booking_id']  ?? 0);
$rating      = (int)($d['rating']      ?? 0);
$review_text = trim($d['review_text']  ?? '');

if ($rating < 1 || $rating > 5 || !$booking_id) {
    echo json_encode(['success'=>false,'message'=>'Invalid rating or booking']); exit;
}

// Get customer_id
$c = $conn->prepare("SELECT id FROM customers WHERE user_id = ?");
$c->execute([$_SESSION['user_id']]);
$customer_id = (int)$c->fetchColumn();

if (!$customer_id) {
    echo json_encode(['success'=>false,'message'=>'Customer not found']); exit;
}

// ✅ Fetch booking from DB — get mechanic_id here, don't trust frontend
// ✅ Also allow 'rated' status check so we can return a clear "already rated" message
$v = $conn->prepare("
    SELECT id, mechanic_id, status
    FROM service_bookings
    WHERE id = ? AND customer_id = ?
");
$v->execute([$booking_id, $customer_id]);
$booking = $v->fetch(PDO::FETCH_ASSOC);

if (!$booking) {
    echo json_encode(['success'=>false,'message'=>'Booking not found']); exit;
}

// ✅ Clear status-specific error messages
if ($booking['status'] === 'rated') {
    echo json_encode(['success'=>false,'message'=>'You have already rated this booking']); exit;
}

if ($booking['status'] === 'pending' || $booking['status'] === 'cancelled') {
    echo json_encode(['success'=>false,'message'=>'This booking cannot be rated yet']); exit;
}

if (!in_array($booking['status'], ['completed','awaiting_rating'])) {
    echo json_encode(['success'=>false,'message'=>'Booking status "'.$booking['status'].'" is not eligible for rating']); exit;
}

if (!$booking['mechanic_id']) {
    echo json_encode(['success'=>false,'message'=>'No mechanic assigned to this booking']); exit;
}

$mechanic_id = (int)$booking['mechanic_id'];

try {
    $conn->beginTransaction();

    // Double-check not already rated (race condition guard)
    $chk = $conn->prepare("SELECT id FROM ratings_reviews WHERE booking_id = ? AND customer_id = ?");
    $chk->execute([$booking_id, $customer_id]);
    if ($chk->fetch()) {
        $conn->rollBack();
        echo json_encode(['success'=>false,'message'=>'You have already rated this booking']); exit;
    }

    // Insert rating
    $conn->prepare("
        INSERT INTO ratings_reviews (booking_id, mechanic_id, customer_id, rating, review_text)
        VALUES (?, ?, ?, ?, ?)
    ")->execute([$booking_id, $mechanic_id, $customer_id, $rating, $review_text]);

    // Update booking to rated
    $conn->prepare("UPDATE service_bookings SET status = 'rated' WHERE id = ?")
         ->execute([$booking_id]);

    // Notify mechanic they received a review
    $mu = $conn->prepare("SELECT user_id, full_name FROM mechanics WHERE id = ?");
    $mu->execute([$mechanic_id]);
    $mechanic = $mu->fetch(PDO::FETCH_ASSOC);
    if ($mechanic) {
        $stars = str_repeat('★', $rating) . str_repeat('☆', 5 - $rating);
        $conn->prepare("
            INSERT INTO notifications (user_id, message, is_read, type)
            VALUES (?, ?, 0, 'general')
        ")->execute([
            $mechanic['user_id'],
            "You received a {$rating}-star review {$stars}" . ($review_text ? ": \"$review_text\"" : '')
        ]);
    }

    $conn->commit();
    echo json_encode(['success'=>true]);

} catch (Exception $e) {
    $conn->rollBack();
    echo json_encode(['success'=>false,'message'=>$e->getMessage()]);
}