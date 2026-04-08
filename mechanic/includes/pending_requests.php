<?php
// includes/pending_requests.php
// Shows incoming booking requests awaiting mechanic acceptance.

$stmt = $conn->prepare("
    SELECT sb.id, sb.service_type, sb.service_date, sb.problem_description,
           sb.status, sb.created_at,
           c.full_name AS customer_name, c.phone AS customer_phone,
           cv.brand, cv.model, cv.year, cv.plate_number, cv.vehicle_type
    FROM service_bookings sb
    JOIN customers c ON c.id = sb.customer_id
    LEFT JOIN customer_vehicles cv ON cv.id = sb.vehicle_id
    WHERE sb.mechanic_id = ? AND sb.status = 'pending'
    ORDER BY sb.created_at DESC
    LIMIT 10
");
$stmt->execute([$mechanic_id]);
$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);

$service_icons = [
    'Oil Change'      => '🛢️',
    'Brake Service'   => '🔴',
    'Battery'         => '🔋',
    'Tire Service'    => '⚫',
    'Engine Repair'   => '⚙️',
    'General Checkup' => '🔍',
    'Emergency Service' => '🚨',
    'General Maintenance' => '🔧',
];
?>

<div class="card fade-in">
    <div class="card-header">
        <div class="card-title">
            <i class="fas fa-inbox"></i>
            Incoming Requests
            <?php if (count($requests)): ?>
                <span class="badge badge-pending" style="margin-left:.25rem;"><?= count($requests) ?></span>
            <?php endif; ?>
        </div>
        <a href="pages/bookings.php" class="card-action">View All →</a>
    </div>

    <?php if (empty($requests)): ?>
    <div class="empty-state">
        <div class="empty-icon"><i class="fas fa-inbox"></i></div>
        <div class="empty-title">No Pending Requests</div>
        <div class="empty-sub">New booking requests will appear here.</div>
    </div>
    <?php else: ?>
    <div class="booking-list">
        <?php foreach ($requests as $r): ?>
        <?php $icon = $service_icons[$r['service_type']] ?? '🔧'; ?>
        <div class="booking-item">
            <div class="booking-type-icon"><?= $icon ?></div>

            <div class="booking-info">
                <div class="booking-service"><?= htmlspecialchars($r['service_type']) ?></div>
                <div class="booking-customer">
                    <i class="fas fa-user" style="font-size:.7rem;color:var(--text3);"></i>
                    <?= htmlspecialchars($r['customer_name']) ?>
                    <?php if ($r['customer_phone']): ?>
                        · <?= htmlspecialchars($r['customer_phone']) ?>
                    <?php endif; ?>
                </div>
                <div class="booking-meta">
                    <span><i class="fas fa-calendar-alt"></i> <?= date('M d, Y', strtotime($r['service_date'])) ?></span>
                    <?php if ($r['brand']): ?>
                    <span><i class="fas fa-car"></i>
                        <?= htmlspecialchars(trim($r['brand'].' '.$r['model'])) ?>
                    </span>
                    <?php endif; ?>
                    <span><i class="fas fa-clock"></i> <?= date('h:i A', strtotime($r['created_at'])) ?></span>
                </div>
            </div>

            <div class="booking-actions">
                <button class="btn btn-success btn-sm"
                        onclick="updateBookingStatus(<?= $r['id'] ?>, 'accepted')">
                    <i class="fas fa-check"></i> Accept
                </button>
                <button class="btn btn-danger btn-sm"
                        onclick="updateBookingStatus(<?= $r['id'] ?>, 'cancelled')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>
