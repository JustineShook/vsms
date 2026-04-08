<!-- ══════════════ STEP 2: BOOKING DETAILS ══════════════ -->
<div class="step-panel" id="step2">
    <div class="section-label">Step 2 of 4</div>
    <div class="section-title">Booking Details</div>
    <div class="section-sub">Tell us a bit more and set your preferred schedule.</div>

    <div class="detail-card">
        <div class="form-row">
            <div class="form-group">
                <label>Service Type <span>*</span></label>
                <input type="text" id="display-service-type" class="form-control" readonly
                       style="background:#f0f2ff;color:var(--primary);font-weight:700;">
            </div>
            <div class="form-group">
                <label>Your Vehicle <span>*</span></label>
                <select id="vehicle-select" class="form-control" onchange="clearError('vehicle-select','err-vehicle')">
                    <option value="">— Select your vehicle —</option>
                    <?php foreach ($vehicles as $v): ?>
                    <option value="<?= $v['id'] ?>">
                        <?= htmlspecialchars($v['brand'] . ' ' . $v['model']) ?>
                        (<?= htmlspecialchars($v['plate_number'] ?? 'No plate') ?>)
                    </option>
                    <?php endforeach; ?>
                </select>
                <div class="field-error" id="err-vehicle" style="display:none;">
                    <i class="fas fa-exclamation-circle"></i> Please select a vehicle.
                </div>
            </div>
        </div>

        <div class="form-group">
            <label>Problem Description</label>
            <textarea id="problem-desc" class="form-control"
                      placeholder="Describe what's wrong with your vehicle..."></textarea>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Preferred Date & Time <span>*</span></label>
                <input type="datetime-local" id="service-date" class="form-control"
                       min="<?= date('Y-m-d\TH:i') ?>"
                       onchange="clearError('service-date','err-date')">
                <div class="field-error" id="err-date" style="display:none;">
                    <i class="fas fa-exclamation-circle"></i> Please select a date and time.
                </div>
            </div>
            <div class="form-group">
                <label>Your Location</label>
                <input type="text" id="location-display" class="form-control"
                       placeholder="Auto-detecting..." readonly>
                <button class="geo-btn" onclick="detectLocation()">
                    <i class="fas fa-crosshairs"></i> Use my current location
                </button>
            </div>
        </div>
    </div>

    <div class="action-row">
        <button class="btn-outline" onclick="goStep(1)">
            <i class="fas fa-arrow-left"></i> Back
        </button>
        <button class="btn-primary" onclick="validateStep2()">
            Find Mechanics <i class="fas fa-search"></i>
        </button>
    </div>
</div>