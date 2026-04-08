<?php // includes/footer.php ?>

    </div><!-- /.main -->
</div><!-- /.layout -->

<!-- Toast stack -->
<div class="toast-stack" id="toastStack"></div>

<!-- Emergency modal -->
<div class="modal-overlay" id="emergencyOverlay">
    <div class="modal" style="max-width:600px;">
        <div class="modal-head">
            <h3>🚨 Emergency Assistance</h3>
            <button class="modal-close" id="closeEmergencyBtn"><i class="fas fa-times"></i></button>
        </div>
        <div class="modal-body">
            <p style="font-size:.82rem;color:var(--text3);margin-bottom:1rem;">
                Click the map to pin your exact location, or we'll use your GPS automatically.
            </p>
            <div id="eMap"></div>
            <form id="emergencyForm" method="POST">
                <input type="hidden" name="latitude"  id="eLat">
                <input type="hidden" name="longitude" id="eLng">

                <div class="form-group">
                    <label class="form-label">Your Vehicle <span style="color:var(--red);">*</span></label>
                    <select name="vehicle_id" id="eVehicle" class="form-select" required>
                        <option value="">— Select vehicle —</option>
                        <?php
                        if (!isset($conn)) require_once __DIR__ . '/../../config/db.php';
                        if (!isset($customer_id)) {
                            session_start();
                            $uid = (int)$_SESSION['user_id'];
                            $sc = $conn->prepare("SELECT id FROM customers WHERE user_id=?");
                            $sc->execute([$uid]);
                            $customer_id = (int)$sc->fetchColumn();
                        }
                        $vs = $conn->prepare("SELECT id,vehicle_type,brand,model,year,plate_number FROM customer_vehicles WHERE customer_id=?");
                        $vs->execute([$customer_id]);
                        foreach ($vs->fetchAll(PDO::FETCH_ASSOC) as $v):
                            $lbl = trim($v['year'].' '.$v['vehicle_type'].' '.$v['brand'].' '.$v['model']);
                            if ($v['plate_number']) $lbl .= ' ('.$v['plate_number'].')';
                        ?>
                            <option value="<?= $v['id'] ?>"><?= htmlspecialchars($lbl) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Describe the issue <span style="color:var(--red);">*</span></label>
                    <textarea name="issue_description" class="form-textarea"
                              placeholder="e.g. Car won't start, flat tire, engine overheating…" required></textarea>
                </div>
            </form>
        </div>
        <div class="modal-foot">
            <button class="btn btn-ghost" id="closeEmergencyBtn2">Cancel</button>
            <button class="btn btn-red" id="submitEmergency">
                <i class="fas fa-paper-plane"></i> Send Request
            </button>
        </div>
    </div>
</div>

<!-- Booking modal -->
<div class="modal-overlay" id="bookingOverlay">
    <div class="modal">
        <div class="modal-head">
            <h3 id="bookingModalTitle">Book a Service</h3>
            <button class="modal-close" id="closeBookingBtn"><i class="fas fa-times"></i></button>
        </div>
        <div class="modal-body">
            <form id="bookingForm">
                <div class="form-group">
                    <label class="form-label">Service Type</label>
                    <input type="text" id="bServiceType" class="form-input" readonly
                           style="background:var(--teal-pale);color:var(--teal);font-weight:600;">
                </div>

                <div class="form-group">
                    <label class="form-label">Select Vehicle</label>
                    <select id="bVehicle" class="form-select">
                        <option value="">— No vehicle / Walk-in —</option>
                        <?php
                        $vs2 = $conn->prepare("SELECT id,vehicle_type,brand,model,year,plate_number FROM customer_vehicles WHERE customer_id=?");
                        $vs2->execute([$customer_id]);
                        foreach ($vs2->fetchAll(PDO::FETCH_ASSOC) as $v2):
                            $lbl2 = trim($v2['year'].' '.$v2['brand'].' '.$v2['model']);
                            if ($v2['plate_number']) $lbl2 .= ' ('.$v2['plate_number'].')';
                        ?>
                            <option value="<?= $v2['id'] ?>"><?= htmlspecialchars($lbl2) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Preferred Date & Time</label>
                    <input type="datetime-local" id="bDate" class="form-input"
                           min="<?= date('Y-m-d\TH:i') ?>">
                </div>

                <div class="form-group">
                    <label class="form-label">Describe the problem (optional)</label>
                    <textarea id="bDescription" class="form-textarea"
                              placeholder="Any details that help the mechanic prepare…"></textarea>
                </div>
            </form>
        </div>
        <div class="modal-foot">
            <button class="btn btn-ghost" id="closeBookingBtn2">Cancel</button>
            <button class="btn btn-teal" id="submitBooking">
                <i class="fas fa-calendar-check"></i> Confirm Booking
            </button>
        </div>
    </div>
</div>

<!-- Rating modal -->
<div class="modal-overlay" id="ratingOverlay">
    <div class="modal" style="max-width:420px;">
        <div class="modal-head">
            <h3>⭐ Rate Your Service</h3>
            <button class="modal-close" id="closeRatingBtn"><i class="fas fa-times"></i></button>
        </div>
        <div class="modal-body">
            <input type="hidden" id="rBookingId">
            <input type="hidden" id="rMechanicId">

            <p style="font-size:.875rem;color:var(--text2);margin-bottom:1.25rem;" id="rServiceInfo">
                How was your service experience?
            </p>

            <!-- Star picker -->
            <div style="display:flex;gap:.5rem;justify-content:center;margin-bottom:1.25rem;" id="starPicker">
                <?php for($s=1;$s<=5;$s++): ?>
                <button type="button" class="star-btn"
                        data-val="<?= $s ?>"
                        style="font-size:2rem;background:none;border:none;cursor:pointer;
                               color:#d1d5db;transition:color .15s,transform .15s;"
                        onmouseenter="hoverStars(<?= $s ?>)"
                        onmouseleave="resetStars()"
                        onclick="selectStar(<?= $s ?>)">★</button>
                <?php endfor; ?>
            </div>

            <div class="form-group">
                <label class="form-label">Leave a review (optional)</label>
                <textarea id="rReviewText" class="form-textarea" placeholder="Tell others about your experience…"></textarea>
            </div>
        </div>
        <div class="modal-foot">
            <button class="btn btn-ghost" id="closeRatingBtn2">Skip</button>
            <button class="btn btn-teal" id="submitRating">
                <i class="fas fa-star"></i> Submit Rating
            </button>
        </div>
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="<?= str_contains($_SERVER['PHP_SELF'], '/pages/') ? '../js/dashboard.js' : 'js/dashboard.js' ?>"></script>
</body>
</html>
