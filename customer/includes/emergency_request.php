<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($conn)) require_once __DIR__ . "/../../config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$em_user_id = (int) $_SESSION['user_id'];
if (!isset($customer_id)) {
    $cq = $conn->prepare("SELECT id FROM customers WHERE user_id = ?");
    $cq->execute([$em_user_id]);
    $customer_id = (int) $cq->fetchColumn();
}

$vehicles = [];
try {
    $vehicles_stmt = $conn->prepare("
        SELECT id, vehicle_type, brand, model, year, plate_number
        FROM customer_vehicles WHERE customer_id = ?
    ");
    $vehicles_stmt->execute([$customer_id]);
    $vehicles = $vehicles_stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {}

$price_map    = [];
$services_map = [];

try {
    $prices_stmt = $conn->query("
        SELECT vst.vehicle_type, st.service_name, vst.base_price
        FROM vehicle_service_types vst
        JOIN service_types st ON st.id = vst.service_type_id
        ORDER BY vst.vehicle_type, vst.base_price
    ");
    if ($prices_stmt) {
        while ($row = $prices_stmt->fetch(PDO::FETCH_ASSOC)) {
            $vt = strtoupper($row['vehicle_type']);
            $p  = (float)$row['base_price'];
            if (!isset($price_map[$vt])) {
                $price_map[$vt] = ['min' => $p, 'max' => $p];
            } else {
                if ($p < $price_map[$vt]['min']) $price_map[$vt]['min'] = $p;
                if ($p > $price_map[$vt]['max']) $price_map[$vt]['max'] = $p;
            }
            $services_map[$vt][] = ['name' => $row['service_name'], 'price' => $p];
        }
    }
} catch (Exception $e) {}

$price_map_json    = json_encode($price_map    ?: (object)[]);
$services_map_json = json_encode($services_map ?: (object)[]);

$vtype_map = [];
foreach ($vehicles as $v) {
    $vtype_map[$v['id']] = strtoupper($v['vehicle_type']);
}
$vtype_map_json = json_encode($vtype_map ?: (object)[]);
?>

<!-- ════════════════════════════════════════════════════
     EMERGENCY MODAL MARKUP
════════════════════════════════════════════════════ -->
<div id="emergencyModalOverlay">
    <div class="em-modal">

        <!-- Red top accent bar -->
        <div class="em-accent-bar"></div>

        <!-- Header -->
        <div class="em-modal-head">
            <div class="em-head-left">
                <div class="em-head-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                        <line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>
                    </svg>
                </div>
                <div>
                    <h2>Emergency Request</h2>
                    <p>We'll dispatch the nearest mechanic to your location</p>
                </div>
            </div>
            <button class="em-close-btn" id="closeEmergencyModal" aria-label="Close">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M18 6L6 18M6 6l12 12"/></svg>
            </button>
        </div>

        <!-- Scrollable body -->
        <div class="em-modal-body">

            <div id="emergencyAlertBox"></div>

            <form id="emergencyForm" autocomplete="off">
                <input type="hidden" id="em_latitude">
                <input type="hidden" id="em_longitude">

                <!-- ① Location -->
                <div class="em-section">
                    <div class="em-section-label">
                        <span class="em-step-badge">1</span>
                        Your Location
                    </div>
                    <div class="em-location-row" id="em-location-strip">
                        <div class="em-location-icon" id="em-loc-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/>
                            </svg>
                        </div>
                        <div class="em-location-text">
                            <strong id="em-location-status">Detecting your location…</strong>
                            <span id="em-location-coords">Please allow GPS access for faster dispatch</span>
                        </div>
                        <button type="button" class="em-ghost-btn" id="em-gps-btn">📡 Refresh GPS</button>
                    </div>
                    <div id="em-manual-wrap" style="display:none; margin-top:.75rem;">
                        <div class="em-coord-grid">
                            <div class="em-field">
                                <label class="em-label">Latitude</label>
                                <input type="number" step="any" id="em_lat_manual" class="em-input" placeholder="e.g. 10.3157">
                            </div>
                            <div class="em-field">
                                <label class="em-label">Longitude</label>
                                <input type="number" step="any" id="em_lng_manual" class="em-input" placeholder="e.g. 123.8854">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="em-divider"></div>

                <!-- ② Service Type -->
                <div class="em-section">
                    <div class="em-section-label">
                        <span class="em-step-badge">2</span>
                        Type of Assistance <span class="em-req">*</span>
                    </div>
                    <div class="em-stype-grid">
                        <label class="em-stype-card" id="card-onsite">
                            <input type="radio" name="service_type" value="on-site" hidden>
                            <div class="em-stype-icon-wrap">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z"/>
                                </svg>
                            </div>
                            <strong class="em-stype-title">On-Site Repair</strong>
                            <span class="em-stype-desc">Mechanic comes to your location to fix the issue</span>
                            <span class="em-stype-check">✓</span>
                        </label>
                        <label class="em-stype-card" id="card-towing">
                            <input type="radio" name="service_type" value="towing" hidden>
                            <div class="em-stype-icon-wrap">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="1" y="3" width="15" height="13" rx="1"/><path d="M16 8h3l3 5v3h-6V8z"/>
                                    <circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/>
                                </svg>
                            </div>
                            <strong class="em-stype-title">Towing Service</strong>
                            <span class="em-stype-desc">Your vehicle is towed to the nearest workshop</span>
                            <span class="em-stype-check">✓</span>
                        </label>
                    </div>
                </div>

                <div class="em-divider"></div>

                <!-- ③ Vehicle & Service -->
                <div class="em-section">
                    <div class="em-section-label">
                        <span class="em-step-badge">3</span>
                        Vehicle &amp; Service <span class="em-req">*</span>
                    </div>
                    <div class="em-two-col">
                        <div class="em-field">
                            <label class="em-label" for="emVehicleSelect">Your Vehicle</label>
                            <div class="em-select-wrap">
                                <select id="emVehicleSelect" class="em-select" required>
                                    <option value="">Select your vehicle…</option>
                                    <?php foreach ($vehicles as $vehicle):
                                        $label = trim($vehicle['year'] . ' ' . $vehicle['vehicle_type'] . ' ' . $vehicle['brand'] . ' ' . $vehicle['model']);
                                        if (!empty($vehicle['plate_number'])) $label .= ' (' . $vehicle['plate_number'] . ')';
                                    ?>
                                    <option value="<?= htmlspecialchars($vehicle['id']) ?>"
                                            data-vtype="<?= htmlspecialchars(strtoupper($vehicle['vehicle_type'])) ?>">
                                        <?= htmlspecialchars($label) ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                                <svg class="em-caret" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6l4 4 4-4"/></svg>
                            </div>
                        </div>
                        <div class="em-field" id="emServiceGroup" style="display:none;">
                            <label class="em-label" for="emServiceSelect">Service Needed</label>
                            <div class="em-select-wrap">
                                <select id="emServiceSelect" class="em-select" required>
                                    <option value="">Select a service…</option>
                                </select>
                                <svg class="em-caret" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6l4 4 4-4"/></svg>
                            </div>
                        </div>
                    </div>

                    <!-- Price estimate -->
                    <div class="em-price-row" id="costEstimateBox" style="display:none;">
                        <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round">
                            <circle cx="10" cy="10" r="8"/>
                            <path d="M10 6v8M7.5 8.5h3a1.5 1.5 0 010 3h-3v2"/>
                        </svg>
                        <div class="em-price-content">
                            <span class="em-price-label">Estimated Base Price</span>
                            <strong class="em-price-value" id="costRangeText">—</strong>
                        </div>
                        <span class="em-price-note">Final price confirmed by mechanic upon acceptance</span>
                    </div>
                </div>

                <div class="em-divider"></div>

                <!-- ④ Description -->
                <div class="em-section">
                    <div class="em-section-label">
                        <span class="em-step-badge">4</span>
                        Issue Description <span class="em-req">*</span>
                    </div>
                    <div class="em-field">
                        <textarea
                            id="emIssueDescription"
                            class="em-textarea"
                            placeholder="Describe your emergency in detail — e.g. engine overheated, vehicle won't start, flat tyre on the highway…"
                            required
                            maxlength="500"
                        ></textarea>
                        <div class="em-textarea-footer">
                            <span class="em-char-hint" id="em-char-hint">0 / 500 characters</span>
                        </div>
                    </div>
                </div>

                <!-- Footer / Submit -->
                <div class="em-form-footer">
                    <p class="em-disclaimer">
                        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><circle cx="8" cy="8" r="6.5"/><path d="M8 7v4M8 5.5v.5"/></svg>
                        Your location and request details will be shared with nearby mechanics.
                    </p>
                    <button type="submit" id="emSubmitBtn" class="em-submit-btn">
                        <span id="em-submit-label">Send Emergency Request</span>
                        <span class="em-btn-spinner" id="em-spinner" style="display:none;"></span>
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<!-- ════════════════════════════════════════════════════
     STYLES
════════════════════════════════════════════════════ -->
<style>
/* ── Fonts ── */
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

/* ── Scoped variables ── */
#emergencyModalOverlay {
    --em-white:   #ffffff;
    --em-bg:      #f5f6f8;
    --em-surface: #ffffff;
    --em-border:  #e2e5ea;
    --em-border2: #cdd1d8;
    --em-text:    #1a1d23;
    --em-text2:   #4b5563;
    --em-muted:   #9ca3af;
    --em-red:     #dc2626;
    --em-red-bg:  #fef2f2;
    --em-red-mid: #fee2e2;
    --em-amber:   #d97706;
    --em-amber-bg:#fffbeb;
    --em-green:   #16a34a;
    --em-green-bg:#f0fdf4;
    --em-blue:    #2563eb;
    --em-blue-bg: #eff6ff;
    --em-radius:  10px;
    --em-shadow:  0 4px 6px -1px rgba(0,0,0,.07), 0 2px 4px -1px rgba(0,0,0,.04);
    --em-shadow-lg: 0 20px 25px -5px rgba(0,0,0,.1), 0 10px 10px -5px rgba(0,0,0,.04);
}

#emergencyModalOverlay *, #emergencyModalOverlay *::before, #emergencyModalOverlay *::after {
    box-sizing: border-box; margin: 0; padding: 0;
}

/* ── Overlay ── */
#emergencyModalOverlay {
    display: none;
    position: fixed; inset: 0;
    z-index: 99999;
    align-items: center; justify-content: center;
    background: rgba(17, 24, 39, 0.5);
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
    padding: 16px;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
}
#emergencyModalOverlay.active { display: flex; }

/* ── Modal ── */
.em-modal {
    background: var(--em-white);
    border: 1px solid var(--em-border);
    border-radius: 16px;
    width: 100%; max-width: 640px;
    max-height: 92dvh;
    overflow: hidden;
    display: flex; flex-direction: column;
    box-shadow: var(--em-shadow-lg);
    animation: emModalIn .25s ease both;
}
@keyframes emModalIn {
    from { opacity: 0; transform: translateY(-8px) scale(.98); }
    to   { opacity: 1; transform: translateY(0) scale(1); }
}

/* Red accent bar */
.em-accent-bar {
    height: 4px; flex-shrink: 0;
    background: var(--em-red);
    border-radius: 16px 16px 0 0;
}

/* ── Header ── */
.em-modal-head {
    display: flex; align-items: center; justify-content: space-between; gap: 14px;
    padding: 20px 24px;
    border-bottom: 1px solid var(--em-border);
    flex-shrink: 0;
    background: var(--em-white);
}
.em-head-left { display: flex; align-items: center; gap: 12px; }
.em-head-icon {
    width: 42px; height: 42px; border-radius: 10px;
    background: var(--em-red-bg);
    border: 1px solid var(--em-red-mid);
    display: flex; align-items: center; justify-content: center;
    color: var(--em-red); flex-shrink: 0;
}
.em-head-icon svg { width: 20px; height: 20px; }
.em-head-left h2 {
    font-size: 1.05rem; font-weight: 700;
    color: var(--em-text); letter-spacing: -.02em; line-height: 1.3;
}
.em-head-left p { font-size: .8rem; color: var(--em-text2); margin-top: 2px; }
.em-close-btn {
    width: 32px; height: 32px; border-radius: 8px;
    border: 1px solid var(--em-border); background: transparent;
    color: var(--em-muted); cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    transition: all .15s; flex-shrink: 0;
}
.em-close-btn:hover { background: var(--em-bg); color: var(--em-text); border-color: var(--em-border2); }
.em-close-btn svg { width: 14px; height: 14px; }

/* ── Body ── */
.em-modal-body {
    overflow-y: auto; flex: 1;
    padding: 0;
    scrollbar-width: thin; scrollbar-color: var(--em-border) transparent;
}
.em-modal-body::-webkit-scrollbar { width: 4px; }
.em-modal-body::-webkit-scrollbar-thumb { background: var(--em-border2); border-radius: 4px; }

/* ── Alert ── */
#emergencyAlertBox { padding: 0 24px; }
#emergencyAlertBox:empty { display: none; }
.em-alert-success, .em-alert-error {
    display: flex; align-items: flex-start; gap: 10px;
    border-radius: 8px; padding: 12px 14px;
    font-size: .85rem; line-height: 1.55;
    margin-top: 16px; animation: emSlideIn .2s ease;
}
@keyframes emSlideIn { from { opacity: 0; transform: translateY(-4px); } to { opacity: 1; transform: none; } }
.em-alert-success { background: var(--em-green-bg); border: 1px solid #bbf7d0; color: var(--em-green); }
.em-alert-error   { background: var(--em-red-bg);   border: 1px solid var(--em-red-mid); color: var(--em-red); }

/* ── Sections ── */
.em-section { padding: 20px 24px; }
.em-divider  { height: 1px; background: var(--em-border); margin: 0; }

.em-section-label {
    display: flex; align-items: center; gap: 8px;
    font-size: .8rem; font-weight: 600;
    text-transform: uppercase; letter-spacing: .07em;
    color: var(--em-text2); margin-bottom: 12px;
}
.em-step-badge {
    width: 20px; height: 20px; border-radius: 50%;
    background: var(--em-red); color: #fff;
    font-size: .7rem; font-weight: 700;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.em-req { color: var(--em-red); font-weight: 500; }

/* ── Location row ── */
.em-location-row {
    display: flex; align-items: center; gap: 12px;
    padding: 12px 14px;
    background: var(--em-bg);
    border: 1px solid var(--em-border);
    border-radius: var(--em-radius);
    transition: border-color .2s, background .2s;
}
.em-location-row.located   { background: var(--em-green-bg); border-color: #86efac; }
.em-location-row.gps-error { background: var(--em-red-bg);   border-color: var(--em-red-mid); }
.em-location-icon {
    width: 34px; height: 34px; border-radius: 8px;
    background: var(--em-white); border: 1px solid var(--em-border);
    display: flex; align-items: center; justify-content: center;
    color: var(--em-text2); flex-shrink: 0; transition: all .2s;
}
.em-location-row.located   .em-location-icon { color: var(--em-green); border-color: #86efac; background: var(--em-green-bg); }
.em-location-row.gps-error .em-location-icon { color: var(--em-red);   border-color: var(--em-red-mid); }
.em-location-icon svg { width: 16px; height: 16px; }
.em-location-text { flex: 1; min-width: 0; }
.em-location-text strong { display: block; font-size: .875rem; font-weight: 600; color: var(--em-text); }
.em-location-text span   { display: block; font-size: .775rem; color: var(--em-text2); margin-top: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.em-coord-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }

/* ── Service type cards ── */
.em-stype-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
.em-stype-card {
    position: relative; cursor: pointer;
    border: 1.5px solid var(--em-border); border-radius: var(--em-radius);
    padding: 16px 14px; background: var(--em-white);
    display: flex; flex-direction: column; gap: 5px;
    transition: all .18s; user-select: none;
}
.em-stype-card:hover { border-color: var(--em-red); background: var(--em-red-bg); }
.em-stype-card:has(input:checked) {
    border-color: var(--em-red); background: var(--em-red-bg);
    box-shadow: 0 0 0 3px rgba(220,38,38,.08);
}
.em-stype-icon-wrap {
    width: 36px; height: 36px; border-radius: 8px;
    background: var(--em-bg); border: 1px solid var(--em-border);
    display: flex; align-items: center; justify-content: center;
    color: var(--em-text2); margin-bottom: 4px; transition: all .18s;
}
.em-stype-card:hover .em-stype-icon-wrap,
.em-stype-card:has(input:checked) .em-stype-icon-wrap {
    background: var(--em-red-mid); border-color: transparent; color: var(--em-red);
}
.em-stype-icon-wrap svg { width: 18px; height: 18px; }
.em-stype-title { font-size: .875rem; font-weight: 700; color: var(--em-text); }
.em-stype-desc  { font-size: .775rem; color: var(--em-text2); line-height: 1.45; }
.em-stype-check {
    position: absolute; top: 11px; right: 12px;
    width: 20px; height: 20px; border-radius: 50%;
    border: 1.5px solid var(--em-border);
    background: var(--em-white);
    display: flex; align-items: center; justify-content: center;
    font-size: .65rem; color: transparent; font-weight: 800;
    transition: all .18s;
}
.em-stype-card:has(input:checked) .em-stype-check {
    background: var(--em-red); border-color: var(--em-red); color: #fff;
}

/* ── Two column ── */
.em-two-col { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }

/* ── Field / Label ── */
.em-field { display: flex; flex-direction: column; }
.em-label {
    font-size: .78rem; font-weight: 600; color: var(--em-text2);
    margin-bottom: 5px; letter-spacing: .01em;
}

/* ── Inputs ── */
.em-input, .em-select, .em-textarea {
    width: 100%; background: var(--em-white);
    border: 1.5px solid var(--em-border); border-radius: 8px;
    color: var(--em-text); font-family: inherit;
    font-size: .875rem; outline: none;
    transition: border-color .18s, box-shadow .18s;
}
.em-input:focus, .em-select:focus, .em-textarea:focus {
    border-color: var(--em-red);
    box-shadow: 0 0 0 3px rgba(220,38,38,.08);
}
.em-input { padding: .625rem .85rem; }
.em-textarea {
    padding: .7rem .85rem; resize: vertical;
    min-height: 108px; line-height: 1.6;
}
.em-input::placeholder, .em-textarea::placeholder { color: var(--em-muted); }

/* ── Select ── */
.em-select-wrap { position: relative; }
.em-select {
    padding: .625rem 2rem .625rem .85rem;
    appearance: none; -webkit-appearance: none; cursor: pointer;
}
.em-caret {
    position: absolute; right: .65rem; top: 50%;
    transform: translateY(-50%);
    width: 13px; height: 13px; color: var(--em-muted); pointer-events: none;
}

/* ── Price row ── */
.em-price-row {
    display: flex; align-items: flex-start; gap: 10px;
    margin-top: 12px; padding: 12px 14px;
    background: var(--em-amber-bg);
    border: 1px solid #fde68a;
    border-radius: 8px; flex-wrap: wrap;
    animation: emSlideIn .2s ease;
}
.em-price-row > svg { width: 18px; height: 18px; color: var(--em-amber); flex-shrink: 0; margin-top: 1px; }
.em-price-content { flex: 1; min-width: 0; }
.em-price-label { display: block; font-size: .75rem; color: #92400e; margin-bottom: 2px; }
.em-price-value { font-size: 1.15rem; font-weight: 700; color: var(--em-amber); }
.em-price-note  { font-size: .72rem; color: #a16207; line-height: 1.5; width: 100%; padding-left: 28px; margin-top: 2px; }

/* ── Textarea footer ── */
.em-textarea-footer { display: flex; justify-content: flex-end; margin-top: 4px; }
.em-char-hint { font-size: .74rem; color: var(--em-muted); }

/* ── Ghost button ── */
.em-ghost-btn {
    background: var(--em-white); border: 1.5px solid var(--em-border);
    border-radius: 7px; color: var(--em-text2);
    font-family: inherit; font-size: .78rem; font-weight: 600;
    cursor: pointer; padding: .45rem .8rem;
    transition: all .15s; white-space: nowrap; flex-shrink: 0;
}
.em-ghost-btn:hover { border-color: var(--em-border2); color: var(--em-text); background: var(--em-bg); }

/* ── Form footer & submit ── */
.em-form-footer {
    padding: 16px 24px 24px;
    border-top: 1px solid var(--em-border);
    background: var(--em-bg);
    display: flex; align-items: center; gap: 16px;
    flex-wrap: wrap;
}
.em-disclaimer {
    display: flex; align-items: flex-start; gap: 6px;
    font-size: .775rem; color: var(--em-muted); line-height: 1.5; flex: 1; min-width: 180px;
}
.em-disclaimer svg { width: 13px; height: 13px; flex-shrink: 0; margin-top: 1px; }
.em-submit-btn {
    padding: .7rem 1.6rem; border-radius: 8px; border: none;
    background: var(--em-red); color: #fff;
    font-family: inherit; font-weight: 700; font-size: .9rem;
    cursor: pointer;
    display: flex; align-items: center; justify-content: center; gap: 8px;
    transition: all .18s; white-space: nowrap;
    box-shadow: 0 1px 3px rgba(220,38,38,.3);
}
.em-submit-btn:hover    { background: #b91c1c; transform: translateY(-1px); box-shadow: 0 4px 10px rgba(220,38,38,.25); }
.em-submit-btn:active   { transform: none; }
.em-submit-btn:disabled { opacity: .5; cursor: not-allowed; transform: none; }
.em-btn-spinner {
    width: 15px; height: 15px;
    border: 2px solid rgba(255,255,255,.35);
    border-top-color: #fff;
    border-radius: 50%;
    animation: emSpin .6s linear infinite;
}
@keyframes emSpin { to { transform: rotate(360deg); } }

/* ── Responsive ── */
@media (max-width: 500px) {
    .em-two-col   { grid-template-columns: 1fr; }
    .em-coord-grid{ grid-template-columns: 1fr; }
    .em-stype-grid{ grid-template-columns: 1fr 1fr; }
    .em-section   { padding: 16px 16px; }
    .em-modal-head{ padding: 16px 16px; }
    #emergencyAlertBox { padding: 0 16px; }
    .em-form-footer { padding: 14px 16px 20px; flex-direction: column; align-items: stretch; }
    .em-submit-btn  { width: 100%; justify-content: center; }
}
</style>

<!-- ════════════════════════════════════════════════════
     SCRIPT
════════════════════════════════════════════════════ -->
<script>
(function () {
    var priceMap    = <?= $price_map_json ?>;
    var vtypeMap    = <?= $vtype_map_json ?>;
    var servicesMap = <?= $services_map_json ?>;
    var ajaxBase    = window.location.pathname.includes('/pages/') ? '../ajax/' : 'ajax/';

    // ── GPS ──────────────────────────────────────────────────────────────────
    function setLocation(lat, lng) {
        var elLat = document.getElementById('em_latitude');
        var elLng = document.getElementById('em_longitude');
        if (elLat) elLat.value = lat.toFixed(6);
        if (elLng) elLng.value = lng.toFixed(6);
        var strip  = document.getElementById('em-location-strip');
        var status = document.getElementById('em-location-status');
        var coords = document.getElementById('em-location-coords');
        if (strip)  { strip.classList.remove('gps-error'); strip.classList.add('located'); }
        if (status) status.textContent = 'Location detected';
        if (coords) coords.textContent = lat.toFixed(5) + ', ' + lng.toFixed(5);
        var mw = document.getElementById('em-manual-wrap');
        if (mw) mw.style.display = 'none';
    }

    function gpsError() {
        var strip  = document.getElementById('em-location-strip');
        var status = document.getElementById('em-location-status');
        var coords = document.getElementById('em-location-coords');
        if (strip)  { strip.classList.remove('located'); strip.classList.add('gps-error'); }
        if (status) status.textContent = 'Could not detect location';
        if (coords) coords.textContent = 'Please enter coordinates manually below';
        var mw = document.getElementById('em-manual-wrap');
        if (mw) mw.style.display = 'block';
    }

    function requestGPS() {
        var strip  = document.getElementById('em-location-strip');
        var status = document.getElementById('em-location-status');
        if (strip)  strip.classList.remove('located', 'gps-error');
        if (status) status.textContent = 'Detecting your location…';
        if (!navigator.geolocation) { gpsError(); return; }
        navigator.geolocation.getCurrentPosition(
            function (p) { setLocation(p.coords.latitude, p.coords.longitude); },
            function ()  { gpsError(); },
            { timeout: 8000, enableHighAccuracy: true }
        );
    }

    window.closeEmergencyModal = function () {
        var o = document.getElementById('emergencyModalOverlay');
        if (o) o.classList.remove('active');
        document.body.style.overflow = '';
    };
    window.initEmergencyMap = function () { requestGPS(); };

    function onReady(fn) {
        document.readyState === 'loading'
            ? document.addEventListener('DOMContentLoaded', fn) : fn();
    }

    onReady(function () {
        var overlay       = document.getElementById('emergencyModalOverlay');
        var closeBtn      = document.getElementById('closeEmergencyModal');
        var bannerBtn     = document.getElementById('openEmergencyBanner');
        var vehicleSelect = document.getElementById('emVehicleSelect');
        var serviceGroup  = document.getElementById('emServiceGroup');
        var serviceSelect = document.getElementById('emServiceSelect');
        var costBox       = document.getElementById('costEstimateBox');
        var costText      = document.getElementById('costRangeText');
        var alertBox      = document.getElementById('emergencyAlertBox');
        var submitBtn     = document.getElementById('emSubmitBtn');
        var submitLabel   = document.getElementById('em-submit-label');
        var spinner       = document.getElementById('em-spinner');
        var form          = document.getElementById('emergencyForm');
        var textarea      = document.getElementById('emIssueDescription');
        var charHint      = document.getElementById('em-char-hint');
        var gpsBtn        = document.getElementById('em-gps-btn');
        var latManual     = document.getElementById('em_lat_manual');
        var lngManual     = document.getElementById('em_lng_manual');

        if (!overlay || !form) return;

        function openModal() {
            overlay.classList.add('active');
            document.body.style.overflow = 'hidden';
            setTimeout(window.initEmergencyMap, 80);
        }

        if (bannerBtn) bannerBtn.addEventListener('click', openModal);
        if (closeBtn)  closeBtn.addEventListener('click', window.closeEmergencyModal);
        overlay.addEventListener('click', function (e) {
            if (e.target === overlay) window.closeEmergencyModal();
        });

        if (gpsBtn) gpsBtn.addEventListener('click', requestGPS);

        function syncManual() {
            var lat = parseFloat(latManual && latManual.value);
            var lng = parseFloat(lngManual && lngManual.value);
            if (!isNaN(lat) && !isNaN(lng)) setLocation(lat, lng);
        }
        if (latManual) latManual.addEventListener('input', syncManual);
        if (lngManual) lngManual.addEventListener('input', syncManual);

        if (textarea && charHint) {
            textarea.addEventListener('input', function () {
                var l = textarea.value.length;
                charHint.textContent = l + ' / 500 characters';
                charHint.style.color = l > 480 ? '#dc2626' : '';
            });
        }

        if (vehicleSelect) {
            vehicleSelect.addEventListener('change', function () {
                var vid   = vehicleSelect.value;
                var vtype = vid ? vtypeMap[vid] : null;
                if (serviceSelect) serviceSelect.innerHTML = '<option value="">Select a service…</option>';
                if (serviceGroup)  serviceGroup.style.display = 'none';
                if (costBox)       costBox.style.display      = 'none';
                if (!vtype || !servicesMap[vtype] || !serviceSelect) return;
                servicesMap[vtype].forEach(function (s) {
                    var o = document.createElement('option');
                    o.value = s.name; o.textContent = s.name; o.dataset.price = s.price;
                    serviceSelect.appendChild(o);
                });
                if (serviceGroup) serviceGroup.style.display = 'block';
            });
        }

        if (serviceSelect) {
            serviceSelect.addEventListener('change', function () {
                var opt = serviceSelect.options[serviceSelect.selectedIndex];
                if (!opt || !opt.dataset.price) { if (costBox) costBox.style.display = 'none'; return; }
                var fmt = new Intl.NumberFormat('en-PH', { style: 'currency', currency: 'PHP', maximumFractionDigits: 0 });
                if (costText) costText.textContent = fmt.format(parseFloat(opt.dataset.price));
                if (costBox)  costBox.style.display = 'flex';
            });
        }

        function showAlert(msg, type) {
            if (!alertBox) return;
            var cls = type === 'success' ? 'em-alert-success' : 'em-alert-error';
            alertBox.innerHTML = '<div class="' + cls + '">' + msg.replace(/</g, '&lt;') + '</div>';
            alertBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            var lat         = (document.getElementById('em_latitude')  || {}).value || '';
            var lng         = (document.getElementById('em_longitude') || {}).value || '';
            var svcType     = document.querySelector('#emergencyModalOverlay input[name="service_type"]:checked');
            var vid         = vehicleSelect ? vehicleSelect.value : '';
            var svcName     = serviceSelect ? serviceSelect.value : '';
            var description = textarea ? textarea.value.trim() : '';

            if (!lat || !lng)   { showAlert('Unable to detect location. Please enter your coordinates manually.', 'error'); return; }
            if (!svcType)       { showAlert('Please select a type of assistance.', 'error'); return; }
            if (!vid)           { showAlert('Please select your vehicle.', 'error'); return; }
            if (!svcName)       { showAlert('Please select the service needed.', 'error'); return; }
            if (!description)   { showAlert('Please describe your emergency.', 'error'); return; }

            var selOpt  = serviceSelect ? serviceSelect.options[serviceSelect.selectedIndex] : null;
            var estCost = selOpt && selOpt.dataset.price ? parseFloat(selOpt.dataset.price) : null;

            if (submitBtn)   submitBtn.disabled = true;
            if (submitLabel) submitLabel.textContent = 'Sending…';
            if (spinner)     spinner.style.display = '';

            fetch(ajaxBase + 'submit_emergency.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    latitude: parseFloat(lat), longitude: parseFloat(lng),
                    service_type: svcType.value, vehicle_id: parseInt(vid),
                    service_name: svcName, issue_description: description,
                    estimated_cost: estCost,
                }),
            })
            .then(function (r) { return r.json(); })
            .then(function (d) {
                if (d.success) {
                    showAlert('Your emergency request has been submitted. A mechanic will be dispatched shortly.', 'success');
                    form.reset();
                    if (serviceGroup) serviceGroup.style.display = 'none';
                    if (costBox)      costBox.style.display      = 'none';
                    if (typeof loadNotifications === 'function') loadNotifications();
                } else {
                    showAlert(d.message || 'Something went wrong. Please try again.', 'error');
                }
            })
            .catch(function () { showAlert('A network error occurred. Please try again.', 'error'); })
            .finally(function () {
                if (submitBtn)   submitBtn.disabled = false;
                if (submitLabel) submitLabel.textContent = 'Send Emergency Request';
                if (spinner)     spinner.style.display = 'none';
            });
        });
    });
})();
</script>