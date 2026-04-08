<?php
// ajax/mark_notifications_read.php
session_start();
require_once __DIR__ . '/../../config/db.php';
header('Content-Type: application/json');
if (!isset($_SESSION['user_id'])) { echo json_encode(['success'=>false]); exit; }
$uid = (int)$_SESSION['user_id'];
$d = json_decode(file_get_contents('php://input'), true);
if (!empty($d['mark_all_read'])) {
    $conn->prepare("UPDATE notifications SET is_read=1 WHERE user_id=?")->execute([$uid]);
} elseif (!empty($d['notification_id'])) {
    $conn->prepare("UPDATE notifications SET is_read=1 WHERE id=? AND user_id=?")->execute([(int)$d['notification_id'],$uid]);
}
echo json_encode(['success'=>true]);
