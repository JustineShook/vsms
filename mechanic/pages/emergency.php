<?php
// pages/emergency.php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'mechanic') {
    header("Location: ../../auth/login.php");
    exit;
}
require_once __DIR__ . '/../../config/db.php';
include '../includes/header.php';

// Fetch emergency requests near the mechanic (all pending ones for now)
$stmt = $conn->prepare("
    SELECT cer.id, cer.latitude, cer.longitude, cer.issue_description,
           cer.status, cer.created_at, cer.assigned_mechanic_id,
           c.full_name AS customer_name, c.phone AS customer_phone,
           cv.vehicle_type, cv.brand, cv.model, cv.plate_number
    FROM customer_emergency_requests cer
    JOIN customers c ON c.id = cer.customer_id
    LEFT JOIN customer_vehicles cv ON cv.customer_id = c.id
    WHERE cer.status = 'pending'
       OR (cer.assigned_mechanic_id = ? AND cer.status IN ('assigned', 'cancelled', 'completed'))
    GROUP BY cer.id
    ORDER BY cer.created_at DESC
    LIMIT 20
");
$stmt->execute([$mechanic_id]);
$emergencies = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

    <div class="page-content">

        <!-- Map -->
        <div class="card fade-in" style="margin-bottom:1.5rem;">
            <div class="card-header">
                <div class="card-title"><i class="fas fa-map-marked-alt"></i> Emergency Map</div>
                <span class="badge badge-pending"><?= count($emergencies) ?> request<?= count($emergencies) != 1 ? 's' : '' ?></span>
            </div>
            <div id="emergencyMap" style="height:380px;border-radius:0 0 var(--radius) var(--radius);border:none;"></div>
        </div>

        <!-- Emergency List -->
        <div class="card fade-in">
            <div class="card-header">
                <div class="card-title"><i class="fas fa-ambulance"></i> Emergency Requests</div>
            </div>

            <?php if (empty($emergencies)): ?>
            <div class="empty-state">
                <div class="empty-icon">🚨</div>
                <div class="empty-title">No Active Emergencies</div>
                <div class="empty-sub">Emergency requests from customers will appear here.</div>
            </div>
            <?php else: ?>
            <div class="booking-list">
                <?php foreach ($emergencies as $e):
                    $isPending    = $e['status'] === 'pending';
                    $isCancelled  = $e['status'] === 'cancelled';
                    $isMine       = (int)$e['assigned_mechanic_id'] === $mechanic_id;
                ?>
                <div class="booking-item" id="emergency-<?= $e['id'] ?>">

                    <div class="booking-type-icon" style="background:rgba(239,68,68,.12);color:var(--red);font-size:1.3rem;">🚨</div>

                    <div class="booking-info">
                        <div class="booking-service" style="color:var(--red);">Emergency Assistance</div>
                        <div class="booking-customer"><?= htmlspecialchars($e['customer_name']) ?>
                            <?php if ($e['customer_phone']): ?>
                                · <a href="tel:<?= htmlspecialchars($e['customer_phone']) ?>"
                                    style="color:var(--accent);text-decoration:none;">
                                    <?= htmlspecialchars($e['customer_phone']) ?>
                                  </a>
                            <?php endif; ?>
                        </div>
                        <div class="booking-meta">
                            <span><i class="fas fa-clock"></i> <?= date('M d, Y h:i A', strtotime($e['created_at'])) ?></span>
                            <span><i class="fas fa-map-marker-alt"></i> <?= $e['latitude'] ?>, <?= $e['longitude'] ?></span>
                        </div>
                        <div style="font-size:.8rem;color:var(--text2);margin-top:.3rem;">
                            <?= htmlspecialchars($e['issue_description']) ?>
                        </div>
                        <?php if ($e['vehicle_type'] || $e['brand']): ?>
                        <div style="font-size:.8rem;margin-top:.4rem;display:flex;align-items:center;gap:6px;">
                            <i class="fas fa-car" style="color:var(--accent);"></i>
                            <span style="font-weight:600;color:var(--text);">
                                <?= htmlspecialchars(trim(
                                    ($e['vehicle_type'] ? $e['vehicle_type'] . ' · ' : '') .
                                    ($e['brand']        ? $e['brand'] . ' '         : '') .
                                    ($e['model']        ?? '')                             
                                    
                                )) ?>
                            </span>
                        </div>
                        <?php else: ?>
                        <div style="font-size:.8rem;margin-top:.4rem;color:var(--text2);">
                            <i class="fas fa-car"></i> No vehicle registered
                        </div>
                        <?php endif; ?>
                    </div>

                    <div style="text-align:right;flex-shrink:0;">

                        <?php if ($isPending): ?>
                            <span class="badge badge-pending" style="margin-bottom:.5rem;display:block;">Pending</span>
                            <button class="btn btn-danger btn-sm"
                                    onclick="acceptEmergency(<?= $e['id'] ?>, <?= $mechanic_id ?>)">
                                🚑 Accept
                            </button>

                        <?php elseif ($isCancelled): ?>
                            <span class="badge badge-cancelled" style="margin-bottom:.5rem;display:block;">Cancelled</span>
                            <span style="font-size:.75rem;color:#ef4444;font-weight:600;">
                                <i class="fas fa-ban"></i> Customer Cancelled
                            </span>

                        <?php elseif ($isMine): ?>
                            <span class="badge badge-accepted" style="margin-bottom:.5rem;display:block;">Assigned to You</span>
                            <a href="https://www.google.com/maps/dir/?api=1&destination=<?= $e['latitude'] ?>,<?= $e['longitude'] ?>"
                               target="_blank" class="btn btn-ghost btn-sm">
                                <i class="fas fa-route"></i> Navigate
                            </a>

                        <?php else: ?>
                            <span class="badge badge-cancelled" style="margin-bottom:.5rem;display:block;">Assigned</span>
                        <?php endif; ?>

                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>

<script>
document.getElementById("page-title").textContent = "Emergency";
document.getElementById("page-sub").textContent = "Manage emergency roadside requests";

// Init map
document.addEventListener('DOMContentLoaded', function() {
    const map = L.map('emergencyMap').setView([14.5995, 120.9842], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '© OpenStreetMap'
    }).addTo(map);

    const emergencies = <?= json_encode(array_map(fn($e) => [
        'id'     => $e['id'],
        'lat'    => (float)$e['latitude'],
        'lng'    => (float)$e['longitude'],
        'name'   => $e['customer_name'],
        'desc'   => $e['issue_description'],
        'status' => $e['status'],
    ], $emergencies)) ?>;

    emergencies.forEach(function(e) {
        if (!e.lat || !e.lng) return;

        const color = e.status === 'cancelled' ? '#9ca3af'
                    : e.status === 'pending'   ? '#ef4444'
                    : '#f97316';

        const icon = L.divIcon({
            html: `<div style="width:32px;height:32px;background:${color};border-radius:50%;
                               display:flex;align-items:center;justify-content:center;
                               font-size:16px;box-shadow:0 2px 8px rgba(0,0,0,.4);
                               border:2px solid white;
                               opacity:${e.status === 'cancelled' ? '0.5' : '1'};">🚨</div>`,
            iconSize: [32, 32],
            iconAnchor: [16, 16],
            className: ''
        });

        L.marker([e.lat, e.lng], {icon})
         .addTo(map)
         .bindPopup(`<b>${e.name}</b><br>${e.desc}<br><small>Status: ${e.status}</small>`);
    });

    const valid = emergencies.filter(e => e.lat && e.lng);
    if (valid.length > 0) {
        const bounds = valid.map(e => [e.lat, e.lng]);
        map.fitBounds(bounds, { padding: [40, 40] });
    }
});

function acceptEmergency(emergencyId, mechanicId) {
    if (!confirm('Accept this emergency request?')) return;
    fetch('../ajax/accept_emergency.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ emergency_id: emergencyId, mechanic_id: mechanicId })
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) {
            showToast('Emergency accepted!', 'success');
            setTimeout(() => location.reload(), 1200);
        } else {
            showToast(d.message || 'Error accepting emergency.', 'error');
        }
    });
}
</script>

<?php include '../includes/footer.php'; ?>