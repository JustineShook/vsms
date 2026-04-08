<?php
require_once '../../config/db.php';
require_once '../includes/header.php';

$filter = $_GET['status'] ?? '';
$params = [];
$where  = '';
if ($filter) {
    $where  = "WHERE sb.status = ?";
    $params = [$filter];
}

$bookings = $conn->prepare("
    SELECT sb.*, c.full_name AS customer, m.full_name AS mechanic,
           cv.brand, cv.model, cv.plate_number
    FROM service_bookings sb
    JOIN customers c ON c.id = sb.customer_id
    LEFT JOIN mechanics m ON m.id = sb.mechanic_id
    LEFT JOIN customer_vehicles cv ON cv.id = sb.vehicle_id
    $where
    ORDER BY sb.created_at DESC
");
$bookings->execute($params);
$bookings = $bookings->fetchAll(PDO::FETCH_ASSOC);

$statuses = ['pending','accepted','on_the_way','arrived','in_progress','completed','awaiting_rating','rated','cancelled'];

function statusBadge($s) {
    $map = ['pending'=>'warning','accepted'=>'info','on_the_way'=>'info','arrived'=>'info',
            'in_progress'=>'info','completed'=>'success','awaiting_rating'=>'warning','rated'=>'success','cancelled'=>'danger'];
    $cls = $map[$s] ?? 'muted';
    return "<span class='badge badge-{$cls}'>" . str_replace('_', ' ', $s) . "</span>";
}
?>

<div class="section-header">
    <div>
        <div class="section-title">Service Bookings</div>
        <div class="section-sub"><?= count($bookings) ?> booking(s) found</div>
    </div>
</div>

<!-- Filter -->
<div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:20px;">
    <a href="bookings.php" class="btn btn-sm <?= !$filter ? 'btn-primary' : 'btn-info' ?>">All</a>
    <?php foreach ($statuses as $s): ?>
        <a href="bookings.php?status=<?= $s ?>" class="btn btn-sm <?= $filter === $s ? 'btn-primary' : 'btn-info' ?>">
            <?= ucwords(str_replace('_', ' ', $s)) ?>
        </a>
    <?php endforeach; ?>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Customer</th>
                    <th>Mechanic</th>
                    <th>Service</th>
                    <th>Vehicle</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($bookings): foreach ($bookings as $b): ?>
                <tr>
                    <td style="color:var(--text-muted)"><?= $b['id'] ?></td>
                    <td>
                        <div class="user-cell">
                            <div class="avatar"><?= strtoupper($b['customer'][0]) ?></div>
                            <?= htmlspecialchars($b['customer']) ?>
                        </div>
                    </td>
                    <td><?= $b['mechanic'] ? htmlspecialchars($b['mechanic']) : '<span style="color:var(--text-muted)">Unassigned</span>' ?></td>
                    <td><?= htmlspecialchars($b['service_type']) ?></td>
                    <td style="font-size:12px">
                        <?= $b['brand'] ? htmlspecialchars($b['brand'] . ' ' . $b['model'] . ' (' . $b['plate_number'] . ')') : '—' ?>
                    </td>
                    <td><?= statusBadge($b['status']) ?></td>
                    <td style="white-space:nowrap"><?= date('M d, Y H:i', strtotime($b['created_at'])) ?></td>
                </tr>
            <?php endforeach; else: ?>
                <tr><td colspan="7"><div class="empty-state"><i class="fa-solid fa-calendar-xmark"></i>No bookings found</div></td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>