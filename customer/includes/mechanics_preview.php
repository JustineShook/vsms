<?php
// includes/mechanics_preview.php

$stmt = $conn->prepare("
    SELECT m.id, m.full_name, m.profile_photo, m.workshop_name,
           m.experience_years, m.availability, m.verified,
           GROUP_CONCAT(ms.specialty_name SEPARATOR ', ') AS specialties,
           COALESCE(AVG(rr.rating), 0) AS avg_rating,
           COUNT(rr.id) AS review_count
    FROM mechanics m
    LEFT JOIN mechanic_specialties ms ON ms.mechanic_id = m.id
    LEFT JOIN ratings_reviews rr ON rr.mechanic_id = m.id
    WHERE m.verified = 'yes'
    GROUP BY m.id
    ORDER BY avg_rating DESC, review_count DESC
    LIMIT 4
");
$stmt->execute();
$mechanics = $stmt->fetchAll(PDO::FETCH_ASSOC);

function mechInitials2(string $name): string {
    $w = explode(' ', trim($name));
    return count($w) >= 2
        ? strtoupper(substr($w[0],0,1).substr($w[count($w)-1],0,1))
        : strtoupper(substr($name,0,2));
}
?>

<div class="card fade-up d3">
    <div class="card-head">
        <div class="card-title"><i class="fas fa-tools"></i> Top Mechanics</div>
        <a href="pages/mechanics.php" class="card-link">View all <i class="fas fa-arrow-right"></i></a>
    </div>

    <?php if (empty($mechanics)): ?>
    <div class="empty">
        <div class="empty-emoji">🔧</div>
        <div class="empty-title">No mechanics yet</div>
    </div>
    <?php else: ?>
        <?php foreach ($mechanics as $m):
            $mPhoto = $m['profile_photo'] ? '/VSMS/'.ltrim(str_replace('\\','/',$m['profile_photo']),'/') : null;
            $mInit  = mechInitials2($m['full_name']);
            $stars  = round((float)$m['avg_rating']);
        ?>
        <div class="mechanic-row">
            <div class="mech-avatar">
                <?php if ($mPhoto): ?>
                    <img src="<?= htmlspecialchars($mPhoto) ?>" alt="">
                <?php else: ?>
                    <?= $mInit ?>
                <?php endif; ?>
            </div>

            <div class="mech-info">
                <div class="mech-name"><?= htmlspecialchars($m['full_name']) ?></div>
                <div class="mech-spec"><?= htmlspecialchars($m['specialties'] ?: $m['workshop_name'] ?: 'General Mechanic') ?></div>
                <div class="mech-badges">
                    <?php if ($m['verified'] === 'yes'): ?>
                        <span class="mech-badge verified">✓ Verified</span>
                    <?php endif; ?>
                    <?php if ($m['availability'] === 'online'): ?>
                        <span class="mech-badge avail">● Online</span>
                    <?php endif; ?>
                    <?php if ($m['avg_rating'] > 0): ?>
                        <span class="mech-badge">⭐ <?= number_format((float)$m['avg_rating'],1) ?> (<?= $m['review_count'] ?>)</span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="mech-right">
                <div class="mech-from">From</div>
                <div class="mech-rate">₱40</div>
                <button class="btn btn-teal btn-sm" style="margin-top:.5rem;"
                        onclick="openBookingModal('General Checkup')">
                    Book
                </button>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
