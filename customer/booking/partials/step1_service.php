<!-- ══════════════ STEP 1: SERVICE TYPE ══════════════ -->
<div class="step-panel active" id="step1">
    <div class="section-label">Step 1 of 4</div>
    <div class="section-title">What service do you need?</div>
    <div class="section-sub">Pick the type that best describes your vehicle issue.</div>

    <div class="service-grid">
        <?php foreach ($service_types as $name => $meta): ?>
        <div class="service-card"
             data-service="<?= htmlspecialchars($name) ?>"
             onclick="selectService(this)">
            <div class="check-badge"><i class="fas fa-check"></i></div>
            <div class="svc-icon" style="color:<?= $meta['color'] ?>">
                <i class="fas <?= $meta['icon'] ?>"></i>
            </div>
            <div class="svc-name"><?= htmlspecialchars($name) ?></div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="action-row">
        <button class="btn-primary" onclick="goStep(2)"
                id="btn-step1-next" disabled>
            Next: Add Details <i class="fas fa-arrow-right"></i>
        </button>
    </div>
</div>
