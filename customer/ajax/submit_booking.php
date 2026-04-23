<?php
// ajax/submit_emergency.php
if (session_status() === PHP_SESSION_NONE) session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']); exit;
}

require_once __DIR__ . '/../../config/db.php';

// ── Read JSON body ────────────────────────────────────────────────────────────
$raw  = file_get_contents('php://input');
$data = json_decode($raw, true);

$latitude          = $data['latitude']          ?? null;
$longitude         = $data['longitude']         ?? null;
$issue_description = trim($data['issue_description'] ?? '');
$vehicle_id        = !empty($data['vehicle_id'])   ? (int)$data['vehicle_id']   : null;
$service_type      = $data['service_type']         ?? null;   // on-site | towing
$service_name      = trim($data['service_name']    ?? '');    // e.g. Oil Change
$estimated_cost    = is_numeric($data['estimated_cost'] ?? '') ? (float)$data['estimated_cost'] : null;

// ── Validate ──────────────────────────────────────────────────────────────────
if (!$latitude || !$longitude)     { echo json_encode(['success'=>false,'message'=>'Location is required.']);          exit; }
if (!$issue_description)           { echo json_encode(['success'=>false,'message'=>'Issue description is required.']); exit; }
if (!$vehicle_id)                  { echo json_encode(['success'=>false,'message'=>'Please select a vehicle.']);        exit; }
if (!$service_type)                { echo json_encode(['success'=>false,'message'=>'Please choose on-site or towing.']);exit; }
if (!$service_name)                { echo json_encode(['success'=>false,'message'=>'Please select a service needed.']); exit; }

// ── Verify vehicle belongs to this customer ───────────────────────────────────
$uid = (int)$_SESSION['user_id'];
$vc  = $conn->prepare("
    SELECT cv.id FROM customer_vehicles cv
    JOIN customers c ON c.id = cv.customer_id
    WHERE cv.id = ? AND c.user_id = ?
");
$vc->execute([$vehicle_id, $uid]);
if (!$vc->fetch()) {
    echo json_encode(['success'=>false,'message'=>'Invalid vehicle.']); exit;
}

// ── Resolve customer_id ───────────────────────────────────────────────────────
$cq = $conn->prepare("SELECT id FROM customers WHERE user_id = ?");
$cq->execute([$uid]);
$customer_id = (int)$cq->fetchColumn();

// ── Ensure extra columns exist (safe to run repeatedly) ───────────────────────
try {
    $conn->exec("ALTER TABLE customer_emergency_requests
                 ADD COLUMN IF NOT EXISTS vehicle_id     INT(11)       DEFAULT NULL,
                 ADD COLUMN IF NOT EXISTS estimated_cost DECIMAL(10,2) DEFAULT NULL,
                 ADD COLUMN IF NOT EXISTS service_name   VARCHAR(100)  DEFAULT NULL");
} catch (Exception $e) { /* already exist */ }

// ── Insert request ────────────────────────────────────────────────────────────
$stmt = $conn->prepare("
    INSERT INTO customer_emergency_requests
        (customer_id, assigned_mechanic_id, latitude, longitude,
         issue_description, service_type, status,
         vehicle_id, estimated_cost, service_name)
    VALUES (?, NULL, ?, ?, ?, ?, 'pending', ?, ?, ?)
");
$stmt->execute([
    $customer_id,
    $latitude, $longitude,
    $issue_description,
    $service_type,
    $vehicle_id,
    $estimated_cost,
    $service_name,
]);

// ── Notify customer ───────────────────────────────────────────────────────────
$conn->prepare("
    INSERT INTO notifications (user_id, message, type)
    VALUES (?, 'Your emergency request has been sent. A mechanic will contact you shortly.', 'service')
")->execute([$uid]);

// ── Notify all online verified mechanics ─────────────────────────────────────
$mechs = $conn->query("
    SELECT user_id FROM mechanics WHERE availability = 'online' AND verified = 'yes'
")->fetchAll(PDO::FETCH_COLUMN);

$nm = $conn->prepare("
    INSERT INTO notifications (user_id, message, type)
    VALUES (?, 'New emergency request nearby! Open your dashboard to respond.', 'service')
");
foreach ($mechs as $muid) {
    $nm->execute([$muid]);
}

echo json_encode(['success' => true]);