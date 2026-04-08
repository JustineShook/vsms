<?php
// includes/stats.php — requires $customer_id, $conn

$stmt = $conn->prepare("SELECT COUNT(*) FROM customer_vehicles WHERE customer_id=?");
$stmt->execute([$customer_id]); $vehicles = (int)$stmt->fetchColumn();

$stmt = $conn->prepare("SELECT COUNT(*) FROM service_bookings WHERE customer_id=? AND status IN ('completed','awaiting_rating','rated')");
$stmt->execute([$customer_id]); $completed = (int)$stmt->fetchColumn();

$stmt = $conn->prepare("SELECT COUNT(*) FROM service_bookings WHERE customer_id=? AND status IN ('pending','accepted','on_the_way','arrived','in_progress')");
$stmt->execute([$customer_id]); $active = (int)$stmt->fetchColumn();

$stmt = $conn->prepare("SELECT COALESCE(AVG(rr.rating),0) FROM ratings_reviews rr WHERE rr.customer_id=?");
$stmt->execute([$customer_id]); $avg_given = round((float)$stmt->fetchColumn(),1);
?>

<div class="stats-row fade-up">
    <div class="stat-tile d1">
        <div class="stat-icon-wrap teal"><i class="fas fa-car"></i></div>
        <div>
            <div class="stat-num"><?= $vehicles ?></div>
            <div class="stat-lbl">My Vehicles</div>
        </div>
    </div>
    <div class="stat-tile d2">
        <div class="stat-icon-wrap blue"><i class="fas fa-calendar-check"></i></div>
        <div>
            <div class="stat-num"><?= $completed ?></div>
            <div class="stat-lbl">Services Done</div>
        </div>
    </div>
    <div class="stat-tile d3">
        <div class="stat-icon-wrap amber"><i class="fas fa-bolt"></i></div>
        <div>
            <div class="stat-num"><?= $active ?></div>
            <div class="stat-lbl">Active Bookings</div>
        </div>
    </div>
    <div class="stat-tile d4">
        <div class="stat-icon-wrap violet"><i class="fas fa-star"></i></div>
        <div>
            <div class="stat-num"><?= $avg_given ?: '—' ?></div>
            <div class="stat-lbl">Avg Rating Given</div>
        </div>
    </div>
</div>
