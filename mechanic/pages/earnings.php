<?php
// pages/earnings.php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'mechanic') {
    header("Location: ../../auth/login.php");
    exit;
}
require_once __DIR__ . '/../../config/db.php';
include '../includes/header.php';

// All earnings with booking info
$stmt = $conn->prepare("
    SELECT me.id, me.amount, me.created_at,
           sb.service_type, sb.service_date,
           c.full_name AS customer_name
    FROM mechanic_earnings me
    JOIN service_bookings sb ON sb.id = me.booking_id
    JOIN customers c ON c.id = sb.customer_id
    WHERE me.mechanic_id = ?
    ORDER BY me.created_at DESC
");
$stmt->execute([$mechanic_id]);
$earnings = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Monthly summary for the last 6 months
$stmt = $conn->prepare("
    SELECT DATE_FORMAT(sb.service_date, '%b %Y') AS month_label,
           MONTH(sb.service_date) AS m,
           YEAR(sb.service_date) AS y,
           SUM(me.amount) AS total
    FROM mechanic_earnings me
    JOIN service_bookings sb ON sb.id = me.booking_id
    WHERE me.mechanic_id = ?
      AND sb.service_date >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
    GROUP BY y, m, month_label
    ORDER BY y DESC, m DESC
");
$stmt->execute([$mechanic_id]);
$monthly = $stmt->fetchAll(PDO::FETCH_ASSOC);

$grand_total = array_sum(array_column($earnings, 'amount'));
?>

    <div class="page-content">

        <!-- Summary row -->
        <div class="stats-grid fade-in" style="margin-bottom:1.5rem;">
            <?php
            $today = array_sum(array_map(fn($e) => date('Y-m-d', strtotime($e['created_at'])) === date('Y-m-d') ? $e['amount'] : 0, $earnings));
            $this_month = array_sum(array_map(fn($e) => date('Y-m') === date('Y-m', strtotime($e['created_at'])) ? $e['amount'] : 0, $earnings));
            ?>
            <div class="stat-card orange">
                <div class="stat-top"><div class="stat-icon orange"><i class="fas fa-sun"></i></div><span class="stat-trend neu">Today</span></div>
                <div class="stat-value">$<?= number_format($today, 0) ?></div>
                <div class="stat-label">Today's Earnings</div>
            </div>
            <div class="stat-card green">
                <div class="stat-top"><div class="stat-icon green"><i class="fas fa-calendar-alt"></i></div><span class="stat-trend up"><?= date('M') ?></span></div>
                <div class="stat-value">$<?= number_format($this_month, 0) ?></div>
                <div class="stat-label">This Month</div>
            </div>
            <div class="stat-card blue">
                <div class="stat-top"><div class="stat-icon blue"><i class="fas fa-receipt"></i></div><span class="stat-trend neu">All jobs</span></div>
                <div class="stat-value"><?= count($earnings) ?></div>
                <div class="stat-label">Paid Jobs</div>
            </div>
            <div class="stat-card purple">
                <div class="stat-top"><div class="stat-icon purple"><i class="fas fa-piggy-bank"></i></div><span class="stat-trend up">Total</span></div>
                <div class="stat-value">$<?= number_format($grand_total, 0) ?></div>
                <div class="stat-label">All Time Earnings</div>
            </div>
        </div>

        <div class="section-grid">
            <!-- Monthly breakdown -->
            <div class="card fade-in">
                <div class="card-header">
                    <div class="card-title"><i class="fas fa-chart-bar"></i> Monthly Breakdown</div>
                </div>
                <?php if (empty($monthly)): ?>
                <div class="empty-state">
                    <div class="empty-icon"><i class="fas fa-chart-bar"></i></div>
                    <div class="empty-title">No earnings yet</div>
                </div>
                <?php else: ?>
                <div style="padding:1.25rem 1.5rem;">
                    <?php
                    $max = max(array_column($monthly, 'total')) ?: 1;
                    foreach ($monthly as $mo):
                    ?>
                    <div style="margin-bottom:1rem;">
                        <div style="display:flex;justify-content:space-between;font-size:.82rem;margin-bottom:.35rem;">
                            <span style="color:var(--text2);"><?= htmlspecialchars($mo['month_label']) ?></span>
                            <span style="color:var(--accent);font-weight:700;">$<?= number_format($mo['total'], 2) ?></span>
                        </div>
                        <div style="height:8px;background:var(--bg3);border-radius:99px;overflow:hidden;">
                            <div style="height:100%;width:<?= ($mo['total']/$max)*100 ?>%;
                                        background:linear-gradient(90deg,var(--accent),var(--accent2));
                                        border-radius:99px;transition:width .6s ease;"></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>

            <!-- Earnings log -->
            <div class="card fade-in">
                <div class="card-header">
                    <div class="card-title"><i class="fas fa-list"></i> Earnings Log</div>
                </div>
                <?php if (empty($earnings)): ?>
                <div class="empty-state">
                    <div class="empty-icon"><i class="fas fa-receipt"></i></div>
                    <div class="empty-title">No earnings recorded</div>
                    <div class="empty-sub">Complete jobs to start earning.</div>
                </div>
                <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr><th>Service</th><th>Customer</th><th>Date</th><th>Amount</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($earnings as $e): ?>
                            <tr>
                                <td><?= htmlspecialchars($e['service_type']) ?></td>
                                <td style="color:var(--text2);"><?= htmlspecialchars($e['customer_name']) ?></td>
                                <td style="color:var(--text3);"><?= date('M d, Y', strtotime($e['service_date'])) ?></td>
                                <td style="color:var(--accent);font-weight:700;">$<?= number_format($e['amount'], 2) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

<script>
document.getElementById("page-title").textContent = "Earnings";
document.getElementById("page-sub").textContent = "Track your income and payouts";
</script>

<?php include '../includes/footer.php'; ?>
