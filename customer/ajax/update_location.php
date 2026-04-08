<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') exit;

require_once __DIR__ . '/../../../config/db.php';

$data = json_decode(file_get_contents('php://input'), true);
$lat  = isset($data['lat']) ? (float) $data['lat'] : null;
$lng  = isset($data['lng']) ? (float) $data['lng'] : null;

if (!$lat || !$lng) exit;

$stmt = $conn->prepare("
    UPDATE customers SET latitude = ?, longitude = ? WHERE user_id = ?
");
$stmt->execute([$lat, $lng, (int) $_SESSION['user_id']]);
echo json_encode(['ok' => true]);