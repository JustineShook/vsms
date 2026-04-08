<?php
// includes/active_job.php
// Shows the mechanic's current in-progress / on-the-way job prominently.

$stmt = $conn->prepare("
    SELECT sb.id, sb.service_type, sb.status, sb.service_date,
           sb.problem_description, sb.latitude, sb.longitude,
           c.full_name AS customer_name, c.phone AS customer_phone,
           cv.brand, cv.model, cv.year, cv.plate_number, cv.vehicle_type
    FROM service_bookings sb
    JOIN customers c ON c.id = sb.customer_id
    LEFT JOIN customer_vehicles cv ON cv.id = sb.vehicle_id
    WHERE sb.mechanic_id = ?
      AND sb.status IN ('accepted','on_the_way','arrived','in_progress')
    ORDER BY sb.service_date ASC
    LIMIT 1
");
$stmt->execute([$mechanic_id]);
$active = $stmt->fetch(PDO::FETCH_ASSOC);

// Status labels and next actions
$status_map = [
    'accepted'    => ['label' => 'Accepted',       'next_label' => 'I\'m On The Way', 'next_status' => 'on_the_way', 'badge' => 'badge-accepted'],
    'on_the_way'  => ['label' => 'On The Way',      'next_label' => 'I\'ve Arrived',   'next_status' => 'arrived',    'badge' => 'badge-on_way'],
    'arrived'     => ['label' => 'Arrived',          'next_label' => 'Start Service',   'next_status' => 'in_progress','badge' => 'badge-accepted'],
    'in_progress' => ['label' => 'In Progress',      'next_label' => 'Mark Complete',   'next_status' => 'completed',  'badge' => 'badge-progress'],
];
?>

<?php if ($active): ?>
<?php $map = $status_map[$active['status']] ?? []; ?>

<div class="active-job-card fade-in" style="margin-bottom:1.5rem;">
    <div class="active-job-header">
        <div>
            <div class="active-job-service">
                <i class="fas fa-tools" style="color:var(--accent);margin-right:.4rem;"></i>
                <?= htmlspecialchars($active['service_type']) ?>
            </div>
            <div class="active-job-customer">
                Customer: <strong><?= htmlspecialchars($active['customer_name']) ?></strong>
                <?php if ($active['customer_phone']): ?>
                    · <?= htmlspecialchars($active['customer_phone']) ?>
                <?php endif; ?>
            </div>
        </div>
        <span class="badge <?= $map['badge'] ?? 'badge-pending' ?>">
            ● <?= $map['label'] ?? ucfirst($active['status']) ?>
        </span>
    </div>

    <div class="active-job-meta">
        <?php if ($active['brand']): ?>
        <span class="job-meta-chip">
            <i class="fas fa-car"></i>
            <?= htmlspecialchars(trim($active['year'].' '.$active['brand'].' '.$active['model'])) ?>
            <?php if ($active['plate_number']): ?>
                (<?= htmlspecialchars($active['plate_number']) ?>)
            <?php endif; ?>
        </span>
        <?php endif; ?>
        <span class="job-meta-chip">
            <i class="fas fa-calendar"></i>
            <?= date('M d, Y', strtotime($active['service_date'])) ?>
        </span>
        <?php if ($active['problem_description']): ?>
        <span class="job-meta-chip">
            <i class="fas fa-comment"></i>
            <?= htmlspecialchars(substr($active['problem_description'], 0, 60)) ?>…
        </span>
        <?php endif; ?>
    </div>

    <div class="active-job-actions">
        <?php if (!empty($map['next_status'])): ?>
        <button class="btn btn-primary" onclick="updateBookingStatus(<?= $active['id'] ?>, '<?= $map['next_status'] ?>')">
            <i class="fas fa-arrow-right"></i> <?= $map['next_label'] ?>
        </button>
        <?php endif; ?>

        <?php if ($active['latitude'] && $active['longitude']): ?>
        <a href="https://www.google.com/maps/dir/?api=1&destination=<?= $active['latitude'] ?>,<?= $active['longitude'] ?>"
           target="_blank" class="btn btn-ghost">
            <i class="fas fa-map-marker-alt"></i> Navigate
        </a>
        <?php endif; ?>
    </div>
</div>

<?php else: ?>

<div style="background:var(--card);border:1px solid var(--border);border-radius:var(--radius);
     padding:1.25rem 1.5rem;margin-bottom:1.5rem;display:flex;align-items:center;gap:.875rem;opacity:.6;">
    <i class="fas fa-moon" style="color:var(--text3);font-size:1.1rem;"></i>
    <span style="font-size:.875rem;color:var(--text3);">No active job right now. Waiting for the next booking…</span>
</div>

<?php endif; ?>
