<?php
require_once '../../config/db.php';
require_once '../includes/header.php';

$filter = $_GET['type'] ?? '';
$params = [];
$where  = '';
if ($filter) {
    $where  = "WHERE n.type = ?";
    $params = [$filter];
}

$notifications = $conn->prepare("
    SELECT n.*, u.email, u.role
    FROM notifications n
    JOIN users u ON u.id = n.user_id
    $where
    ORDER BY n.created_at DESC
    LIMIT 100
");
$notifications->execute($params);
$notifications = $notifications->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="section-header">
    <div>
        <div class="section-title">Notifications</div>
        <div class="section-sub"><?= count($notifications) ?> notification(s)</div>
    </div>
</div>

<div style="display:flex;gap:8px;margin-bottom:20px;">
    <a href="notifications.php" class="btn btn-sm <?= !$filter ? 'btn-primary' : 'btn-info' ?>">All</a>
    <a href="notifications.php?type=general" class="btn btn-sm <?= $filter === 'general' ? 'btn-primary' : 'btn-info' ?>">General</a>
    <a href="notifications.php?type=service" class="btn btn-sm <?= $filter === 'service' ? 'btn-primary' : 'btn-info' ?>">Service</a>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Recipient</th>
                    <th>Role</th>
                    <th>Message</th>
                    <th>Type</th>
                    <th>Read</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($notifications): foreach ($notifications as $n): ?>
                <tr style="<?= !$n['is_read'] ? 'background:rgba(245,166,35,0.03)' : '' ?>">
                    <td style="color:var(--text-muted)"><?= $n['id'] ?></td>
                    <td style="font-size:12px;color:var(--text-secondary)"><?= htmlspecialchars($n['email']) ?></td>
                    <td><span class="badge badge-muted"><?= $n['role'] ?></span></td>
                    <td style="max-width:260px;font-size:13px"><?= htmlspecialchars($n['message']) ?></td>
                    <td>
                        <span class="badge <?= $n['type'] === 'service' ? 'badge-info' : 'badge-muted' ?>">
                            <?= $n['type'] ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($n['is_read']): ?>
                            <span class="badge badge-success">Read</span>
                        <?php else: ?>
                            <span class="badge badge-warning">Unread</span>
                        <?php endif; ?>
                    </td>
                    <td style="white-space:nowrap;font-size:12px"><?= date('M d, Y H:i', strtotime($n['created_at'])) ?></td>
                </tr>
            <?php endforeach; else: ?>
                <tr><td colspan="7"><div class="empty-state"><i class="fa-solid fa-bell"></i>No notifications found</div></td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>