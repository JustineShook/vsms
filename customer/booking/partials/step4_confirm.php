<!-- ══════════════ STEP 4: CONFIRM ══════════════ -->
<div class="step-panel" id="step4">
    <div class="section-label">Step 4 of 4</div>
    <div class="section-title">Confirm Your Booking</div>
    <div class="section-sub">Review everything before submitting.</div>

    <div class="confirm-card">
        <div class="confirm-header">
            <h3>Booking Summary</h3>
            <p>Please review your booking details carefully.</p>
        </div>
        <div class="confirm-body">
            <!-- Mechanic preview (filled by JS) -->
            <div class="confirm-mechanic" id="confirm-mechanic-preview"></div>

            <div class="confirm-row">
                <span class="label">
                    <i class="fas fa-wrench" style="margin-right:6px;color:var(--primary);"></i>Service Type
                </span>
                <span class="value" id="conf-service">—</span>
            </div>
            <div class="confirm-row">
                <span class="label">
                    <i class="fas fa-car" style="margin-right:6px;color:var(--primary);"></i>Vehicle
                </span>
                <span class="value" id="conf-vehicle">Not specified</span>
            </div>
            <div class="confirm-row">
                <span class="label">
                    <i class="fas fa-calendar" style="margin-right:6px;color:var(--primary);"></i>Date & Time
                </span>
                <span class="value" id="conf-date">—</span>
            </div>
            <div class="confirm-row">
                <span class="label">
                    <i class="fas fa-map-marker-alt" style="margin-right:6px;color:var(--primary);"></i>Location
                </span>
                <span class="value" id="conf-location">—</span>
            </div>
            <div class="confirm-row">
                <span class="label">
                    <i class="fas fa-comment" style="margin-right:6px;color:var(--primary);"></i>Description
                </span>
                <span class="value" id="conf-desc"
                      style="max-width:60%;word-break:break-word;">—</span>
            </div>
        </div>
    </div>

    <div class="alert alert-warning">
        <i class="fas fa-info-circle" style="margin-top:2px;flex-shrink:0;"></i>
        <span>Once submitted, the mechanic will receive your request and can accept or decline. You'll be notified immediately.</span>
    </div>

    <form method="POST" id="bookingForm">
        <input type="hidden" name="mechanic_id"         id="h-mechanic-id">
        <input type="hidden" name="vehicle_id"          id="h-vehicle-id">
        <input type="hidden" name="service_type"        id="h-service-type">
        <input type="hidden" name="problem_description" id="h-problem-desc">
        <input type="hidden" name="service_date"        id="h-service-date">
        <input type="hidden" name="latitude"            id="h-lat">
        <input type="hidden" name="longitude"           id="h-lng">
        <input type="hidden" name="confirm_booking"     value="1">

        <div class="action-row">
            <button type="button" class="btn-outline" onclick="goStep(3)">
                <i class="fas fa-arrow-left"></i> Back
            </button>
            <button type="submit" class="btn-primary">
                <i class="fas fa-paper-plane"></i> Submit Booking
            </button>
        </div>
    </form>
</div>
