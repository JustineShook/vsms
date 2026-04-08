<?php
require_once '../../config/db.php';
require_once '../includes/header.php';

// Handle verify / suspend
if (isset($_POST['verify'])) {
    $mid = (int)$_POST['mechanic_id'];
    $conn->prepare("UPDATE mechanics SET verified='yes' WHERE id=?")->execute([$mid]);
    header('Location: mechanics.php?msg=verified'); exit;
}
if (isset($_POST['toggle_status'])) {
    $uid = (int)$_POST['user_id'];
    $new = $_POST['current_status'] === 'active' ? 'suspended' : 'active';
    $conn->prepare("UPDATE users SET status=? WHERE id=?")->execute([$new, $uid]);
    header('Location: mechanics.php?msg=updated'); exit;
}

$mechanics = $conn->query("
    SELECT m.*, u.email, u.status,
        (SELECT GROUP_CONCAT(specialty_name SEPARATOR ', ') FROM mechanic_specialties WHERE mechanic_id = m.id) AS specialties,
        (SELECT ROUND(AVG(rating),1) FROM ratings_reviews WHERE mechanic_id = m.id) AS avg_rating,
        (SELECT COUNT(*) FROM service_bookings WHERE mechanic_id = m.id) AS job_count
    FROM mechanics m
    JOIN users u ON u.id = m.user_id
    ORDER BY m.created_at DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="section-header">
    <div>
        <div class="section-title">Mechanics</div>
        <div class="section-sub"><?= count($mechanics) ?> registered mechanics</div>
    </div>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success"><i class="fa-solid fa-check-circle"></i> 
        <?= $_GET['msg'] === 'verified' ? 'Mechanic verified!' : 'Status updated.' ?>
    </div>
<?php endif; ?>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Mechanic</th>
                    <th>Workshop</th>
                    <th>Specialties</th>
                    <th>Experience</th>
                    <th>Availability</th>
                    <th>Verified</th>
                    <th>Avg Rating</th>
                    <th>Jobs</th>
                    <th>Account</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($mechanics): foreach ($mechanics as $m): ?>
                <tr>
                    <td style="color:var(--text-muted)"><?= $m['id'] ?></td>
                    <td>
                        <div class="user-cell">
                            <?php if ($m['profile_photo'] && file_exists('../../' . $m['profile_photo'])): ?>
                                <img src="../../<?= htmlspecialchars($m['profile_photo']) ?>" style="width:32px;height:32px;border-radius:50%;object-fit:cover;">
                            <?php else: ?>
                                <div class="avatar" style="--accent:#3ecf8e;--accent-dim:rgba(62,207,142,0.1)"><?= strtoupper($m['full_name'][0]) ?></div>
                            <?php endif; ?>
                            <div>
                                <div style="font-weight:500;color:var(--text-primary)"><?= htmlspecialchars($m['full_name']) ?></div>
                                <div style="font-size:11px;color:var(--text-muted)"><?= htmlspecialchars($m['email']) ?></div>
                            </div>
                        </div>
                    </td>
                    <td><?= htmlspecialchars($m['workshop_name'] ?? '—') ?></td>
                    <td style="font-size:12px"><?= htmlspecialchars($m['specialties'] ?? '—') ?></td>
                    <td><?= $m['experience_years'] ? $m['experience_years'] . ' yrs' : '—' ?></td>
                    <td>
                        <span class="badge <?= $m['availability'] === 'online' ? 'badge-success' : 'badge-muted' ?>">
                            <?= $m['availability'] ?>
                        </span>
                    </td>
                    <td>
                        <span class="badge <?= $m['verified'] === 'yes' ? 'badge-success' : 'badge-warning' ?>">
                            <?= $m['verified'] === 'yes' ? '✓ Verified' : 'Pending' ?>
                        </span>
                    </td>
                    <td><?= $m['avg_rating'] ? '⭐ ' . $m['avg_rating'] : '—' ?></td>
                    <td><?= $m['job_count'] ?></td>
                    <td>
                        <span class="badge <?= $m['status'] === 'active' ? 'badge-success' : 'badge-danger' ?>">
                            <?= $m['status'] ?>
                        </span>
                    </td>
                    <td style="white-space:nowrap;display:flex;gap:6px;flex-wrap:wrap">
                        <?php if ($m['verified'] !== 'yes'): ?>
                        <form method="POST" style="display:inline">
                            <input type="hidden" name="mechanic_id" value="<?= $m['id'] ?>">
                            <button name="verify" class="btn btn-sm" style="background:rgba(62,207,142,0.12);color:#3ecf8e;border:1px solid rgba(62,207,142,0.25)" onclick="return confirm('Verify this mechanic?')">Verify</button>
                        </form>
                        <?php endif; ?>
                        <form method="POST" style="display:inline">
                            <input type="hidden" name="user_id" value="<?= $m['user_id'] ?>">
                            <input type="hidden" name="current_status" value="<?= $m['status'] ?>">
                            <button name="toggle_status" class="btn btn-sm <?= $m['status'] === 'active' ? 'btn-danger' : 'btn-info' ?>" onclick="return confirm('Change status?')">
                                <?= $m['status'] === 'active' ? 'Suspend' : 'Activate' ?>
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; else: ?>
                <tr><td colspan="11"><div class="empty-state"><i class="fa-solid fa-screwdriver-wrench"></i>No mechanics found</div></td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>