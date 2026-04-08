<?php
/**
 * ajax_match.php
 * Handles GET ?ajax=match — returns JSON list of matched mechanics.
 * Included by booking.php (so $conn is already available).
 */

header('Content-Type: application/json');

$service_type   = $_GET['service_type']   ?? '';
$cust_lat       = floatval($_GET['lat']   ?? 0);
$cust_lng       = floatval($_GET['lng']   ?? 0);
$max_km         = floatval($_GET['max_km']     ?? 10);
$min_rating     = floatval($_GET['min_rating'] ?? 0);
$min_exp        = intval($_GET['min_exp']      ?? 0);
$specialty_only = ($_GET['specialty_only'] ?? '0') === '1';

$sql = "
    SELECT
        m.id,
        m.full_name,
        m.profile_photo,
        m.phone,
        m.workshop_name,
        m.experience_years,
        m.latitude,
        m.longitude,
        COALESCE(AVG(r.rating), 0)       AS avg_rating,
        COUNT(DISTINCT r.id)             AS total_reviews,
        COUNT(DISTINCT sb.id)            AS completed_jobs,
        GROUP_CONCAT(DISTINCT ms.specialty_name) AS specialties,
        GROUP_CONCAT(DISTINCT mvs.vehicle_type)  AS vehicle_specialties,
        (6371 * ACOS(
            COS(RADIANS(:lat)) * COS(RADIANS(m.latitude)) *
            COS(RADIANS(m.longitude) - RADIANS(:lng)) +
            SIN(RADIANS(:lat)) * SIN(RADIANS(m.latitude))
        )) AS distance_km
    FROM mechanics m
    LEFT JOIN ratings_reviews r
        ON r.mechanic_id = m.id
    LEFT JOIN mechanic_specialties ms
        ON ms.mechanic_id = m.id
    LEFT JOIN mechanic_vehicle_specialties mvs
        ON mvs.mechanic_id = m.id
    LEFT JOIN service_bookings sb
        ON sb.mechanic_id = m.id AND sb.status = 'completed'
    WHERE m.availability = 'online'
      AND m.verified     = 'yes'
      AND m.latitude  IS NOT NULL
      AND m.longitude IS NOT NULL
    GROUP BY m.id
    HAVING distance_km <= :max_km
";

if ($min_rating > 0)
    $sql .= " AND avg_rating >= :min_rating";

if ($min_exp > 0)
    $sql .= " AND m.experience_years >= :min_exp";

if ($specialty_only && $service_type)
    $sql .= " AND FIND_IN_SET(:service_type, specialties) > 0";

$sql .= " ORDER BY distance_km ASC, avg_rating DESC";

try {
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(':lat',    $cust_lat);
    $stmt->bindValue(':lng',    $cust_lng);
    $stmt->bindValue(':max_km', $max_km);

    if ($min_rating > 0)
        $stmt->bindValue(':min_rating', $min_rating);

    if ($min_exp > 0)
        $stmt->bindValue(':min_exp', $min_exp, PDO::PARAM_INT);

    if ($specialty_only && $service_type)
        $stmt->bindValue(':service_type', $service_type);

    $stmt->execute();
    $mechanics = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(['success' => true, 'mechanics' => $mechanics]);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Query failed.']);
}