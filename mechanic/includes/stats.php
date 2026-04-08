<?php
// includes/stats.php
// Renders the 4-card stats grid for the mechanic dashboard.
// Expects: $mechanic_id (int), $conn (PDO)

// Total completed jobs
$stmt = $conn->prepare("
    SELECT COUNT(*) FROM service_bookings
    WHERE mechanic_id = ? AND status IN ('completed','awaiting_rating','rated')
");
$stmt->execute([$mechanic_id]);
$total_jobs = (int) $stmt->fetchColumn();

// Active / in-progress jobs right now
$stmt = $conn->prepare("
    SELECT COUNT(*) FROM service_bookings
    WHERE mechanic_id = ? AND status IN ('accepted','on_the_way','arrived','in_progress')
");
$stmt->execute([$mechanic_id]);
$active_jobs = (int) $stmt->fetchColumn();

// Pending requests waiting for acceptance
$stmt = $conn->prepare("
    SELECT COUNT(*) FROM service_bookings
    WHERE mechanic_id = ? AND status = 'pending'
");
$stmt->execute([$mechanic_id]);
$pending_jobs = (int) $stmt->fetchColumn();

// Total earnings
$stmt = $conn->prepare("
    SELECT COALESCE(SUM(amount), 0) FROM mechanic_earnings
    WHERE mechanic_id = ?
");
$stmt->execute([$mechanic_id]);
$total_earnings = (float) $stmt->fetchColumn();

// Average rating
$stmt = $conn->prepare("
    SELECT COALESCE(AVG(rating), 0), COUNT(*) FROM ratings_reviews
    WHERE mechanic_id = ?
");
$stmt->execute([$mechanic_id]);
[$avg_rating, $review_count] = $stmt->fetch(PDO::FETCH_NUM);
$avg_rating = round((float) $avg_rating, 1);
?>

<div class="stats-grid fade-in">

    <div class="stat-card orange delay-1">
        <div class="stat-top">
            <div class="stat-icon orange"><i class="fas fa-tools"></i></div>
            <span class="stat-trend neu">All time</span>
        </div>
        <div class="stat-value"><?= $total_jobs ?></div>
        <div class="stat-label">Jobs Completed</div>
    </div>

    <div class="stat-card green delay-2">
        <div class="stat-top">
            <div class="stat-icon green"><i class="fas fa-bolt"></i></div>
            <span class="stat-trend <?= $active_jobs > 0 ? 'up' : 'neu' ?>">
                <?= $active_jobs > 0 ? 'Active' : 'Idle' ?>
            </span>
        </div>
        <div class="stat-value"><?= $active_jobs ?></div>
        <div class="stat-label">Active Jobs</div>
    </div>

    <div class="stat-card blue delay-3">
        <div class="stat-top">
            <div class="stat-icon blue"><i class="fas fa-clock"></i></div>
            <?php if ($pending_jobs > 0): ?>
                <span class="stat-trend up">New!</span>
            <?php else: ?>
                <span class="stat-trend neu">None</span>
            <?php endif; ?>
        </div>
        <div class="stat-value"><?= $pending_jobs ?></div>
        <div class="stat-label">Pending Requests</div>
    </div>

    <div class="stat-card purple delay-4">
        <div class="stat-top">
            <div class="stat-icon purple"><i class="fas fa-star"></i></div>
            <span class="stat-trend neu"><?= $review_count ?> reviews</span>
        </div>
        <div class="stat-value"><?= $avg_rating > 0 ? $avg_rating : '—' ?></div>
        <div class="stat-label">Avg Rating</div>
    </div>

</div>
