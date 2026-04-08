<?php
// ajax/submit_emergency.php
session_start();
require_once __DIR__ . '/../../config/db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    echo json_encode(['success'=>false,'message'=>'Unauthorized']); exit;
}

$d = json_decode(file_get_contents('php://input'), true);

$lat   = $d['latitude']  ?? null;
$lng   = $d['longitude'] ?? null;
$issue = trim($d['issue_description'] ?? '');

if (!$lat || !$lng || !$issue) {
    echo json_encode(['success'=>false,'message'=>'Please set your location and describe the issue.']); exit;
}

$c = $conn->prepare("SELECT id FROM customers WHERE user_id=?");
$c->execute([$_SESSION['user_id']]);
$customer_id = (int)$c->fetchColumn();

try {
    $conn->prepare("
        INSERT INTO customer_emergency_requests
        (customer_id, latitude, longitude, issue_description, status)
        VALUES (?,?,?,?,'pending')
    ")->execute([$customer_id, $lat, $lng, $issue]);

    $conn->prepare("INSERT INTO notifications (user_id,message,is_read,type) VALUES (?,?,0,'service')")
         ->execute([$_SESSION['user_id'], 'Your emergency request has been sent. A mechanic will contact you shortly.']);

    echo json_encode(['success'=>true]);
} catch(Exception $e) {
    echo json_encode(['success'=>false,'message'=>'Database error']);
}
