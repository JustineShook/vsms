<?php
/**
 * submit_booking.php
 * Handles POST confirm_booking — saves to DB and sends notifications.
 * Included by booking.php (so $conn, $customer_id, $_SESSION are available).
 */

$mechanic_id  = intval($_POST['mechanic_id']);
$vehicle_id   = !empty($_POST['vehicle_id'])  ? intval($_POST['vehicle_id'])  : null;
$service_type = trim($_POST['service_type']);
$problem_desc = trim($_POST['problem_description']);
$service_date = trim($_POST['service_date']);
$latitude     = !empty($_POST['latitude'])  ? floatval($_POST['latitude'])  : null;
$longitude    = !empty($_POST['longitude']) ? floatval($_POST['longitude']) : null;

if (!$mechanic_id || !$service_type || !$service_date) {
    $booking_error = "Please fill in all required fields.";
    return;
}

try {
    // ── Insert booking ────────────────────────────────────────────────────────
    $stmt = $conn->prepare("
        INSERT INTO service_bookings
            (customer_id, mechanic_id, vehicle_id, service_type,
             problem_description, status, service_date, latitude, longitude)
        VALUES (?, ?, ?, ?, ?, 'pending', ?, ?, ?)
    ");
    $stmt->execute([
        $customer_id,
        $mechanic_id,
        $vehicle_id,
        $service_type,
        $problem_desc,
        $service_date,
        $latitude,
        $longitude,
    ]);

    // ── Notify customer ───────────────────────────────────────────────────────
    $conn->prepare("
        INSERT INTO notifications (user_id, message, type)
        VALUES (?, ?, 'general')
    ")->execute([
        $_SESSION['user_id'],
        "Your booking for $service_type has been submitted.",
    ]);

    // ── Notify mechanic ───────────────────────────────────────────────────────
    $mech = $conn->prepare("SELECT user_id FROM mechanics WHERE id = ?");
    $mech->execute([$mechanic_id]);
    $mech_user = $mech->fetch(PDO::FETCH_ASSOC);

    if ($mech_user) {
        $conn->prepare("
            INSERT INTO notifications (user_id, message, type)
            VALUES (?, ?, 'general')
        ")->execute([
            $mech_user['user_id'],
            "New service booking request received for $service_type",
        ]);
    }

    $booking_success = true;

} catch (Exception $e) {
    $booking_error = "Something went wrong. Please try again.";
}
