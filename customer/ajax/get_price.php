<?php
session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../../config/db.php';

$vt  = isset($_GET['vehicle_type']) ? strtoupper($_GET['vehicle_type']) : '';
$sid = isset($_GET['service_id'])   ? (int)$_GET['service_id'] : 0;

$stmt = $conn->prepare("SELECT base_price FROM vehicle_service_types WHERE vehicle_type = ? AND service_type_id = ? LIMIT 1");
$stmt->execute([$vt, $sid]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

echo json_encode(['base_price' => $row ? (float)$row['base_price'] : null]);