<?php
// ajax/get_notifications.php
session_start();
require_once __DIR__ . '/../../config/db.php';
header('Content-Type: application/json');
if (!isset($_SESSION['user_id'])) { echo json_encode(['success'=>false]); exit; }
$uid = (int)$_SESSION['user_id'];
$stmt = $conn->prepare("SELECT id,message,is_read,type,DATE_FORMAT(created_at,'%b %d %h:%i %p') AS ts FROM notifications WHERE user_id=? ORDER BY created_at DESC LIMIT 20");
$stmt->execute([$uid]);
$cnt = $conn->prepare("SELECT COUNT(*) FROM notifications WHERE user_id=? AND is_read=0");
$cnt->execute([$uid]);
echo json_encode(['success'=>true,'notifications'=>$stmt->fetchAll(PDO::FETCH_ASSOC),'unread'=>(int)$cnt->fetchColumn()]);
