<?php
// includes/recent_history.php

$stmt = $conn->prepare("
    SELECT sb.id, sb.service_type, sb.service_date, sb.status,
           m.full_name AS mechanic_name,
           cv.brand, cv.model,
           rr.rating,
           me.amount
    FROM service_bookings sb
    LEFT JOIN mechanics m ON m.id = sb.mechanic_id
    LEFT JOIN customer_vehicles cv ON cv.id = sb.vehicle_id
    LEFT JOIN ratings_reviews rr ON rr.booking_id = sb.id
    LEFT JOIN mechanic_earnings me ON me.booking_id = sb.id
    WHERE sb.customer_id = ?
      AND sb.status IN ('completed','awaiting_rating','rated')
    ORDER BY sb.service_date DESC
    LIMIT 5
");
$stmt->execute([$customer_id]);
$history = $stmt->fetchAll(PDO::FETCH_ASSOC);

$svc_emoji = [
    'Oil Change' => '🛢️', 'Brake Service' => '🔴',
    'Battery' => '🔋', 'Tire Service' => '⚫',
    'Engine Repair' => '⚙️', 'General Checkup' => '🔍',
    'Emergency Service' => '🚨', 'AC Service' => '❄️',
    'Transmission Repair' => '⚙️', 'General Maintenance' => '🔧',
];
?>

<div class="card fade-up d4">
    <div class="card-head">
        <div class="card-title"><i class="fas fa-history"></i> Recent History</div>
        <a href="pages/history.php" class="card-link">See all <i class="fas fa-arrow-right"></i></a>
    </div>

    <?php if (empty($history)): ?>
    <div class="empty">
        <div class="empty-emoji">📜</div>
        <div class="empty-title">No service history yet</div>
        <div class="empty-sub">Completed services will show here.</div>
    </div>
    <?php else: ?>
        <?php foreach ($history as $h):
            $needsRating = ($h['status'] === 'awaiting_rating' || ($h['status'] === 'completed' && !$h['rating']));
            $emoji = $svc_emoji[$h['service_type']] ?? '🔧';
            $bg    = $h['rating'] ? '#dcfce7' : ($needsRating ? '#fef3c7' : '#f0faf9');
        ?>
        <div class="history-row">
            <div class="history-icon" style="background:<?= $bg ?>;"><?= $emoji ?></div>

            <div class="history-info">
                <div class="history-service"><?= htmlspecialchars($h['service_type']) ?></div>
                <div class="history-sub">
                    <?= $h['mechanic_name'] ? 'by '.htmlspecialchars($h['mechanic_name']) : 'No mechanic' ?>
                    · <?= date('M d, Y', strtotime($h['service_date'])) ?>
                    <?php if ($h['brand']): ?>
                        · <?= htmlspecialchars($h['brand'].' '.$h['model']) ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="history-right">
                <?php if ($h['amount']): ?>
                    <div class="history-amount">$<?= number_format($h['amount'],2) ?></div>
                <?php endif; ?>

                <?php if ($h['rating']): ?>
                    <div class="stars">
                        <?= str_repeat('★',(int)$h['rating']) ?><?= str_repeat('☆',5-(int)$h['rating']) ?>
                    </div>
                <?php elseif ($needsRating): ?>
                    <button class="btn btn-amber btn-sm"
                            onclick="openRatingModal(<?= $h['id'] ?>, <?= (int)($h['mechanic_id'] ?? 0) ?>, '<?= htmlspecialchars($h['service_type'],ENT_QUOTES) ?>')">
                        <i class="fas fa-star"></i> Rate
                    </button>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
