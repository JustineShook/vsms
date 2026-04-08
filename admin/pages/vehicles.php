<?php
require_once '../../config/db.php';
require_once '../includes/header.php';

$vehicles = $conn->query("
    SELECT cv.*, c.full_name AS customer
    FROM customer_vehicles cv
    JOIN customers c ON c.id = cv.customer_id
    ORDER BY cv.created_at DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="section-header">
    <div>
        <div class="section-title">Customer Vehicles</div>
        <div class="section-sub"><?= count($vehicles) ?> registered vehicles</div>
    </div>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Owner</th>
                    <th>Type</th>
                    <th>Brand</th>
                    <th>Model</th>
                    <th>Year</th>
                    <th>Plate</th>
                    <th>Registered</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($vehicles): foreach ($vehicles as $v): ?>
                <tr>
                    <td style="color:var(--text-muted)"><?= $v['id'] ?></td>
                    <td>
                        <div class="user-cell">
                            <div class="avatar" style="background:rgba(99,179,237,0.1);color:#63b3ed"><?= strtoupper($v['customer'][0]) ?></div>
                            <?= htmlspecialchars($v['customer']) ?>
                        </div>
                    </td>
                    <td><span class="badge badge-muted"><?= htmlspecialchars($v['vehicle_type'] ?? '—') ?></span></td>
                    <td><?= htmlspecialchars($v['brand'] ?? '—') ?></td>
                    <td style="font-weight:500;color:var(--text-primary)"><?= htmlspecialchars($v['model'] ?? '—') ?></td>
                    <td><?= $v['year'] && $v['year'] > 0 ? $v['year'] : '—' ?></td>
                    <td>
                        <?php if ($v['plate_number']): ?>
                            <span style="font-family:monospace;background:var(--bg-hover);padding:3px 8px;border-radius:4px;border:1px solid var(--border);font-size:12px">
                                <?= htmlspecialchars($v['plate_number']) ?>
                            </span>
                        <?php else: ?> — <?php endif; ?>
                    </td>
                    <td style="white-space:nowrap"><?= date('M d, Y', strtotime($v['created_at'])) ?></td>
                </tr>
            <?php endforeach; else: ?>
                <tr><td colspan="8"><div class="empty-state"><i class="fa-solid fa-car"></i>No vehicles registered</div></td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>