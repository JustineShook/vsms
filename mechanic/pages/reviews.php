<?php
// pages/reviews.php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'mechanic') {
    header("Location: ../../auth/login.php");
    exit;
}
require_once __DIR__ . '/../../config/db.php';
include '../includes/header.php';

$stmt = $conn->prepare("
    SELECT rr.rating, rr.review_text, rr.created_at,
           c.full_name AS customer_name,
           sb.service_type
    FROM ratings_reviews rr
    JOIN customers c ON c.id = rr.customer_id
    JOIN service_bookings sb ON sb.id = rr.booking_id
    WHERE rr.mechanic_id = ?
    ORDER BY rr.created_at DESC
");
$stmt->execute([$mechanic_id]);
$reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);

$avg = count($reviews) ? round(array_sum(array_column($reviews, 'rating')) / count($reviews), 1) : 0;
$dist = [5=>0, 4=>0, 3=>0, 2=>0, 1=>0];
foreach ($reviews as $r) $dist[(int)$r['rating']]++;
?>

    <div class="page-content">

        <!-- Rating overview -->
        <div class="card fade-in" style="margin-bottom:1.5rem;">
            <div class="card-body" style="display:flex;gap:2.5rem;align-items:center;flex-wrap:wrap;">
                <div style="text-align:center;min-width:120px;">
                    <div style="font-family:'Syne',sans-serif;font-size:4rem;font-weight:800;color:var(--accent);line-height:1;">
                        <?= $avg ?: '—' ?>
                    </div>
                    <div class="rating-stars" style="font-size:1.2rem;">
                        <?php for ($i=1;$i<=5;$i++) echo $i <= round($avg) ? '★' : '☆'; ?>
                    </div>
                    <div style="font-size:.8rem;color:var(--text3);margin-top:.3rem;"><?= count($reviews) ?> reviews</div>
                </div>

                <div style="flex:1;min-width:200px;">
                    <?php for ($star=5;$star>=1;$star--): ?>
                    <?php $cnt = $dist[$star]; $pct = count($reviews) ? ($cnt/count($reviews))*100 : 0; ?>
                    <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:.6rem;">
                        <span style="font-size:.8rem;color:var(--text3);width:20px;text-align:right;"><?= $star ?>★</span>
                        <div style="flex:1;height:8px;background:var(--bg3);border-radius:99px;overflow:hidden;">
                            <div style="height:100%;width:<?= $pct ?>%;background:#fbbf24;border-radius:99px;"></div>
                        </div>
                        <span style="font-size:.75rem;color:var(--text3);width:20px;"><?= $cnt ?></span>
                    </div>
                    <?php endfor; ?>
                </div>
            </div>
        </div>

        <!-- Reviews list -->
        <div class="card fade-in">
            <div class="card-header">
                <div class="card-title"><i class="fas fa-star"></i> Customer Reviews</div>
            </div>

            <?php if (empty($reviews)): ?>
            <div class="empty-state">
                <div class="empty-icon">⭐</div>
                <div class="empty-title">No Reviews Yet</div>
                <div class="empty-sub">Complete jobs and customers will leave reviews here.</div>
            </div>
            <?php else: ?>
            <div style="padding:.5rem 0;">
                <?php foreach ($reviews as $rev): ?>
                <div style="padding:1.25rem 1.5rem;border-bottom:1px solid var(--border);">
                    <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:.5rem;">
                        <div>
                            <span style="font-weight:600;color:var(--text);"><?= htmlspecialchars($rev['customer_name']) ?></span>
                            <span style="font-size:.78rem;color:var(--text3);margin-left:.5rem;">· <?= htmlspecialchars($rev['service_type']) ?></span>
                        </div>
                        <div>
                            <span class="rating-stars">
                                <?= str_repeat('★', (int)$rev['rating']) ?><?= str_repeat('☆', 5-(int)$rev['rating']) ?>
                            </span>
                            <span style="font-size:.75rem;color:var(--text3);margin-left:.5rem;">
                                <?= date('M d, Y', strtotime($rev['created_at'])) ?>
                            </span>
                        </div>
                    </div>
                    <?php if ($rev['review_text']): ?>
                    <div style="font-size:.875rem;color:var(--text2);font-style:italic;">
                        "<?= htmlspecialchars($rev['review_text']) ?>"
                    </div>
                    <?php else: ?>
                    <div style="font-size:.8rem;color:var(--text3);">No written review.</div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>

<script>
document.getElementById("page-title").textContent = "Reviews";
document.getElementById("page-sub").textContent = "See what customers say about you";
</script>

<?php include '../includes/footer.php'; ?>
