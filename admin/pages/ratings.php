<?php
require_once '../../config/db.php';
require_once '../includes/header.php';

$reviews = $conn->query("
    SELECT rr.*, c.full_name AS customer, m.full_name AS mechanic, sb.service_type
    FROM ratings_reviews rr
    JOIN customers c ON c.id = rr.customer_id
    JOIN mechanics m ON m.id = rr.mechanic_id
    JOIN service_bookings sb ON sb.id = rr.booking_id
    ORDER BY rr.created_at DESC
")->fetchAll(PDO::FETCH_ASSOC);

$avg = $conn->query("SELECT ROUND(AVG(rating),2) FROM ratings_reviews")->fetchColumn();

function stars($n) {
    return str_repeat('★', $n) . str_repeat('☆', 5 - $n);
}
?>

<div class="section-header">
    <div>
        <div class="section-title">Ratings & Reviews</div>
        <div class="section-sub"><?= count($reviews) ?> reviews · Avg: <?= $avg ?: '—' ?> / 5</div>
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
                    <th>Service</th>
                    <th>Rating</th>
                    <th>Review</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($reviews): foreach ($reviews as $r): ?>
                <tr>
                    <td style="color:var(--text-muted)"><?= $r['id'] ?></td>
                    <td>
                        <div class="user-cell">
                            <div class="avatar"><?= strtoupper($r['customer'][0]) ?></div>
                            <?= htmlspecialchars($r['customer']) ?>
                        </div>
                    </td>
                    <td><?= htmlspecialchars($r['mechanic']) ?></td>
                    <td><?= htmlspecialchars($r['service_type']) ?></td>
                    <td>
                        <span style="color:<?= $r['rating'] >= 4 ? 'var(--success)' : ($r['rating'] >= 3 ? 'var(--warning)' : 'var(--danger)') ?>;font-size:16px;letter-spacing:1px">
                            <?= stars($r['rating']) ?>
                        </span>
                        <span style="font-size:12px;color:var(--text-muted);margin-left:4px">(<?= $r['rating'] ?>)</span>
                    </td>
                    <td style="max-width:200px;font-size:12.5px;font-style:italic;color:var(--text-secondary)">
                        <?= $r['review_text'] ? '"' . htmlspecialchars($r['review_text']) . '"' : '<span style="color:var(--text-muted)">—</span>' ?>
                    </td>
                    <td style="white-space:nowrap"><?= date('M d, Y', strtotime($r['created_at'])) ?></td>
                </tr>
            <?php endforeach; else: ?>
                <tr><td colspan="7"><div class="empty-state"><i class="fa-solid fa-star"></i>No reviews yet</div></td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>