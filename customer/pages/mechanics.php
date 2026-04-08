<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') { header("Location: ../../auth/login.php"); exit; }
require_once __DIR__ . '/../../config/db.php';
include '../includes/header.php';

$stmt = $conn->prepare("
    SELECT m.id, m.full_name, m.profile_photo, m.workshop_name,
           m.experience_years, m.availability, m.verified, m.phone,
           GROUP_CONCAT(DISTINCT ms.specialty_name ORDER BY ms.specialty_name SEPARATOR ', ') AS specialties,
           COALESCE(ROUND(AVG(rr.rating),1),0) AS avg_rating,
           COUNT(DISTINCT rr.id) AS review_count,
           COUNT(DISTINCT sb.id) AS jobs_done
    FROM mechanics m
    LEFT JOIN mechanic_specialties ms ON ms.mechanic_id = m.id
    LEFT JOIN ratings_reviews rr ON rr.mechanic_id = m.id
    LEFT JOIN service_bookings sb ON sb.mechanic_id = m.id AND sb.status IN ('completed','rated')
    WHERE m.verified = 'yes'
    GROUP BY m.id
    ORDER BY avg_rating DESC, jobs_done DESC
");
$stmt->execute();
$mechanics = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="main">
    <div class="card fade-up">
        <div class="card-head">
            <div class="card-title"><i class="fas fa-tools"></i> Find a Mechanic</div>
            <span style="font-size:.8rem;color:var(--text3);"><?= count($mechanics) ?> verified mechanic<?= count($mechanics)!=1?'s':'' ?></span>
        </div>

        <?php if (empty($mechanics)): ?>
        <div class="empty">
            <div class="empty-emoji">🔧</div>
            <div class="empty-title">No mechanics available</div>
        </div>
        <?php else: ?>
            <?php foreach ($mechanics as $m):
                $mPhoto = $m['profile_photo'] ? '/VSMS/'.ltrim(str_replace('\\','/',$m['profile_photo']),'/') : null;
                $mInit  = strtoupper(substr($m['full_name'],0,2));
            ?>
            <div class="mechanic-row">
                <div class="mech-avatar" style="width:52px;height:52px;font-size:1.05rem;">
                    <?php if ($mPhoto): ?><img src="<?= htmlspecialchars($mPhoto) ?>" alt="">
                    <?php else: ?><?= $mInit ?><?php endif; ?>
                </div>

                <div class="mech-info">
                    <div class="mech-name"><?= htmlspecialchars($m['full_name']) ?></div>
                    <div class="mech-spec">
                        <?= htmlspecialchars($m['specialties'] ?: ($m['workshop_name'] ?: 'General Mechanic')) ?>
                        <?php if ($m['experience_years']): ?>
                            · <?= $m['experience_years'] ?>yr<?= $m['experience_years']!=1?'s':'' ?> exp
                        <?php endif; ?>
                    </div>
                    <div class="mech-badges">
                        <span class="mech-badge verified">✓ Verified</span>
                        <?php if ($m['availability']==='online'): ?>
                        <span class="mech-badge avail">● Online Now</span>
                        <?php endif; ?>
                        <?php if ($m['avg_rating'] > 0): ?>
                        <span class="mech-badge">⭐ <?= $m['avg_rating'] ?> (<?= $m['review_count'] ?>)</span>
                        <?php endif; ?>
                        <?php if ($m['jobs_done'] > 0): ?>
                        <span class="mech-badge">🔧 <?= $m['jobs_done'] ?>+ jobs</span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="mech-right">
                    <div class="mech-from">From</div>
                    <div class="mech-rate">₱40</div>
                    <button class="btn btn-teal btn-sm" style="margin-top:.5rem;"
                            onclick="openBookingModal('General Checkup')">
                        Book Now
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
