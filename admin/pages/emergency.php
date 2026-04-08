<?php
require_once '../../config/db.php';
require_once '../includes/header.php';

$emergency = $conn->query("
    SELECT er.*, c.full_name AS customer, m.full_name AS mechanic
    FROM customer_emergency_requests er
    JOIN customers c ON c.id = er.customer_id
    LEFT JOIN mechanics m ON m.id = er.assigned_mechanic_id
    ORDER BY er.created_at DESC
")->fetchAll(PDO::FETCH_ASSOC);

function statusBadge($s) {
    $map = ['pending'=>'warning','assigned'=>'info','completed'=>'success','cancelled'=>'danger'];
    $cls = $map[$s] ?? 'muted';
    return "<span class='badge badge-{$cls}'>{$s}</span>";
}
?>

<div class="section-header">
    <div>
        <div class="section-title">Emergency Requests</div>
        <div class="section-sub"><?= count($emergency) ?> total emergency requests</div>
    </div>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Customer</th>
                    <th>Mechanic</th>
                    <th>Issue</th>
                    <th>Location</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($emergency): foreach ($emergency as $e): ?>
                <tr>
                    <td style="color:var(--text-muted)"><?= $e['id'] ?></td>
                    <td>
                        <div class="user-cell">
                            <div class="avatar" style="background:rgba(245,101,101,0.1);color:#f56565"><?= strtoupper($e['customer'][0]) ?></div>
                            <?= htmlspecialchars($e['customer']) ?>
                        </div>
                    </td>
                    <td><?= $e['mechanic'] ? htmlspecialchars($e['mechanic']) : '<span style="color:var(--text-muted)">—</span>' ?></td>
                    <td style="max-width:160px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
                        <?= htmlspecialchars($e['issue_description'] ?? '—') ?>
                    </td>
                    <td style="font-size:11px;color:var(--text-muted)">
                        <?php if ($e['latitude'] && $e['longitude']): ?>
                            <a href="https://maps.google.com/?q=<?= $e['latitude'] ?>,<?= $e['longitude'] ?>"
                               target="_blank" style="color:var(--info)">
                                <i class="fa-solid fa-map-pin"></i> View Map
                            </a>
                        <?php else: ?> — <?php endif; ?>
                    </td>
                    <td><?= statusBadge($e['status']) ?></td>
                    <td style="white-space:nowrap"><?= date('M d, Y H:i', strtotime($e['created_at'])) ?></td>
                </tr>
            <?php endforeach; else: ?>
                <tr><td colspan="7"><div class="empty-state"><i class="fa-solid fa-triangle-exclamation"></i>No emergency requests</div></td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>