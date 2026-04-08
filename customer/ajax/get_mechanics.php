<?php
// ajax/get_mechanics.php
session_start();
require_once __DIR__ . '/../../config/db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']); exit;
}

try {
    $stmt = $conn->prepare("
        SELECT
            m.id,
            m.full_name        AS name,
            m.profile_photo    AS photo,
            m.workshop_name,
            m.experience_years,
            m.availability,
            m.verified,
            GROUP_CONCAT(ms.specialty_name SEPARATOR ', ') AS specialties,
            ROUND(AVG(rr.rating), 1)                       AS rating,
            COUNT(rr.id)                                   AS review_count
        FROM mechanics m
        JOIN users u ON u.id = m.user_id
        LEFT JOIN mechanic_specialties ms ON ms.mechanic_id = m.id
        LEFT JOIN ratings_reviews rr     ON rr.mechanic_id = m.id
        WHERE u.status = 'active'
          AND m.verified = 'yes'
          AND m.availability = 'online'
        GROUP BY m.id
        ORDER BY rating DESC, review_count DESC
    ");
    $stmt->execute();
    $mechanics = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(['success' => true, 'mechanics' => $mechanics]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'mechanics' => [], 'message' => 'DB error']);
}