<?php
// includes/active_bookings.php

$stmt = $conn->prepare("
    SELECT sb.id, sb.service_type, sb.status, sb.service_date,
           m.full_name AS mechanic_name, m.phone AS mechanic_phone,
           m.profile_photo AS mechanic_photo,
           cv.brand, cv.model, cv.year
    FROM service_bookings sb
    LEFT JOIN mechanics m ON m.id = sb.mechanic_id
    LEFT JOIN customer_vehicles cv ON cv.id = sb.vehicle_id
    WHERE sb.customer_id = ?
      AND sb.status IN ('pending','accepted','on_the_way','arrived','in_progress')
    ORDER BY sb.service_date ASC
    LIMIT 5
");
$stmt->execute([$customer_id]);
$actives = $stmt->fetchAll(PDO::FETCH_ASSOC);

$status_cfg = [
    'pending'     => ['icon' => '⏳', 'cls' => 'bsc-pending',   'badge' => 'b-pending',  'label' => 'Pending'],
    'accepted'    => ['icon' => '✅', 'cls' => 'bsc-active',    'badge' => 'b-accepted', 'label' => 'Accepted'],
    'on_the_way'  => ['icon' => '🚗', 'cls' => 'bsc-active',    'badge' => 'b-on_way',   'label' => 'On The Way'],
    'arrived'     => ['icon' => '📍', 'cls' => 'bsc-active',    'badge' => 'b-accepted', 'label' => 'Arrived'],
    'in_progress' => ['icon' => '🔧', 'cls' => 'bsc-active',    'badge' => 'b-progress', 'label' => 'In Progress'],
];
?>

<div class="card fade-up d2">
    <div class="card-head">
        <div class="card-title">
            <i class="fas fa-bolt"></i> Active Bookings
            <?php if (count($actives)): ?>
                <span class="badge b-pending" style="margin-left:.25rem;"><?= count($actives) ?></span>
            <?php endif; ?>
        </div>
        <a href="pages/bookings.php" class="card-link">View all <i class="fas fa-arrow-right"></i></a>
    </div>

    <?php if (empty($actives)): ?>
    <div class="empty">
        <div class="empty-emoji">📋</div>
        <div class="empty-title">No active bookings</div>
        <div class="empty-sub">Book a service to get started.</div>
    </div>
    <?php else: ?>
        <?php foreach ($actives as $b):
            $cfg = $status_cfg[$b['status']] ?? ['icon'=>'•','cls'=>'bsc-pending','badge'=>'b-pending','label'=>ucfirst($b['status'])];
        ?>
        <div class="booking-item">
            <div class="booking-status-circle <?= $cfg['cls'] ?>"><?= $cfg['icon'] ?></div>

            <div class="booking-info">
                <div class="booking-sname"><?= htmlspecialchars($b['service_type']) ?></div>
                <div class="booking-mech">
                    <?= $b['mechanic_name'] ? 'with '.htmlspecialchars($b['mechanic_name']) : 'Awaiting mechanic' ?>
                </div>
                <div class="booking-chips">
                    <span class="booking-chip"><i class="fas fa-calendar-alt"></i> <?= date('M d, Y', strtotime($b['service_date'])) ?></span>
                    <?php if ($b['brand']): ?>
                    <span class="booking-chip"><i class="fas fa-car"></i> <?= htmlspecialchars($b['brand'].' '.$b['model']) ?></span>
                    <?php endif; ?>
                </div>
            </div>

            <span class="badge <?= $cfg['badge'] ?>"><?= $cfg['label'] ?></span>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
