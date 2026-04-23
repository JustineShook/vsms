<?php // includes/footer.php ?>

    </div><!-- /.main -->
</div><!-- /.layout -->

<!-- Toast stack -->
<div class="toast-stack" id="toastStack"></div>

<!-- Emergency modal (self-contained: markup + CSS + JS all inside) -->
<?php require_once __DIR__ . '/emergency_request.php'; ?>

<!-- Book Service Modal (4-step) -->
<div class="modal-overlay" id="bookServiceOverlay">
    <div class="modal" style="max-width:760px;width:95vw;">
        <div class="modal-head">
            <h3>🔧 Book a Service</h3>
            <button class="modal-close" id="closeBookServiceBtn"><i class="fas fa-times"></i></button>
        </div>
        <div class="modal-body" style="padding:1.5rem;max-height:75vh;overflow-y:auto;">

            <!-- Stepper -->
            <div class="bk-stepper">
                <div class="bk-step active" id="bk-stp1"><span class="bk-step-num">1</span><span>Vehicle</span></div>
                <div class="bk-step-line" id="bk-line1"></div>
                <div class="bk-step" id="bk-stp2"><span class="bk-step-num">2</span><span>Service</span></div>
                <div class="bk-step-line" id="bk-line2"></div>
                <div class="bk-step" id="bk-stp3"><span class="bk-step-num">3</span><span>Mechanic</span></div>
                <div class="bk-step-line" id="bk-line3"></div>
                <div class="bk-step" id="bk-stp4"><span class="bk-step-num">4</span><span>Details</span></div>
            </div>

            <!-- STEP 1 -->
            <div class="bk-panel active" id="bk-panel1">
                <p class="bk-hint">What type of vehicle needs service?</p>
                <div class="bk-vtype-grid">
                    <div class="bk-vtype-card" data-type="CAR"><span class="bk-vtype-icon">🚗</span><span class="bk-vtype-label">Car</span></div>
                    <div class="bk-vtype-card" data-type="MOTORCYCLE"><span class="bk-vtype-icon">🏍️</span><span class="bk-vtype-label">Motorcycle</span></div>
                    <div class="bk-vtype-card" data-type="TRUCK"><span class="bk-vtype-icon">🚛</span><span class="bk-vtype-label">Truck</span></div>
                    <div class="bk-vtype-card" data-type="VAN"><span class="bk-vtype-icon">🚐</span><span class="bk-vtype-label">Van</span></div>
                    <div class="bk-vtype-card" data-type="BUS"><span class="bk-vtype-icon">🚌</span><span class="bk-vtype-label">Bus</span></div>
                    <div class="bk-vtype-card" data-type="SUV"><span class="bk-vtype-icon">🚙</span><span class="bk-vtype-label">SUV</span></div>
                </div>
                <?php
                $myVeh = $conn->prepare("SELECT id,vehicle_type,brand,model,plate_number FROM customer_vehicles WHERE customer_id=?");
                $myVeh->execute([$customer_id]);
                $myVehicles = $myVeh->fetchAll(PDO::FETCH_ASSOC);
                if (!empty($myVehicles)):
                ?>
                <div style="margin-top:1.2rem;">
                    <div class="bk-section-label">My Vehicles <span style="color:var(--text3);font-weight:400;font-size:.75rem;">(quick-select)</span></div>
                    <div id="bk-vehicle-chips">
                        <?php foreach ($myVehicles as $mv): ?>
                        <span class="bk-chip" data-vid="<?= $mv['id'] ?>" data-vtype="<?= strtoupper($mv['vehicle_type']) ?>">
                            <?= htmlspecialchars($mv['brand'].' '.$mv['model']) ?>
                            <small>(<?= htmlspecialchars($mv['plate_number']) ?>)</small>
                        </span>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
                <div class="bk-foot">
                    <button class="btn btn-teal" id="bk-btn1next" disabled>Next: Choose Service →</button>
                </div>
            </div>

            <!-- STEP 2 -->
            <div class="bk-panel" id="bk-panel2">
                <p class="bk-hint">Select the service you need <span id="bk-svc-for" style="color:var(--teal);font-weight:600;"></span></p>
                <div id="bk-service-list"><div class="bk-loading"><div class="bk-spinner"></div></div></div>
                <div class="bk-foot">
                    <button class="btn btn-ghost" id="bk-btn2back">← Back</button>
                    <button class="btn btn-teal" id="bk-btn2next" disabled>Next: Pick Mechanic →</button>
                </div>
            </div>

            <!-- STEP 3 -->
            <div class="bk-panel" id="bk-panel3">
                <p class="bk-hint">Available mechanics <span id="bk-mech-for" style="color:var(--teal);font-weight:600;"></span></p>
                <div id="bk-mechanic-list"><div class="bk-loading"><div class="bk-spinner"></div></div></div>
                <div class="bk-foot">
                    <button class="btn btn-ghost" id="bk-btn3back">← Back</button>
                    <button class="btn btn-teal" id="bk-btn3next" disabled>Next: Details →</button>
                </div>
            </div>

            <!-- STEP 4 -->
            <div class="bk-panel" id="bk-panel4">
                <div id="bk-summary" style="background:var(--bg2,#f8fafc);border-radius:10px;padding:1rem;margin-bottom:1.2rem;font-size:.9rem;"></div>
                <div class="form-group">
                    <label class="form-label">Preferred Date & Time <span style="color:var(--red)">*</span></label>
                    <input type="datetime-local" id="bk-date" class="form-input" min="<?= date('Y-m-d\TH:i') ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Problem Description <span style="color:var(--red)">*</span></label>
                    <textarea id="bk-desc" class="form-textarea" placeholder="Describe the issue in detail…" required></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">📍 Your Location <span style="color:var(--text3);font-weight:400;">(optional)</span></label>
                    <div style="display:flex;gap:.5rem;flex-wrap:wrap;">
                        <input type="number" step="any" id="bk-lat" class="form-input" placeholder="Latitude" style="flex:1;min-width:120px;">
                        <input type="number" step="any" id="bk-lng" class="form-input" placeholder="Longitude" style="flex:1;min-width:120px;">
                        <button type="button" id="bk-gps" class="btn btn-ghost" style="white-space:nowrap;">📡 GPS</button>
                    </div>
                    <div id="bk-gps-status" style="font-size:.78rem;color:var(--text3);margin-top:.3rem;"></div>
                </div>
                <div class="bk-foot">
                    <button class="btn btn-ghost" id="bk-btn4back">← Back</button>
                    <button class="btn btn-teal" id="bk-submit"><i class="fas fa-calendar-check"></i> Confirm Booking</button>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
/* ── Shared modal overlay base (supports both .open and .active) ── */
.modal-overlay {
    display: none;
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0, 0, 0, 0.75);
    backdrop-filter: blur(5px);
    z-index: 9998;
    align-items: center;
    justify-content: center;
    padding: 20px;
    box-sizing: border-box;
}
/* Booking modal & rating modal use .open */
.modal-overlay.open   { display: flex; }
/* Emergency modal uses .active (scoped in emergency_request.php) */
.modal-overlay.active { display: flex; }

.bk-stepper{display:flex;align-items:center;margin-bottom:1.5rem;}
.bk-step{display:flex;align-items:center;gap:.4rem;font-size:.78rem;font-weight:600;color:var(--text3,#94a3b8);text-transform:uppercase;letter-spacing:.05em;transition:color .3s;}
.bk-step.active{color:var(--teal,#0d9488);}.bk-step.done{color:#22c55e;}
.bk-step-num{width:24px;height:24px;border-radius:50%;border:2px solid currentColor;display:flex;align-items:center;justify-content:center;font-size:.75rem;font-weight:700;flex-shrink:0;transition:all .3s;}
.bk-step.active .bk-step-num,.bk-step.done .bk-step-num{background:currentColor;color:#fff;}
.bk-step-line{flex:1;height:2px;background:var(--border,#e2e8f0);margin:0 .4rem;transition:background .3s;min-width:12px;}
.bk-step-line.done{background:#22c55e;}
.bk-panel{display:none;}.bk-panel.active{display:block;animation:bkFadeUp .35s ease both;}
@keyframes bkFadeUp{from{opacity:0;transform:translateY(12px)}to{opacity:1;transform:translateY(0)}}
.bk-hint{font-size:.875rem;color:var(--text2,#64748b);margin-bottom:1rem;}
.bk-foot{display:flex;gap:.6rem;justify-content:flex-end;margin-top:1.2rem;}
.bk-vtype-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(100px,1fr));gap:.75rem;}
.bk-vtype-card{border:2px solid var(--border,#e2e8f0);border-radius:10px;padding:1rem .6rem;text-align:center;cursor:pointer;transition:all .2s;background:var(--surface,#fff);}
.bk-vtype-card:hover{border-color:var(--teal,#0d9488);transform:translateY(-2px);}
.bk-vtype-card.active{border-color:var(--teal,#0d9488);background:var(--teal-pale,#f0fdfa);}
.bk-vtype-icon{font-size:1.8rem;display:block;margin-bottom:.4rem;}.bk-vtype-label{font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;}
.bk-section-label{font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:var(--text3,#94a3b8);margin-bottom:.6rem;}
#bk-vehicle-chips{display:flex;flex-wrap:wrap;gap:.4rem;}
.bk-chip{display:inline-flex;align-items:center;gap:.35rem;border:2px solid var(--border,#e2e8f0);border-radius:999px;padding:.3rem .85rem;cursor:pointer;font-size:.82rem;transition:all .2s;background:var(--surface,#fff);}
.bk-chip:hover{border-color:var(--teal,#0d9488);}.bk-chip.active{border-color:var(--teal,#0d9488);background:var(--teal-pale,#f0fdfa);color:var(--teal,#0d9488);font-weight:600;}
.bk-service-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:.6rem;}
.bk-service-item{border:2px solid var(--border,#e2e8f0);border-radius:8px;padding:.75rem .9rem;cursor:pointer;font-size:.88rem;transition:all .2s;background:var(--surface,#fff);}
.bk-service-item:hover{border-color:var(--teal,#0d9488);}.bk-service-item.active{border-color:var(--teal,#0d9488);background:var(--teal-pale,#f0fdfa);color:var(--teal,#0d9488);font-weight:600;}
.bk-mech-card{border:2px solid var(--border,#e2e8f0);border-radius:10px;padding:1rem;cursor:pointer;display:flex;align-items:center;gap:1rem;transition:all .2s;background:var(--surface,#fff);margin-bottom:.6rem;}
.bk-mech-card:hover{border-color:var(--teal,#0d9488);transform:translateX(3px);}.bk-mech-card.active{border-color:var(--teal,#0d9488);background:var(--teal-pale,#f0fdfa);}
.bk-mech-avatar{width:48px;height:48px;border-radius:50%;background:var(--border,#e2e8f0);flex-shrink:0;overflow:hidden;display:flex;align-items:center;justify-content:center;font-size:1.3rem;}
.bk-mech-avatar img{width:100%;height:100%;object-fit:cover;}.bk-mech-info{flex:1;min-width:0;}
.bk-mech-name{font-weight:700;font-size:.95rem;}.bk-mech-shop{font-size:.8rem;color:var(--text3,#94a3b8);margin-top:.1rem;}
.bk-mech-meta{display:flex;flex-wrap:wrap;gap:.4rem;margin-top:.4rem;}
.bk-badge{font-size:.68rem;font-weight:600;padding:.2rem .6rem;border-radius:999px;border:1px solid;}
.bk-badge-online{background:rgba(34,197,94,.1);color:#16a34a;border-color:rgba(34,197,94,.3);}
.bk-badge-offline{background:rgba(148,163,184,.1);color:#94a3b8;border-color:#e2e8f0;}
.bk-badge-exp{background:rgba(13,148,136,.1);color:var(--teal,#0d9488);border-color:rgba(13,148,136,.25);}
.bk-stars{color:#f59e0b;font-size:.8rem;}
.bk-mech-check{width:20px;height:20px;border-radius:50%;border:2px solid var(--border,#e2e8f0);flex-shrink:0;display:flex;align-items:center;justify-content:center;transition:all .2s;}
.bk-mech-card.active .bk-mech-check{border-color:var(--teal,#0d9488);background:var(--teal,#0d9488);}
.bk-mech-card.active .bk-mech-check::after{content:"✓";font-size:.65rem;color:#fff;font-weight:900;}
.bk-summary-row{display:flex;justify-content:space-between;padding:.5rem 0;border-bottom:1px solid var(--border,#e2e8f0);font-size:.88rem;}
.bk-summary-row:last-child{border-bottom:none;}.bk-summary-label{color:var(--text3,#94a3b8);}.bk-summary-value{font-weight:600;text-align:right;}
.bk-loading{display:flex;justify-content:center;padding:2rem;}
.bk-spinner{width:20px;height:20px;border:3px solid var(--border,#e2e8f0);border-top-color:var(--teal,#0d9488);border-radius:50%;animation:bkSpin .6s linear infinite;}
@keyframes bkSpin{to{transform:rotate(360deg)}}
.bk-empty{text-align:center;padding:2rem;color:var(--text3,#94a3b8);font-size:.9rem;}
@media(max-width:480px){.bk-vtype-grid{grid-template-columns:repeat(3,1fr);}.bk-step span:not(.bk-step-num){display:none;}}
</style>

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

<script src="<?= str_contains($_SERVER['PHP_SELF'], '/pages/') ? '../js/dashboard.js' : 'js/dashboard.js' ?>"></script>

</body>
</html>