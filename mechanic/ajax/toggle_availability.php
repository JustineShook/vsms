<?php
// ajax/toggle_availability.php
session_start();
require_once __DIR__ . '/../../config/db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'mechanic') {
    echo json_encode(['success' => false]);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$new_status = ($data['status'] ?? '') === 'online' ? 'online' : 'offline';

$stmt = $conn->prepare("UPDATE mechanics SET availability = ? WHERE user_id = ?");
$stmt->execute([$new_status, $_SESSION['user_id']]);

echo json_encode(['success' => true, 'availability' => $new_status]);
