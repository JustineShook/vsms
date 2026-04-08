<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') { header("Location: ../../auth/login.php"); exit; }
require_once __DIR__ . '/../../config/db.php';
include '../includes/header.php';

$stmt = $conn->prepare("
    SELECT sb.id, sb.service_type, sb.service_date, sb.status,
           sb.problem_description, sb.mechanic_id,
           m.full_name AS mechanic_name,
           cv.brand, cv.model, cv.year,
           rr.rating, rr.review_text,
           me.amount
    FROM service_bookings sb
    LEFT JOIN mechanics m ON m.id = sb.mechanic_id
    LEFT JOIN customer_vehicles cv ON cv.id = sb.vehicle_id
    LEFT JOIN ratings_reviews rr ON rr.booking_id = sb.id
    LEFT JOIN mechanic_earnings me ON me.booking_id = sb.id
    WHERE sb.customer_id = ?
      AND sb.status IN ('completed','awaiting_rating','rated')
    ORDER BY sb.service_date DESC
");
$stmt->execute([$customer_id]);
$history = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total_spent = array_sum(array_column($history, 'amount'));
$svc_emoji = [
    'Oil Change'=>'🛢️','Brake Service'=>'🔴','Battery'=>'🔋','Tire Service'=>'⚫',
    'Engine Repair'=>'⚙️','General Checkup'=>'🔍','Emergency Service'=>'🚨',
    'AC Service'=>'❄️','Transmission Repair'=>'⚙️','General Maintenance'=>'🔧',
];
?>
<div class="main">
    <!-- Summary -->
    <div class="stats-row fade-up" style="margin-bottom:1.5rem;">
        <div class="stat-tile d1">
            <div class="stat-icon-wrap teal"><i class="fas fa-list-check"></i></div>
            <div><div class="stat-num"><?= count($history) ?></div><div class="stat-lbl">Total Services</div></div>
        </div>
        <div class="stat-tile d2">
            <div class="stat-icon-wrap blue"><i class="fas fa-dollar-sign"></i></div>
            <div><div class="stat-num">$<?= number_format($total_spent,0) ?></div><div class="stat-lbl">Total Spent</div></div>
        </div>
        <div class="stat-tile d3">
            <div class="stat-icon-wrap amber"><i class="fas fa-star"></i></div>
            <?php $rated = array_filter($history, fn($h) => $h['rating']); ?>
            <div><div class="stat-num"><?= count($rated) ?></div><div class="stat-lbl">Services Rated</div></div>
        </div>
        <div class="stat-tile d4">
            <div class="stat-icon-wrap violet"><i class="fas fa-calendar"></i></div>
            <?php $this_year = array_filter($history, fn($h) => date('Y', strtotime($h['service_date'])) == date('Y')); ?>
            <div><div class="stat-num"><?= count($this_year) ?></div><div class="stat-lbl">This Year</div></div>
        </div>
    </div>

    <div class="card fade-up d2">
        <div class="card-head">
            <div class="card-title"><i class="fas fa-history"></i> Service History</div>
        </div>

        <?php if (empty($history)): ?>
        <div class="empty">
            <div class="empty-emoji">📜</div>
            <div class="empty-title">No history yet</div>
            <div class="empty-sub">Your completed services will appear here.</div>
        </div>
        <?php else: ?>
            <?php foreach ($history as $h):
                $needsRating = ($h['status']==='awaiting_rating' || ($h['status']==='completed' && !$h['rating']));
                $emoji = $svc_emoji[$h['service_type']] ?? '🔧';
            ?>
            <div class="history-row">
                <div class="history-icon" style="background:<?= $h['rating'] ? '#dcfce7' : ($needsRating ? '#fef3c7' : '#f0faf9') ?>;">
                    <?= $emoji ?>
                </div>

                <div class="history-info">
                    <div class="history-service"><?= htmlspecialchars($h['service_type']) ?></div>
                    <div class="history-sub">
                        <?= $h['mechanic_name'] ? 'by '.htmlspecialchars($h['mechanic_name']) : '—' ?>
                        · <?= date('M d, Y', strtotime($h['service_date'])) ?>
                        <?php if ($h['brand']): ?>· <?= htmlspecialchars($h['brand'].' '.$h['model']) ?><?php endif; ?>
                    </div>
                    <?php if ($h['review_text']): ?>
                    <div style="font-size:.76rem;color:var(--text3);margin-top:.2rem;font-style:italic;">
                        "<?= htmlspecialchars($h['review_text']) ?>"
                    </div>
                    <?php endif; ?>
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
                            onclick="openRatingModal(<?= $h['id'] ?>, <?= (int)$h['mechanic_id'] ?>, '<?= htmlspecialchars($h['service_type'],ENT_QUOTES) ?>')">
                        <i class="fas fa-star"></i> Rate
                    </button>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
