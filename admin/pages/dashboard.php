<?php
require_once '../../config/db.php';
require_once '../includes/header.php';

// ── Stats ──
$stats = [];
$queries = [
    'customers'  => "SELECT COUNT(*) FROM customers",
    'mechanics'  => "SELECT COUNT(*) FROM mechanics",
    'bookings'   => "SELECT COUNT(*) FROM service_bookings",
    'emergency'  => "SELECT COUNT(*) FROM customer_emergency_requests",
    'completed'  => "SELECT COUNT(*) FROM service_bookings WHERE status = 'completed' OR status = 'rated'",
    'pending'    => "SELECT COUNT(*) FROM service_bookings WHERE status = 'pending'",
    'reviews'    => "SELECT COUNT(*) FROM ratings_reviews",
    'avg_rating' => "SELECT ROUND(AVG(rating),1) FROM ratings_reviews",
];
foreach ($queries as $key => $sql) {
    $stats[$key] = $conn->query($sql)->fetchColumn();
}

// ── Recent Bookings ──
$recent_bookings = $conn->query("
    SELECT sb.id, c.full_name AS customer, m.full_name AS mechanic,
           sb.service_type, sb.status, sb.created_at
    FROM service_bookings sb
    JOIN customers c ON c.id = sb.customer_id
    LEFT JOIN mechanics m ON m.id = sb.mechanic_id
    ORDER BY sb.created_at DESC LIMIT 8
")->fetchAll(PDO::FETCH_ASSOC);

// ── Recent Reviews ──
$recent_reviews = $conn->query("
    SELECT rr.rating, rr.review_text, c.full_name AS customer, m.full_name AS mechanic, rr.created_at
    FROM ratings_reviews rr
    JOIN customers c ON c.id = rr.customer_id
    JOIN mechanics m ON m.id = rr.mechanic_id
    ORDER BY rr.created_at DESC LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

function statusBadge($status) {
    $map = [
        'pending'         => 'warning',
        'accepted'        => 'info',
        'on_the_way'      => 'info',
        'arrived'         => 'info',
        'in_progress'     => 'info',
        'completed'       => 'success',
        'awaiting_rating' => 'warning',
        'rated'           => 'success',
        'cancelled'       => 'danger',
        'assigned'        => 'info',
    ];
    $cls = $map[$status] ?? 'muted';
    return "<span class='badge badge-{$cls}'>" . str_replace('_', ' ', $status) . "</span>";
}

function stars($n) {
    $s = str_repeat('★', $n) . str_repeat('☆', 5 - $n);
    return "<span class='stars'>" . str_repeat('★', $n) . "</span><span class='stars-empty'>" . str_repeat('☆', 5-$n) . "</span>";
}
?>

<div class="section-header">
    <div>
        <div class="section-title">Dashboard</div>
        <div class="section-sub">System overview — <?= date('F j, Y') ?></div>
    </div>
</div>

<!-- Stats -->
<div class="stats-grid">
    <div class="stat-card" style="--stat-color:#63b3ed;--stat-bg:rgba(99,179,237,0.1)">
        <div class="stat-icon"><i class="fa-solid fa-users"></i></div>
        <div>
            <div class="stat-value"><?= $stats['customers'] ?></div>
            <div class="stat-label">Customers</div>
        </div>
    </div>
    <div class="stat-card" style="--stat-color:#3ecf8e;--stat-bg:rgba(62,207,142,0.1)">
        <div class="stat-icon"><i class="fa-solid fa-screwdriver-wrench"></i></div>
        <div>
            <div class="stat-value"><?= $stats['mechanics'] ?></div>
            <div class="stat-label">Mechanics</div>
        </div>
    </div>
    <div class="stat-card" style="--stat-color:#f5a623;--stat-bg:rgba(245,166,35,0.1)">
        <div class="stat-icon"><i class="fa-solid fa-calendar-check"></i></div>
        <div>
            <div class="stat-value"><?= $stats['bookings'] ?></div>
            <div class="stat-label">Total Bookings</div>
        </div>
    </div>
    <div class="stat-card" style="--stat-color:#f56565;--stat-bg:rgba(245,101,101,0.1)">
        <div class="stat-icon"><i class="fa-solid fa-triangle-exclamation"></i></div>
        <div>
            <div class="stat-value"><?= $stats['emergency'] ?></div>
            <div class="stat-label">Emergency Reqs</div>
        </div>
    </div>
    <div class="stat-card" style="--stat-color:#3ecf8e;--stat-bg:rgba(62,207,142,0.1)">
        <div class="stat-icon"><i class="fa-solid fa-circle-check"></i></div>
        <div>
            <div class="stat-value"><?= $stats['completed'] ?></div>
            <div class="stat-label">Completed</div>
        </div>
    </div>
    <div class="stat-card" style="--stat-color:#f5a623;--stat-bg:rgba(245,166,35,0.1)">
        <div class="stat-icon"><i class="fa-solid fa-clock"></i></div>
        <div>
            <div class="stat-value"><?= $stats['pending'] ?></div>
            <div class="stat-label">Pending</div>
        </div>
    </div>
    <div class="stat-card" style="--stat-color:#b794f4;--stat-bg:rgba(183,148,244,0.1)">
        <div class="stat-icon"><i class="fa-solid fa-star"></i></div>
        <div>
            <div class="stat-value"><?= $stats['avg_rating'] ?: 'N/A' ?></div>
            <div class="stat-label">Avg Rating</div>
        </div>
    </div>
    <div class="stat-card" style="--stat-color:#63b3ed;--stat-bg:rgba(99,179,237,0.1)">
        <div class="stat-icon"><i class="fa-solid fa-comment-dots"></i></div>
        <div>
            <div class="stat-value"><?= $stats['reviews'] ?></div>
            <div class="stat-label">Reviews</div>
        </div>
    </div>
</div>

<div class="grid-2">
    <!-- Recent Bookings -->
    <div class="card">
        <div class="card-header">
            <span class="card-title">Recent Bookings</span>
            <a href="bookings.php" class="btn btn-sm btn-info">View All</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Customer</th>
                        <th>Service</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($recent_bookings): foreach ($recent_bookings as $b): ?>
                    <tr>
                        <td><?= $b['id'] ?></td>
                        <td>
                            <div class="user-cell">
                                <div class="avatar"><?= strtoupper($b['customer'][0]) ?></div>
                                <?= htmlspecialchars($b['customer']) ?>
                            </div>
                        </td>
                        <td><?= htmlspecialchars($b['service_type']) ?></td>
                        <td><?= statusBadge($b['status']) ?></td>
                    </tr>
                <?php endforeach; else: ?>
                    <tr><td colspan="4"><div class="empty-state"><i class="fa-solid fa-inbox"></i>No bookings yet</div></td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Recent Reviews -->
    <div class="card">
        <div class="card-header">
            <span class="card-title">Recent Reviews</span>
            <a href="ratings.php" class="btn btn-sm btn-info">View All</a>
        </div>
        <div class="card-body" style="padding:0">
            <?php if ($recent_reviews): foreach ($recent_reviews as $r): ?>
            <div style="padding:14px 20px; border-bottom:1px solid var(--border);">
                <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:10px;">
                    <div>
                        <div style="font-size:13px;font-weight:500;color:var(--text-primary)"><?= htmlspecialchars($r['customer']) ?></div>
                        <div style="font-size:11px;color:var(--text-muted)">→ <?= htmlspecialchars($r['mechanic']) ?></div>
                    </div>
                    <div><?= stars($r['rating']) ?></div>
                </div>
                <?php if ($r['review_text']): ?>
                <div style="font-size:12.5px;color:var(--text-secondary);margin-top:6px;font-style:italic">"<?= htmlspecialchars($r['review_text']) ?>"</div>
                <?php endif; ?>
            </div>
            <?php endforeach; else: ?>
                <div class="empty-state"><i class="fa-solid fa-star"></i>No reviews yet</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>