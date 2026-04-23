<?php
// ajax/mechanic_emergency.php
session_start();
require_once __DIR__ . '/../../config/db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'mechanic') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']); exit;
}

$d      = json_decode(file_get_contents('php://input'), true);
$action = $d['action'] ?? null;

// Get mechanic_id from user_id
$m = $conn->prepare("SELECT id FROM mechanics WHERE user_id = ?");
$m->execute([$_SESSION['user_id']]);
$mechanic_id = (int)$m->fetchColumn();

if (!$mechanic_id) {
    echo json_encode(['success' => false, 'message' => 'Mechanic not found.']); exit;
}

switch ($action) {

    // ── 1. Get all pending emergency requests ─────────────────────────────
    case 'get_pending':
        $stmt = $conn->prepare("
            SELECT
                cer.id,
                cer.latitude,
                cer.longitude,
                cer.issue_description,
                cer.service_type,
                cer.estimated_cost,
                cer.created_at,
                c.full_name   AS customer_name,
                c.phone       AS customer_phone,
                cv.brand,
                cv.model,
                cv.year,
                cv.vehicle_type,
                cv.plate_number
            FROM customer_emergency_requests cer
            JOIN customers        c  ON c.id  = cer.customer_id
            LEFT JOIN customer_vehicles cv ON cv.id = cer.vehicle_id
            WHERE cer.status = 'pending'
            ORDER BY cer.created_at ASC
        ");
        $stmt->execute();
        echo json_encode(['success' => true, 'requests' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
        break;

    // ── 2. Accept a request ───────────────────────────────────────────────
    case 'accept':
        $request_id = (int)($d['request_id'] ?? 0);
        $final_cost = isset($d['final_cost']) && is_numeric($d['final_cost'])
                      ? (float)$d['final_cost']
                      : null;

        if (!$request_id) {
            echo json_encode(['success' => false, 'message' => 'Invalid request.']); exit;
        }

        // Fetch the request — make sure it's still pending
        $r = $conn->prepare("
            SELECT * FROM customer_emergency_requests
            WHERE id = ? AND status = 'pending'
        ");
        $r->execute([$request_id]);
        $request = $r->fetch(PDO::FETCH_ASSOC);

        if (!$request) {
            echo json_encode(['success' => false, 'message' => 'Request no longer available.']); exit;
        }

        // Get customer user_id for notification
        $cu = $conn->prepare("SELECT user_id FROM customers WHERE id = ?");
        $cu->execute([$request['customer_id']]);
        $customer_user_id = (int)$cu->fetchColumn();

        // Get mechanic full_name for notification message
        $mn = $conn->prepare("SELECT full_name FROM mechanics WHERE id = ?");
        $mn->execute([$mechanic_id]);
        $mechanic_name = $mn->fetchColumn();

        try {
            $conn->beginTransaction();

            // Update emergency request — assigned
            $conn->prepare("
                UPDATE customer_emergency_requests
                SET assigned_mechanic_id = ?,
                    status = 'assigned'
                WHERE id = ?
            ")->execute([$mechanic_id, $request_id]);

            // Create service_bookings row
            $conn->prepare("
                INSERT INTO service_bookings
                    (customer_id, mechanic_id, vehicle_id, service_type,
                     problem_description, status, final_cost,
                     latitude, longitude, service_date)
                VALUES (?, ?, ?, 'Emergency Service', ?, 'accepted', ?, ?, ?, NOW())
            ")->execute([
                $request['customer_id'],
                $mechanic_id,
                $request['vehicle_id'],
                $request['issue_description'],
                $final_cost ?? $request['estimated_cost'],
                $request['latitude'],
                $request['longitude']
            ]);

            $booking_id = $conn->lastInsertId();

            // Notify customer
            $conn->prepare("
                INSERT INTO notifications (user_id, message, is_read, type)
                VALUES (?, ?, 0, 'service')
            ")->execute([
                $customer_user_id,
                "Your emergency request has been accepted by {$mechanic_name}. They are on the way!"
            ]);

            $conn->commit();
            echo json_encode(['success' => true, 'booking_id' => $booking_id]);

        } catch (Exception $e) {
            $conn->rollBack();
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
        break;

    // ── 3. Update booking status (on_the_way / arrived / in_progress) ────
    case 'update_status':
        $booking_id = (int)($d['booking_id'] ?? 0);
        $new_status = $d['status'] ?? '';

        $allowed = ['on_the_way', 'arrived', 'in_progress', 'completed'];
        if (!$booking_id || !in_array($new_status, $allowed)) {
            echo json_encode(['success' => false, 'message' => 'Invalid status.']); exit;
        }

        // Make sure this booking belongs to this mechanic
        $b = $conn->prepare("
            SELECT sb.id, sb.customer_id, sb.final_cost, c.user_id AS customer_user_id
            FROM service_bookings sb
            JOIN customers c ON c.id = sb.customer_id
            WHERE sb.id = ? AND sb.mechanic_id = ?
        ");
        $b->execute([$booking_id, $mechanic_id]);
        $booking = $b->fetch(PDO::FETCH_ASSOC);

        if (!$booking) {
            echo json_encode(['success' => false, 'message' => 'Booking not found.']); exit;
        }

        // Notification messages per status
        $mechanic_name_stmt = $conn->prepare("SELECT full_name FROM mechanics WHERE id = ?");
        $mechanic_name_stmt->execute([$mechanic_id]);
        $mechanic_name = $mechanic_name_stmt->fetchColumn();

        $messages = [
            'on_the_way'  => "Your mechanic {$mechanic_name} is on the way.",
            'arrived'     => "Your mechanic {$mechanic_name} has arrived at your location.",
            'in_progress' => "Your service with {$mechanic_name} has started.",
            'completed'   => "Your service with {$mechanic_name} has been completed.",
        ];

        try {
            $conn->beginTransaction();

            $conn->prepare("
                UPDATE service_bookings SET status = ? WHERE id = ?
            ")->execute([$new_status, $booking_id]);

            // On completed — insert mechanic earnings
            if ($new_status === 'completed') {

                // Get commission rate from platform_settings
                $ps = $conn->query("SELECT commission_rate FROM platform_settings LIMIT 1");
                $commission_rate = (float)($ps->fetchColumn() ?: 10);

                $amount     = (float)$booking['final_cost'];
                $commission = round($amount * ($commission_rate / 100), 2);

                $conn->prepare("
                    INSERT INTO mechanic_earnings
                        (mechanic_id, booking_id, amount, commission)
                    VALUES (?, ?, ?, ?)
                ")->execute([$mechanic_id, $booking_id, $amount, $commission]);

                // Also update emergency request to completed
                $conn->prepare("
                    UPDATE customer_emergency_requests
                    SET status = 'completed'
                    WHERE assigned_mechanic_id = ?
                      AND status = 'assigned'
                      AND customer_id = ?
                ")->execute([$mechanic_id, $booking['customer_id']]);
            }

            // Notify customer
            $conn->prepare("
                INSERT INTO notifications (user_id, message, is_read, type)
                VALUES (?, ?, 0, 'service')
            ")->execute([$booking['customer_user_id'], $messages[$new_status]]);

            $conn->commit();
            echo json_encode(['success' => true]);

        } catch (Exception $e) {
            $conn->rollBack();
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Unknown action.']);
}