<?php
require_once '../../config/db.php';
require_once '../includes/header.php';

// Handle suspend/activate
if (isset($_POST['toggle_status'])) {
    $uid = (int)$_POST['user_id'];
    $new = $_POST['current_status'] === 'active' ? 'suspended' : 'active';
    $conn->prepare("UPDATE users SET status=? WHERE id=?")->execute([$new, $uid]);
    header('Location: customers.php?msg=updated');
    exit;
}

$customers = $conn->query("
    SELECT c.*, u.email, u.status,
           (SELECT COUNT(*) FROM service_bookings sb WHERE sb.customer_id = c.id) AS booking_count,
           (SELECT COUNT(*) FROM customer_vehicles cv WHERE cv.customer_id = c.id) AS vehicle_count
    FROM customers c
    JOIN users u ON u.id = c.user_id
    ORDER BY c.created_at DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="section-header">
    <div>
        <div class="section-title">Customers</div>
        <div class="section-sub"><?= count($customers) ?> registered customers</div>
    </div>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success"><i class="fa-solid fa-check-circle"></i> Status updated successfully.</div>
<?php endif; ?>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Customer</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Bookings</th>
                    <th>Vehicles</th>
                    <th>Status</th>
                    <th>Joined</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($customers): foreach ($customers as $c): ?>
                <tr>
                    <td style="color:var(--text-muted)"><?= $c['id'] ?></td>
                    <td>
                        <div class="user-cell">
                            <?php if ($c['profile_photo'] && file_exists('../../' . $c['profile_photo'])): ?>
                                <img src="../../<?= htmlspecialchars($c['profile_photo']) ?>" style="width:32px;height:32px;border-radius:50%;object-fit:cover;">
                            <?php else: ?>
                                <div class="avatar"><?= strtoupper($c['full_name'][0]) ?></div>
                            <?php endif; ?>
                            <div>
                                <div style="font-weight:500;color:var(--text-primary)"><?= htmlspecialchars($c['full_name']) ?></div>
                                <div style="font-size:11px;color:var(--text-muted)"><?= htmlspecialchars($c['email']) ?></div>
                            </div>
                        </div>
                    </td>
                    <td><?= htmlspecialchars($c['phone'] ?? '—') ?></td>
                    <td style="max-width:160px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= htmlspecialchars($c['address'] ?? '—') ?></td>
                    <td><span class="badge badge-info"><?= $c['booking_count'] ?></span></td>
                    <td><span class="badge badge-muted"><?= $c['vehicle_count'] ?></span></td>
                    <td>
                        <span class="badge <?= $c['status'] === 'active' ? 'badge-success' : 'badge-danger' ?>">
                            <?= $c['status'] ?>
                        </span>
                    </td>
                    <td style="white-space:nowrap"><?= date('M d, Y', strtotime($c['created_at'])) ?></td>
                    <td>
                        <form method="POST" style="display:inline">
                            <input type="hidden" name="user_id" value="<?= $c['user_id'] ?>">
                            <input type="hidden" name="current_status" value="<?= $c['status'] ?>">
                            <button name="toggle_status" class="btn btn-sm <?= $c['status'] === 'active' ? 'btn-danger' : 'btn-info' ?>"
                                    onclick="return confirm('Change status?')">
                                <?= $c['status'] === 'active' ? 'Suspend' : 'Activate' ?>
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; else: ?>
                <tr><td colspan="9"><div class="empty-state"><i class="fa-solid fa-users"></i>No customers found</div></td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>