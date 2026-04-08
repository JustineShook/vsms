<?php
// includes/earnings_summary.php

// Today's earnings
$stmt = $conn->prepare("
    SELECT COALESCE(SUM(me.amount), 0)
    FROM mechanic_earnings me
    JOIN service_bookings sb ON sb.id = me.booking_id
    WHERE me.mechanic_id = ?
      AND DATE(sb.service_date) = CURDATE()
");
$stmt->execute([$mechanic_id]);
$today_earn = (float) $stmt->fetchColumn();

// This month's earnings
$stmt = $conn->prepare("
    SELECT COALESCE(SUM(me.amount), 0)
    FROM mechanic_earnings me
    JOIN service_bookings sb ON sb.id = me.booking_id
    WHERE me.mechanic_id = ?
      AND MONTH(sb.service_date) = MONTH(CURDATE())
      AND YEAR(sb.service_date)  = YEAR(CURDATE())
");
$stmt->execute([$mechanic_id]);
$month_earn = (float) $stmt->fetchColumn();

// Total all time
$stmt = $conn->prepare("SELECT COALESCE(SUM(amount), 0) FROM mechanic_earnings WHERE mechanic_id = ?");
$stmt->execute([$mechanic_id]);
$total_earn = (float) $stmt->fetchColumn();
?>

<div class="card fade-in">
    <div class="card-header">
        <div class="card-title">
            <i class="fas fa-wallet"></i> Earnings
        </div>
        <a href="pages/earnings.php" class="card-action">Details →</a>
    </div>

    <div class="earnings-summary">
        <div class="earn-stat">
            <div class="earn-value">$<?= number_format($today_earn, 2) ?></div>
            <div class="earn-label">Today</div>
        </div>
        <div class="earn-stat">
            <div class="earn-value">$<?= number_format($month_earn, 2) ?></div>
            <div class="earn-label">This Month</div>
        </div>
        <div class="earn-stat">
            <div class="earn-value">$<?= number_format($total_earn, 2) ?></div>
            <div class="earn-label">All Time</div>
        </div>
    </div>
</div>
