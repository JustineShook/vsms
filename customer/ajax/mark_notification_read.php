<?php
session_start();
require_once __DIR__ . '/../../config/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false]);
    exit;
}

$user_id = $_SESSION['user_id'];

$data = json_decode(file_get_contents("php://input"), true);

// Mark all as read
if (isset($data['mark_all_read']) && $data['mark_all_read'] === true) {

    $stmt = $conn->prepare("
        UPDATE notifications
        SET is_read = 1
        WHERE user_id = :uid
    ");
    $stmt->execute(['uid' => $user_id]);

    echo json_encode(['success' => true]);
    exit;
}

// Mark single notification
if (isset($data['notification_id'])) {

    $stmt = $conn->prepare("
        UPDATE notifications
        SET is_read = 1
        WHERE id = :id AND user_id = :uid
    ");
    $stmt->execute([
        'id' => $data['notification_id'],
        'uid' => $user_id
    ]);

    echo json_encode(['success' => true]);
    exit;
}

echo json_encode(['success' => false]);
