<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') { header("Location: ../../auth/login.php"); exit; }
require_once __DIR__ . '/../../config/db.php';
include '../includes/header.php';

$filter = $_GET['filter'] ?? 'active';
$where  = "sb.customer_id = ?";
$params = [$customer_id];

if ($filter === 'active') {
    $where .= " AND sb.status IN ('pending','accepted','on_the_way','arrived','in_progress')";
} elseif ($filter === 'completed') {
    $where .= " AND sb.status IN ('completed','awaiting_rating','rated')";
} elseif ($filter === 'cancelled') {
    $where .= " AND sb.status = 'cancelled'";
}

$stmt = $conn->prepare("
    SELECT sb.*, m.full_name AS mechanic_name, m.phone AS mechanic_phone,
           m.user_id AS mechanic_user_id,
           cv.brand, cv.model, cv.year, cv.plate_number,
           rr.rating, me.amount
    FROM service_bookings sb
    LEFT JOIN mechanics m ON m.id = sb.mechanic_id
    LEFT JOIN customer_vehicles cv ON cv.id = sb.vehicle_id
    LEFT JOIN ratings_reviews rr ON rr.booking_id = sb.id
    LEFT JOIN mechanic_earnings me ON me.booking_id = sb.id
    WHERE $where ORDER BY sb.service_date DESC
");
$stmt->execute($params);
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

$badge_map = [
    'pending'=>'b-pending','accepted'=>'b-accepted','on_the_way'=>'b-on_way',
    'arrived'=>'b-accepted','in_progress'=>'b-progress',
    'completed'=>'b-done','awaiting_rating'=>'b-rating','rated'=>'b-done','cancelled'=>'b-cancelled',
];
$label_map = [
    'pending'=>'Pending','accepted'=>'Accepted','on_the_way'=>'On The Way',
    'arrived'=>'Arrived','in_progress'=>'In Progress','completed'=>'Completed',
    'awaiting_rating'=>'Rate Service','rated'=>'Completed','cancelled'=>'Cancelled',
];
?>
<div class="main">
    <div class="card fade-up">
        <div class="card-head">
            <div class="card-title"><i class="fas fa-calendar-check"></i> My Bookings</div>
            <div style="display:flex;gap:.5rem;flex-wrap:wrap;align-items:center;">
                <a href="../booking/booking.php" class="btn btn-teal btn-sm">New Booking</a>
                <?php foreach (['active'=>'Active','completed'=>'Completed','cancelled'=>'Cancelled',''=>'All'] as $k=>$v): ?>
                <a href="?filter=<?= $k ?>" style="padding:.3rem .75rem;border-radius:99px;font-size:.775rem;font-weight:600;
                   text-decoration:none;transition:all .2s;
                   <?= $filter===$k ? 'background:var(--teal);color:white;' : 'background:var(--surface2);color:var(--text3);border:1px solid var(--border);' ?>">
                    <?= $v ?>
                </a>
                <?php endforeach; ?>
            </div>
        </div>

        <?php if (empty($bookings)): ?>
        <div class="empty">
            <div class="empty-emoji">📅</div>
            <div class="empty-title">No bookings found</div>
            <div class="empty-sub">Try a different filter or book a new service.</div>
            <a href="../booking/booking.php" class="btn btn-teal" style="margin-top:1rem;">Book New Service</a>
        </div>
        <?php else: ?>
            <?php foreach ($bookings as $b):
                $needsRating = in_array($b['status'], ['awaiting_rating']) || ($b['status']==='completed' && !$b['rating']);
            ?>
            <div class="booking-item">
                <div class="booking-info">
                    <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:.3rem;">
                        <div class="booking-sname"><?= htmlspecialchars($b['service_type']) ?></div>
                        <span class="badge <?= $badge_map[$b['status']] ?? 'b-pending' ?>">
                            <?= $label_map[$b['status']] ?? ucfirst($b['status']) ?>
                        </span>
                    </div>
                    <div class="booking-mech">
                        <?= $b['mechanic_name'] ? 'Mechanic: '.htmlspecialchars($b['mechanic_name']) : 'Awaiting assignment' ?>
                        <?php if ($b['mechanic_phone']): ?> · <?= htmlspecialchars($b['mechanic_phone']) ?><?php endif; ?>
                    </div>
                    <div class="booking-chips" style="margin-top:.4rem;">
                        <span class="booking-chip"><i class="fas fa-calendar-alt"></i> <?= date('M d, Y', strtotime($b['service_date'])) ?></span>
                        <?php if ($b['brand']): ?>
                        <span class="booking-chip"><i class="fas fa-car"></i> <?= htmlspecialchars($b['brand'].' '.$b['model']) ?></span>
                        <?php endif; ?>
                        <?php if ($b['amount']): ?>
                        <span class="booking-chip" style="color:var(--teal);font-weight:600;">
                            $<?= number_format($b['amount'],2) ?>
                        </span>
                        <?php endif; ?>
                    </div>
                    <?php if ($b['problem_description']): ?>
                    <div style="font-size:.78rem;color:var(--text3);margin-top:.35rem;font-style:italic;">
                        "<?= htmlspecialchars(substr($b['problem_description'],0,100)) ?>..."
                    </div>
                    <?php endif; ?>
                </div>

                <div style="flex-shrink:0;display:flex;flex-direction:column;align-items:flex-end;gap:.5rem;">
                    <?php if ($b['rating']): ?>
                        <span class="stars"><?= str_repeat('★',(int)$b['rating']) ?><?= str_repeat('☆',5-(int)$b['rating']) ?></span>
                    <?php elseif ($needsRating): ?>
                        <button class="btn btn-amber btn-sm"
                                onclick="openRatingModal(<?= $b['id'] ?>, <?= (int)$b['mechanic_id'] ?>, '<?= htmlspecialchars($b['service_type'],ENT_QUOTES) ?>')">
                            <i class="fas fa-star"></i> Rate Now
                        </button>
                    <?php endif; ?>

                    <?php if ($b['mechanic_id']): ?>
                        <a href="messages.php?mechanic_id=<?= (int)$b['mechanic_id'] ?>&booking_id=<?= (int)$b['id'] ?>"
                           class="btn btn-sm"
                           style="background:var(--teal);color:#fff;display:inline-flex;align-items:center;gap:.35rem;text-decoration:none;">
                            <i class="fas fa-comment-dots"></i> Message
                        </a>
                    <?php endif; ?>

                    <?php if (in_array($b['status'], ['pending', 'accepted'])): ?>
                        <button class="btn btn-danger btn-sm"
                                onclick="openCancelModal(<?= $b['id'] ?>, '<?= htmlspecialchars($b['service_type'], ENT_QUOTES) ?>')">
                            <i class="fas fa-times-circle"></i> Cancel
                        </button>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Cancel Modal -->
    <div id="cancelModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:9999;align-items:center;justify-content:center;">
        <div style="background:var(--surface1);border-radius:16px;padding:2rem;max-width:420px;width:90%;box-shadow:0 20px 60px rgba(0,0,0,.3);">
            <div style="font-size:1.1rem;font-weight:700;margin-bottom:.5rem;color:var(--text1);">
                <i class="fas fa-exclamation-triangle" style="color:#f59e0b;"></i> Cancel Booking
            </div>
            <div style="font-size:.875rem;color:var(--text3);margin-bottom:1.25rem;">
                Are you sure you want to cancel <strong id="cancelServiceName"></strong>? This cannot be undone.
            </div>
            <div style="margin-bottom:1rem;">
                <label style="font-size:.8rem;font-weight:600;color:var(--text2);display:block;margin-bottom:.4rem;">
                    Reason for cancellation (optional)
                </label>
                <textarea id="cancelReason" rows="3"
                    style="width:100%;padding:.6rem .8rem;border-radius:8px;border:1px solid var(--border);
                        background:var(--surface2);color:var(--text1);font-size:.85rem;resize:vertical;box-sizing:border-box;"
                    placeholder="e.g. Change of plans, found another mechanic..."></textarea>
            </div>
            <div style="display:flex;gap:.75rem;justify-content:flex-end;">
                <button onclick="closeCancelModal()"
                    style="padding:.5rem 1.2rem;border-radius:8px;border:1px solid var(--border);
                        background:var(--surface2);color:var(--text2);font-size:.85rem;cursor:pointer;font-weight:600;">
                    Go Back
                </button>
                <button onclick="submitCancel()"
                    style="padding:.5rem 1.2rem;border-radius:8px;border:none;
                        background:#ef4444;color:white;font-size:.85rem;cursor:pointer;font-weight:600;">
                    <i class="fas fa-times-circle"></i> Confirm Cancel
                </button>
            </div>
        </div>
    </div>
</div>

<script>
let cancelBookingId = null;

function openCancelModal(bookingId, serviceName) {
    cancelBookingId = bookingId;
    document.getElementById('cancelServiceName').textContent = serviceName;
    document.getElementById('cancelReason').value = '';
    document.getElementById('cancelModal').style.display = 'flex';
}

function closeCancelModal() {
    cancelBookingId = null;
    document.getElementById('cancelModal').style.display = 'none';
}

async function submitCancel() {
    if (!cancelBookingId) return;

    const reason = document.getElementById('cancelReason').value.trim();

    const res = await fetch('cancel_booking.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ booking_id: cancelBookingId, reason: reason })
    });

    const data = await res.json();
    if (data.success) {
        closeCancelModal();
        location.reload();
    } else {
        alert(data.message || 'Failed to cancel booking.');
    }
}

// Close modal on backdrop click
document.getElementById('cancelModal').addEventListener('click', function(e) {
    if (e.target === this) closeCancelModal();
});

document.querySelector('.topbar-greeting').innerHTML =
    'My Bookings <span style="font-size:.85rem;color:var(--text3);font-family:Outfit,sans-serif;font-weight:400;">— manage your service requests</span>';
document.querySelector('.topbar-date').style.display = 'none';
</script>

<?php include '../includes/footer.php'; ?>