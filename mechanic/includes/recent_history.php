<?php
// includes/recent_history.php
// Shows last 5 completed jobs with rating info.

$stmt = $conn->prepare("
    SELECT sb.id, sb.service_type, sb.service_date, sb.status,
           c.full_name AS customer_name,
           cv.brand, cv.model,
           rr.rating, rr.review_text,
           me.amount
    FROM service_bookings sb
    JOIN customers c ON c.id = sb.customer_id
    LEFT JOIN customer_vehicles cv ON cv.id = sb.vehicle_id
    LEFT JOIN ratings_reviews rr ON rr.booking_id = sb.id
    LEFT JOIN mechanic_earnings me ON me.booking_id = sb.id
    WHERE sb.mechanic_id = ?
      AND sb.status IN ('completed','awaiting_rating','rated')
    ORDER BY sb.service_date DESC
    LIMIT 5
");
$stmt->execute([$mechanic_id]);
$history = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="card fade-in">
    <div class="card-header">
        <div class="card-title">
            <i class="fas fa-history"></i> Recent Jobs
        </div>
        <a href="pages/bookings.php?filter=completed" class="card-action">View All →</a>
    </div>

    <?php if (empty($history)): ?>
    <div class="empty-state">
        <div class="empty-icon"><i class="fas fa-history"></i></div>
        <div class="empty-title">No Completed Jobs Yet</div>
        <div class="empty-sub">Your finished services will appear here.</div>
    </div>
    <?php else: ?>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Service</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th>Rating</th>
                    <th>Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($history as $h): ?>
                <tr>
                    <td><?= htmlspecialchars($h['service_type']) ?></td>
                    <td style="color:var(--text2);"><?= htmlspecialchars($h['customer_name']) ?></td>
                    <td style="color:var(--text3);"><?= date('M d, Y', strtotime($h['service_date'])) ?></td>
                    <td>
                        <?php if ($h['rating']): ?>
                            <span class="rating-stars">
                                <?= str_repeat('★', (int)$h['rating']) ?><?= str_repeat('☆', 5 - (int)$h['rating']) ?>
                            </span>
                        <?php else: ?>
                            <span style="color:var(--text3);font-size:.78rem;">Awaiting</span>
                        <?php endif; ?>
                    </td>
                    <td style="color:var(--accent);font-weight:600;">
                        <?= $h['amount'] ? '$'.number_format($h['amount'], 2) : '—' ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>
