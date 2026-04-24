<?php
// pages/bookings.php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'mechanic') {
    header("Location: ../../auth/login.php");
    exit;
}
require_once __DIR__ . '/../../config/db.php';
include '../includes/header.php';

// Get mechanic_id from session user_id
$mc = $conn->prepare("SELECT id FROM mechanics WHERE user_id = ?");
$mc->execute([$_SESSION['user_id']]);
$mechanic_id = (int)$mc->fetchColumn();

if (!$mechanic_id) {
    echo "<p style='padding:2rem;color:red;'>Mechanic profile not found.</p>";
    include '../includes/footer.php';
    exit;
}

$filter = $_GET['filter'] ?? 'all';

$where  = "sb.mechanic_id = ?";
$params = [$mechanic_id];

if ($filter === 'pending') {
    $where .= " AND sb.status = 'pending'";
} elseif ($filter === 'active') {
    $where .= " AND sb.status IN ('accepted','on_the_way','arrived','in_progress')";
} elseif ($filter === 'completed') {
    $where .= " AND sb.status IN ('completed','awaiting_rating','rated')";
} elseif ($filter === 'cancelled') {
    $where .= " AND sb.status = 'cancelled'";
}

$stmt = $conn->prepare("
    SELECT sb.id, sb.service_type, sb.service_date, sb.status,
           sb.problem_description, sb.created_at,
           sb.customer_id,
           c.full_name AS customer_name, c.phone AS customer_phone,
           cv.brand, cv.model, cv.year, cv.plate_number,
           rr.rating, me.amount
    FROM service_bookings sb
    JOIN customers c ON c.id = sb.customer_id
    LEFT JOIN customer_vehicles cv ON cv.id = sb.vehicle_id
    LEFT JOIN ratings_reviews rr   ON rr.booking_id = sb.id
    LEFT JOIN mechanic_earnings me ON me.booking_id = sb.id
    WHERE $where
    ORDER BY sb.service_date DESC
");
$stmt->execute($params);
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

$status_badge = [
    'pending'         => 'badge-pending',
    'accepted'        => 'badge-accepted',
    'on_the_way'      => 'badge-on_way',
    'arrived'         => 'badge-accepted',
    'in_progress'     => 'badge-progress',
    'completed'       => 'badge-done',
    'awaiting_rating' => 'badge-done',
    'rated'           => 'badge-done',
    'cancelled'       => 'badge-cancelled',
];

// Booking counts per tab
$counts = ['all' => 0, 'pending' => 0, 'active' => 0, 'completed' => 0, 'cancelled' => 0];
$cs = $conn->prepare("
    SELECT
        COUNT(*) AS total,
        SUM(status = 'pending') AS pending,
        SUM(status IN ('accepted','on_the_way','arrived','in_progress')) AS active,
        SUM(status IN ('completed','awaiting_rating','rated')) AS completed,
        SUM(status = 'cancelled') AS cancelled
    FROM service_bookings
    WHERE mechanic_id = ?
");
$cs->execute([$mechanic_id]);
$row = $cs->fetch(PDO::FETCH_ASSOC);
if ($row) {
    $counts = [
        'all'       => $row['total'],
        'pending'   => $row['pending'],
        'active'    => $row['active'],
        'completed' => $row['completed'],
        'cancelled' => $row['cancelled'],
    ];
}
?>

<div class="page-content">
    <div class="card fade-in">
        <div class="card-header">
            <div class="card-title"><i class="fas fa-calendar-check"></i> All Bookings</div>

            <!-- Filter tabs with counts -->
            <div style="display:flex;gap:.5rem;flex-wrap:wrap;">
                <?php foreach ([
                    'all'       => 'All',
                    'pending'   => 'Pending',
                    'active'    => 'Active',
                    'completed' => 'Completed',
                    'cancelled' => 'Cancelled'
                ] as $k => $v):
                    $isActive = $filter === $k;
                    $count    = $counts[$k] ?? 0;
                ?>
                <a href="?filter=<?= $k ?>"
                   style="padding:.3rem .75rem;border-radius:99px;font-size:.78rem;font-weight:600;
                          text-decoration:none;transition:all .2s;display:flex;align-items:center;gap:.35rem;
                          <?= $isActive
                              ? 'background:var(--accent);color:white;'
                              : 'background:var(--bg3);color:var(--text2);border:1px solid var(--border);' ?>">
                    <?= $v ?>
                    <?php if ($count > 0): ?>
                    <span style="background:<?= $isActive ? 'rgba(255,255,255,.3)' : 'var(--accent)' ?>;
                                 color:#fff;
                                 border-radius:99px;padding:0 6px;font-size:.7rem;min-width:18px;text-align:center;">
                        <?= $count ?>
                    </span>
                    <?php endif; ?>
                </a>
                <?php endforeach; ?>
            </div>
        </div>

        <?php if (empty($bookings)): ?>
        <div class="empty-state">
            <div class="empty-icon"><i class="fas fa-calendar-times"></i></div>
            <div class="empty-title">No bookings found</div>
            <div class="empty-sub">Try a different filter.</div>
        </div>
        <?php else: ?>
        <div class="booking-list">
            <?php foreach ($bookings as $b): ?>
            <div class="booking-item" id="booking-<?= $b['id'] ?>">
                <div class="booking-type-icon" style="font-size:1.3rem;">
                    <?= $b['service_type'] === 'Emergency Service' ? '🚨' : '🔧' ?>
                </div>

                <div class="booking-info">
                    <div class="booking-service"><?= htmlspecialchars($b['service_type']) ?></div>
                    <div class="booking-customer">
                        <i class="fas fa-user" style="font-size:.75rem;opacity:.6;"></i>
                        <?= htmlspecialchars($b['customer_name']) ?>
                        <?php if ($b['customer_phone']): ?>
                        <a href="tel:<?= htmlspecialchars($b['customer_phone']) ?>"
                           style="color:var(--accent);font-size:.78rem;margin-left:.4rem;">
                            <i class="fas fa-phone"></i> <?= htmlspecialchars($b['customer_phone']) ?>
                        </a>
                        <?php endif; ?>
                    </div>
                    <div class="booking-meta">
                        <span><i class="fas fa-calendar-alt"></i>
                            <?= $b['service_date'] ? date('M d, Y · g:i A', strtotime($b['service_date'])) : 'No date set' ?>
                        </span>
                        <?php if ($b['brand']): ?>
                        <span><i class="fas fa-car"></i>
                            <?= htmlspecialchars(trim($b['year'].' '.$b['brand'].' '.$b['model'])) ?>
                            <?= $b['plate_number'] ? '('.$b['plate_number'].')' : '' ?>
                        </span>
                        <?php endif; ?>
                        <?php if ($b['rating']): ?>
                        <span style="color:#fbbf24;">★ <?= $b['rating'] ?>/5</span>
                        <?php endif; ?>
                    </div>
                    <?php if ($b['problem_description']): ?>
                    <div style="font-size:.78rem;color:var(--text3);margin-top:.3rem;font-style:italic;">
                        "<?= htmlspecialchars(substr($b['problem_description'], 0, 100)) ?><?= strlen($b['problem_description']) > 100 ? '…' : '' ?>"
                    </div>
                    <?php endif; ?>
                </div>

                <div style="text-align:right;flex-shrink:0;">
                    <span class="badge <?= $status_badge[$b['status']] ?? 'badge-pending' ?>"
                          style="margin-bottom:.5rem;display:inline-block;" id="badge-<?= $b['id'] ?>">
                        <?= ucwords(str_replace('_', ' ', $b['status'])) ?>
                    </span>
                    <?php if ($b['amount']): ?>
                    <div style="font-weight:700;color:var(--accent);font-size:.9rem;">
                        $<?= number_format($b['amount'], 2) ?>
                    </div>
                    <?php endif; ?>

                    <!-- Action buttons -->
                    <div style="margin-top:.5rem;display:flex;gap:.35rem;justify-content:flex-end;flex-wrap:wrap;"
                         id="actions-<?= $b['id'] ?>">

                        <!-- Message button — always visible if customer is assigned -->
                        <?php if ($b['customer_id']): ?>
                        <a href="messages.php?customer_id=<?= (int)$b['customer_id'] ?>&booking_id=<?= (int)$b['id'] ?>"
                           class="btn btn-sm"
                           style="background:var(--accent);color:#fff;display:inline-flex;align-items:center;gap:.35rem;text-decoration:none;">
                            <i class="fas fa-comment-dots"></i> Message
                        </a>
                        <?php endif; ?>

                        <?php if ($b['status'] === 'pending'): ?>
                            <button class="btn btn-success btn-sm" onclick="updateBookingStatus(<?= $b['id'] ?>, 'accepted')">
                                <i class="fas fa-check"></i> Accept
                            </button>
                            <button class="btn btn-danger btn-sm" onclick="updateBookingStatus(<?= $b['id'] ?>, 'cancelled')">
                                <i class="fas fa-times"></i> Decline
                            </button>
                        <?php elseif ($b['status'] === 'accepted'): ?>
                            <button class="btn btn-blue btn-sm" onclick="updateBookingStatus(<?= $b['id'] ?>, 'on_the_way')">
                                <i class="fas fa-route"></i> On The Way
                            </button>
                        <?php elseif ($b['status'] === 'on_the_way'): ?>
                            <button class="btn btn-blue btn-sm" onclick="updateBookingStatus(<?= $b['id'] ?>, 'arrived')">
                                <i class="fas fa-map-marker-alt"></i> Arrived
                            </button>
                        <?php elseif ($b['status'] === 'arrived'): ?>
                            <button class="btn btn-primary btn-sm" onclick="updateBookingStatus(<?= $b['id'] ?>, 'in_progress')">
                                <i class="fas fa-play"></i> Start
                            </button>
                        <?php elseif ($b['status'] === 'in_progress'): ?>
                            <button class="btn btn-success btn-sm" onclick="updateBookingStatus(<?= $b['id'] ?>, 'completed')">
                                <i class="fas fa-flag-checkered"></i> Complete
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
function updateBookingStatus(bookingId, newStatus) {
    const labels = {
        accepted:    'Accept',
        cancelled:   'Decline',
        on_the_way:  'mark as On The Way',
        arrived:     'mark as Arrived',
        in_progress: 'start',
        completed:   'complete',
    };
    if (!confirm(`Are you sure you want to ${labels[newStatus] ?? newStatus} this booking?`)) return;

    document.querySelectorAll(`#actions-${bookingId} button`).forEach(b => b.disabled = true);

    fetch('../../ajax/update_booking_status.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ booking_id: bookingId, status: newStatus })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Error: ' + (data.message ?? 'Could not update status.'));
            document.querySelectorAll(`#actions-${bookingId} button`).forEach(b => b.disabled = false);
        }
    })
    .catch(() => {
        alert('Network error. Please try again.');
        document.querySelectorAll(`#actions-${bookingId} button`).forEach(b => b.disabled = false);
    });
}
</script>

<?php
echo '<script>
document.getElementById("page-title").textContent = "Bookings";
document.getElementById("page-sub").textContent = "Manage your service requests";
</script>';
include '../includes/footer.php';
?>