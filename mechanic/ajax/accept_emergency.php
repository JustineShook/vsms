<?php
// ajax/accept_emergency.php
session_start();
require_once __DIR__ . '/../../config/db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'mechanic') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$data        = json_decode(file_get_contents('php://input'), true);
$emergency_id= (int) ($data['emergency_id'] ?? 0);
$mechanic_id = (int) ($data['mechanic_id'] ?? 0);

if (!$emergency_id || !$mechanic_id) {
    echo json_encode(['success' => false, 'message' => 'Missing data']);
    exit;
}

// Verify mechanic belongs to session user
$chk = $conn->prepare("SELECT id FROM mechanics WHERE id = ? AND user_id = ?");
$chk->execute([$mechanic_id, $_SESSION['user_id']]);
if (!$chk->fetch()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

try {
    $conn->beginTransaction();

    // Assign mechanic to emergency request
    $stmt = $conn->prepare("
        UPDATE customer_emergency_requests
        SET assigned_mechanic_id = ?, status = 'assigned'
        WHERE id = ? AND status = 'pending'
    ");
    $stmt->execute([$mechanic_id, $emergency_id]);

    if ($stmt->rowCount() === 0) {
        $conn->rollBack();
        echo json_encode(['success' => false, 'message' => 'Request no longer available.']);
        exit;
    }

    // Get mechanic name + customer user_id for notification
    $nm = $conn->prepare("SELECT full_name FROM mechanics WHERE id = ?");
    $nm->execute([$mechanic_id]);
    $mechanic_name = $nm->fetchColumn();

    $cu = $conn->prepare("
        SELECT u.id FROM customer_emergency_requests cer
        JOIN customers c ON c.id = cer.customer_id
        JOIN users u ON u.id = c.user_id
        WHERE cer.id = ?
    ");
    $cu->execute([$emergency_id]);
    $cust_user_id = (int) $cu->fetchColumn();

    if ($cust_user_id) {
        $notif = $conn->prepare("INSERT INTO notifications (user_id, message, is_read, type) VALUES (?,?,0,'service')");
        $notif->execute([$cust_user_id, "Your emergency request has been accepted by $mechanic_name."]);
    }

    // Create service booking for this emergency
    $cer = $conn->prepare("SELECT customer_id, latitude, longitude, issue_description FROM customer_emergency_requests WHERE id = ?");
    $cer->execute([$emergency_id]);
    $req = $cer->fetch(PDO::FETCH_ASSOC);

    if ($req) {
        $ins = $conn->prepare("
            INSERT INTO service_bookings
            (customer_id, mechanic_id, service_type, problem_description, status, service_date, latitude, longitude)
            VALUES (?, ?, 'Emergency Service', ?, 'accepted', NOW(), ?, ?)
        ");
        $ins->execute([
            $req['customer_id'], $mechanic_id,
            $req['issue_description'],
            $req['latitude'], $req['longitude']
        ]);
    }

    $conn->commit();
    echo json_encode(['success' => true]);

} catch (Exception $e) {
    $conn->rollBack();
    echo json_encode(['success' => false, 'message' => 'Database error']);
}
