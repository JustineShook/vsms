<?php
// customer/ajax/get_mechanics_for_service.php
session_start();
require_once __DIR__ . '/../../config/db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

try {
    $data = json_decode(file_get_contents('php://input'), true);

    $vehicleType = trim($data['vehicle_type'] ?? '');
    $serviceType = trim($data['service_type'] ?? '');

    if (!$vehicleType || !$serviceType) {
        echo json_encode(['success' => false, 'message' => 'Missing parameters']);
        exit;
    }

    // Find mechanics who:
    // 1. Have the service specialty matching the selected service
    // 2. Have vehicle specialty matching the selected vehicle type
    // 3. Are online and verified
    // 4. Have active user account
    $mechanicsStmt = $conn->prepare("
        SELECT DISTINCT
            m.id,
            m.full_name AS name,
            m.profile_photo AS photo,
            m.workshop_name,
            m.experience_years,
            m.availability,
            m.verified,
            GROUP_CONCAT(DISTINCT ms.specialty_name SEPARATOR ', ') AS specialties,
            ROUND(AVG(rr.rating), 1) AS rating,
            COUNT(DISTINCT rr.id) AS review_count
        FROM mechanics m
        JOIN users u ON u.id = m.user_id
        INNER JOIN mechanic_specialties ms ON ms.mechanic_id = m.id AND ms.specialty_name = ?
        INNER JOIN mechanic_vehicle_specialties mvs ON mvs.mechanic_id = m.id AND mvs.vehicle_type = ?
        LEFT JOIN ratings_reviews rr ON rr.mechanic_id = m.id
        WHERE u.status = 'active'
          AND m.verified = 'yes'
          AND m.availability = 'online'
        GROUP BY m.id
        ORDER BY rating DESC, review_count DESC, m.full_name ASC
    ");

    $mechanicsStmt->execute([$serviceType, $vehicleType]);
    $mechanics = $mechanicsStmt->fetchAll(PDO::FETCH_ASSOC);

    // If no mechanics found with both specialties, try with just service specialty
    if (empty($mechanics)) {
        $mechanicsStmt2 = $conn->prepare("
            SELECT DISTINCT
                m.id,
                m.full_name AS name,
                m.profile_photo AS photo,
                m.workshop_name,
                m.experience_years,
                m.availability,
                m.verified,
                GROUP_CONCAT(DISTINCT ms.specialty_name SEPARATOR ', ') AS specialties,
                ROUND(AVG(rr.rating), 1) AS rating,
                COUNT(DISTINCT rr.id) AS review_count
            FROM mechanics m
            JOIN users u ON u.id = m.user_id
            INNER JOIN mechanic_specialties ms ON ms.mechanic_id = m.id AND ms.specialty_name = ?
            LEFT JOIN ratings_reviews rr ON rr.mechanic_id = m.id
            WHERE u.status = 'active'
              AND m.verified = 'yes'
              AND m.availability = 'online'
            GROUP BY m.id
            ORDER BY rating DESC, review_count DESC, m.full_name ASC
        ");
        $mechanicsStmt2->execute([$serviceType]);
        $mechanics = $mechanicsStmt2->fetchAll(PDO::FETCH_ASSOC);
    }

    echo json_encode([
        'success' => true,
        'mechanics' => $mechanics,
        'vehicle_type' => $vehicleType,
        'service_type' => $serviceType
    ]);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
