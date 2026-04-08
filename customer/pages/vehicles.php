<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') { header("Location: ../../auth/login.php"); exit; }
require_once __DIR__ . '/../../config/db.php';

// Handle AJAX delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_vehicle_id'])) {
    header('Content-Type: application/json');
    $vid = (int)$_POST['delete_vehicle_id'];
    $uid = (int)$_SESSION['user_id'];

    $chk = $conn->prepare("SELECT cv.id, cv.brand, cv.model, cv.plate_number FROM customer_vehicles cv JOIN customers c ON c.id=cv.customer_id WHERE cv.id=? AND c.user_id=?");
    $chk->execute([$vid, $uid]);
    $v = $chk->fetch(PDO::FETCH_ASSOC);

    if (!$v) { echo json_encode(['success'=>false,'message'=>'Not found']); exit; }

    try {
        $conn->beginTransaction();
        $conn->prepare("DELETE FROM customer_vehicles WHERE id=?")->execute([$vid]);
        $conn->prepare("INSERT INTO notifications (user_id,message,is_read) VALUES (?,?,0)")
             ->execute([$uid, "You removed vehicle: {$v['brand']} {$v['model']} ({$v['plate_number']})."]);
        $conn->commit();
        echo json_encode(['success'=>true]);
    } catch(Exception $e) {
        $conn->rollBack();
        echo json_encode(['success'=>false,'message'=>'Error']);
    }
    exit;
}

include '../includes/header.php';

$stmt = $conn->prepare("SELECT * FROM customer_vehicles WHERE customer_id=? ORDER BY created_at DESC");
$stmt->execute([$customer_id]);
$vehicles = $stmt->fetchAll(PDO::FETCH_ASSOC);

$type_icons = ['car'=>'🚗','suv'=>'🚙','truck'=>'🚚','motorcycle'=>'🏍️'];
?>
<div class="main">
    <div class="card fade-up">
        <div class="card-head">
            <div class="card-title"><i class="fas fa-car"></i> My Vehicles</div>
            <a href="add_vehicle.php" class="btn btn-teal btn-sm">
                <i class="fas fa-plus"></i> Add Vehicle
            </a>
        </div>

        <div id="successMsg" style="display:none;padding:.75rem 1.5rem;background:#f0fdf4;
             border-bottom:1px solid #bbf7d0;color:#16a34a;font-size:.84rem;font-weight:500;"></div>

        <?php if (empty($vehicles)): ?>
        <div class="empty">
            <div class="empty-emoji">🚗</div>
            <div class="empty-title">No vehicles added yet</div>
            <div class="empty-sub">Add your first vehicle to book services.</div>
        </div>
        <?php else: ?>
        <div class="vehicle-grid">
            <?php foreach ($vehicles as $v):
                $icon = $type_icons[strtolower($v['vehicle_type'] ?? '')] ?? '🚗';
            ?>
            <div class="vehicle-card" id="vc-<?= $v['id'] ?>">
                <button class="vehicle-remove" onclick="deleteVehicle(<?= $v['id'] ?>)" title="Remove">
                    <i class="fas fa-trash-alt"></i>
                </button>
                <div class="vehicle-type-badge"><?= strtoupper($v['vehicle_type'] ?? 'Vehicle') ?></div>
                <div class="vehicle-name"><?= $icon ?> <?= htmlspecialchars($v['brand'].' '.$v['model']) ?></div>
                <div class="vehicle-plate"><?= $v['plate_number'] ? htmlspecialchars($v['plate_number']) : '—' ?></div>
                <div class="vehicle-meta">
                    <?php if ($v['year']): ?>
                    <span class="vehicle-meta-item">📅 <?= $v['year'] ?></span>
                    <?php endif; ?>
                    <span class="vehicle-meta-item" style="color:var(--teal);">✓ Active</span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
async function deleteVehicle(id) {
    if (!confirm('Remove this vehicle?')) return;
    const card = document.getElementById('vc-' + id);
    card.style.opacity = '.4';
    const r = await fetch(window.location.href, {
        method: 'POST',
        headers: {'Content-Type':'application/x-www-form-urlencoded'},
        body: 'delete_vehicle_id=' + id
    });
    const d = await r.json();
    if (d.success) {
        card.style.transition = 'all .3s';
        card.style.transform = 'scale(.95)';
        card.style.opacity = '0';
        setTimeout(() => { card.remove(); }, 300);
        const msg = document.getElementById('successMsg');
        msg.textContent = 'Vehicle removed successfully.';
        msg.style.display = 'block';
        setTimeout(() => msg.style.display='none', 3000);
    } else {
        card.style.opacity = '1';
        alert(d.message || 'Failed to remove.');
    }
}
</script>

<?php include '../includes/footer.php'; ?>
