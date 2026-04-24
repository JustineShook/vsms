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

<div id="emergencyModalOverlay">
    <div class="em-modal">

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
                    <p>We'll dispatch the nearest mechanic to your location.</p>
                </div>
            </div>
            <button class="em-close-btn" id="closeEmergencyModal" aria-label="Close">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M18 6L6 18M6 6l12 12"/></svg>
            </button>
        </div>

        <!-- Body -->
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
                        <div class="em-location-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/>
                            </svg>
                        </div>
                        <div class="em-location-text">
                            <strong id="em-location-status">Detecting your location…</strong>
                            <span id="em-location-coords">Please allow GPS access for faster dispatch</span>
                        </div>
                        <button type="button" class="em-refresh-btn" id="em-gps-btn">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 4v6h-6"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg>
                            Refresh GPS
                        </button>
                    </div>
                    <div id="em-manual-wrap" style="display:none;margin-top:.75rem;">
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

                <!-- ② Type of Assistance -->
                <div class="em-section">
                    <div class="em-section-label">
                        <span class="em-step-badge">2</span>
                        Type of Assistance <span class="em-req">*</span>
                    </div>
                    <div class="em-stype-grid">
                        <label class="em-stype-card">
                            <input type="radio" name="service_type" value="on-site" hidden>
                            <div class="em-stype-icon-wrap">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z"/>
                                </svg>
                            </div>
                            <div class="em-stype-body">
                                <strong class="em-stype-title">On-Site Repair</strong>
                                <span class="em-stype-desc">Mechanic comes to your location to fix the issue</span>
                            </div>
                            <span class="em-radio-dot"></span>
                        </label>
                        <label class="em-stype-card">
                            <input type="radio" name="service_type" value="towing" hidden>
                            <div class="em-stype-icon-wrap">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="1" y="3" width="15" height="13" rx="1"/><path d="M16 8h3l3 5v3h-6V8z"/>
                                    <circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/>
                                </svg>
                            </div>
                            <div class="em-stype-body">
                                <strong class="em-stype-title">Towing Service</strong>
                                <span class="em-stype-desc">Your vehicle is towed to the nearest workshop</span>
                            </div>
                            <span class="em-radio-dot"></span>
                        </label>
                    </div>
                </div>

                <!-- ③ Vehicle & Service -->
                <div class="em-section">
                    <div class="em-section-label">
                        <span class="em-step-badge">3</span>
                        Vehicle &amp; Service <span class="em-req">*</span>
                    </div>
                    <div class="em-field" style="margin-bottom:10px;">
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
                            <svg class="em-caret" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M4 6l4 4 4-4"/></svg>
                        </div>
                    </div>
                    <div class="em-field" id="emServiceGroup" style="display:none;">
                        <label class="em-label" for="emServiceSelect">Service Needed</label>
                        <div class="em-select-wrap">
                            <select id="emServiceSelect" class="em-select" required>
                                <option value="">Select a service…</option>
                            </select>
                            <svg class="em-caret" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M4 6l4 4 4-4"/></svg>
                        </div>
                    </div>
                    <div class="em-price-row" id="costEstimateBox" style="display:none;">
                        <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"><circle cx="10" cy="10" r="8"/><path d="M10 6v8M7.5 8.5h3a1.5 1.5 0 010 3h-3v2"/></svg>
                        <div class="em-price-content">
                            <span class="em-price-label">Estimated Base Price</span>
                            <strong class="em-price-value" id="costRangeText">—</strong>
                        </div>
                        <span class="em-price-note">Final price confirmed by mechanic upon acceptance</span>
                    </div>
                </div>

                <!-- ④ Issue Description -->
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
                            required maxlength="500"
                        ></textarea>
                        <div class="em-textarea-footer">
                            <span class="em-char-hint" id="em-char-hint">0 / 500 characters</span>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="em-form-footer">
                    <p class="em-disclaimer">
                        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><circle cx="8" cy="8" r="6.5"/><path d="M8 7v4M8 5.5v.5"/></svg>
                        Your location and request details will be shared with nearby mechanics.
                    </p>
                    <div class="em-footer-btns">
                        <button type="button" class="em-cancel-btn" id="emCancelBtn">Cancel</button>
                        <button type="submit" id="emSubmitBtn" class="em-submit-btn">
                            <span id="em-submit-label">Send Emergency Request</span>
                            <span class="em-btn-spinner" id="em-spinner" style="display:none;"></span>
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>

<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,400;0,14..32,500;0,14..32,600;0,14..32,700&display=swap');

#emergencyModalOverlay {
    --em-white:        #ffffff;
    --em-bg:           #f9fafb;
    --em-border:       #e5e7eb;
    --em-border-dark:  #d1d5db;
    --em-text:         #111827;
    --em-text2:        #6b7280;
    --em-muted:        #9ca3af;
    /* teal/green accent — matches the screenshot badges & icons */
    --em-teal:         #0d9488;
    --em-teal-light:   #f0fdfa;
    --em-teal-mid:     #99f6e4;
    --em-teal-dark:    #0f766e;
    /* red — warning icon & submit button */
    --em-red:          #ef4444;
    --em-red-light:    #fef2f2;
    --em-red-border:   #fecaca;
    /* green alert */
    --em-green:        #22c55e;
    --em-green-bg:     #f0fdf4;
    --em-green-border: #bbf7d0;
    --em-green-text:   #15803d;
    /* amber price */
    --em-amber:        #f59e0b;
    --em-amber-bg:     #fffbeb;
    --em-radius:       10px;
    --em-shadow:       0 20px 60px rgba(0,0,0,.18), 0 4px 16px rgba(0,0,0,.08);
}

#emergencyModalOverlay *, #emergencyModalOverlay *::before, #emergencyModalOverlay *::after {
    box-sizing: border-box; margin: 0; padding: 0;
}

/* Overlay */
#emergencyModalOverlay {
    display: none; position: fixed; inset: 0; z-index: 99999;
    align-items: center; justify-content: center;
    background: rgba(17,24,39,.55);
    backdrop-filter: blur(2px);
    -webkit-backdrop-filter: blur(2px);
    padding: 16px;
    font-family: 'Inter', system-ui, sans-serif;
}
#emergencyModalOverlay.active { display: flex; }

/* Modal */
.em-modal {
    background: var(--em-white);
    border-radius: 14px;
    width: 100% !important; max-width: 610px !important;
    max-height: 93dvh;
    overflow: hidden;
    display: flex; flex-direction: column;
    box-shadow: var(--em-shadow);
    animation: emIn .2s cubic-bezier(.22,1,.36,1) both;
}
@keyframes emIn {
    from { opacity:0; transform: translateY(-10px) scale(.97); }
    to   { opacity:1; transform: none; }
}

/* ── Header ── */
.em-modal-head {
    display: flex; align-items: center; justify-content: space-between; gap: 14px;
    padding: 20px 24px 16px !important; box-sizing: border-box !important;
    border-bottom: 1px solid var(--em-border);
    flex-shrink: 0;
}
.em-head-left { display: flex; align-items: center; gap: 12px; }
.em-head-icon {
    width: 38px; height: 38px; border-radius: 9px;
    background: #fff7ed; border: 1px solid #fed7aa;
    display: flex; align-items: center; justify-content: center;
    color: #f97316; flex-shrink: 0;
}
.em-head-icon svg { width: 18px; height: 18px; }
.em-head-left h2 { font-size: .975rem; font-weight: 700; color: var(--em-text); line-height: 1.3; }
.em-head-left p  { font-size: .79rem; color: var(--em-text2); margin-top: 1px; }
.em-close-btn {
    width: 30px; height: 30px; border-radius: 7px;
    border: 1px solid var(--em-border); background: transparent;
    color: var(--em-muted); cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0; transition: all .15s;
}
.em-close-btn:hover { background: var(--em-bg); color: var(--em-text); border-color: var(--em-border-dark); }
.em-close-btn svg { width: 12px; height: 12px; }

/* ── Body ── */
.em-modal-body {
    overflow-y: auto; flex: 1; overflow-x: hidden;
    scrollbar-width: thin; scrollbar-color: var(--em-border) transparent;
}
.em-modal-body::-webkit-scrollbar { width: 4px; }
.em-modal-body::-webkit-scrollbar-thumb { background: var(--em-border-dark); border-radius: 4px; }

/* ── Alert ── */
#emergencyModalOverlay #emergencyAlertBox { padding: 0 24px !important; }
#emergencyAlertBox:empty { display: none; }
.em-alert-success, .em-alert-error {
    display: flex; align-items: center; gap: 10px;
    border-radius: 8px; padding: 11px 14px;
    font-size: .845rem; font-weight: 500; line-height: 1.5;
    margin-top: 16px; animation: emFadeIn .2s ease;
}
@keyframes emFadeIn { from { opacity:0; transform:translateY(-3px); } to { opacity:1; transform:none; } }
.em-alert-success {
    background: var(--em-green-bg); border: 1px solid var(--em-green-border);
    color: var(--em-green-text);
}
.em-alert-success::before {
    content: '';
    width: 20px; height: 20px; flex-shrink: 0;
    background: var(--em-green) url("data:image/svg+xml,%3Csvg viewBox='0 0 12 12' fill='none' stroke='white' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M2 6l3 3 5-5'/%3E%3C/svg%3E") center/11px no-repeat;
    border-radius: 50%;
}
.em-alert-error { background: var(--em-red-light); border: 1px solid var(--em-red-border); color: #991b1b; }

/* ── Sections ── */
#emergencyModalOverlay .em-section { padding: 20px 24px !important; border-bottom: 1px solid var(--em-border) !important; }
#emergencyModalOverlay .em-section:last-of-type { border-bottom: none !important; }

#emergencyModalOverlay .em-section-label {
    display: flex; align-items: center; gap: 9px;
    font-size: .875rem; font-weight: 600; color: var(--em-text);
    margin-bottom: 14px;
}
.em-step-badge {
    width: 24px; height: 24px; border-radius: 50%;
    background: var(--em-teal); color: #fff;
    font-size: .72rem; font-weight: 700;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.em-req { color: var(--em-red); font-weight: 500; }

/* ── Location ── */
.em-location-row {
    display: flex; align-items: center; gap: 12px;
    padding: 12px 14px;
    background: var(--em-bg);
    border: 1px solid var(--em-border);
    border-radius: var(--em-radius);
    transition: border-color .2s, background .2s;
}
.em-location-row.located   { background: var(--em-teal-light); border-color: var(--em-teal-mid); }
.em-location-row.gps-error { background: var(--em-red-light); border-color: var(--em-red-border); }
.em-location-icon {
    width: 34px; height: 34px; border-radius: 8px;
    background: var(--em-teal-light); border: 1px solid var(--em-teal-mid);
    display: flex; align-items: center; justify-content: center;
    color: var(--em-teal); flex-shrink: 0; transition: all .2s;
}
.em-location-row.gps-error .em-location-icon { color: var(--em-red); background: var(--em-red-light); border-color: var(--em-red-border); }
.em-location-icon svg { width: 15px; height: 15px; }
.em-location-text { flex: 1; min-width: 0; }
.em-location-text strong { display: block; font-size: .855rem; font-weight: 600; color: var(--em-text); }
.em-location-text span   { display: block; font-size: .775rem; color: var(--em-text2); margin-top: 1px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.em-refresh-btn {
    display: flex; align-items: center; gap: 5px;
    background: var(--em-white); border: 1px solid var(--em-border);
    border-radius: 7px; color: var(--em-text2);
    font-family: inherit; font-size: .775rem; font-weight: 600;
    cursor: pointer; padding: .4rem .75rem;
    transition: all .15s; white-space: nowrap; flex-shrink: 0;
}
.em-refresh-btn:hover { border-color: var(--em-border-dark); color: var(--em-text); background: var(--em-bg); }
.em-coord-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }

/* ── Service type — 2-column grid ── */
.em-stype-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
.em-stype-card {
    cursor: pointer; user-select: none;
    border: 1.5px solid var(--em-border); border-radius: var(--em-radius);
    padding: 14px 12px 14px 14px;
    background: var(--em-white);
    display: flex; align-items: flex-start; gap: 12px;
    transition: border-color .15s, background .15s, box-shadow .15s;
    position: relative;
}
.em-stype-card:hover { border-color: var(--em-border-dark); background: var(--em-bg); }
.em-stype-card:has(input:checked) {
    border-color: var(--em-teal); background: var(--em-teal-light);
    box-shadow: 0 0 0 3px rgba(13,148,136,.1);
}
.em-stype-icon-wrap {
    width: 38px; height: 38px; border-radius: 9px; flex-shrink: 0;
    background: var(--em-teal-light); border: 1px solid var(--em-teal-mid);
    display: flex; align-items: center; justify-content: center;
    color: var(--em-teal); transition: all .15s; margin-top: 1px;
}
.em-stype-card:has(input:checked) .em-stype-icon-wrap {
    background: var(--em-teal); color: #fff; border-color: var(--em-teal);
}
.em-stype-icon-wrap svg { width: 18px; height: 18px; }
.em-stype-body { flex: 1; min-width: 0; }
.em-stype-title { display: block; font-size: .875rem; font-weight: 700; color: var(--em-text); line-height: 1.3; }
.em-stype-desc  { display: block; font-size: .775rem; color: var(--em-text2); margin-top: 3px; line-height: 1.45; }

/* Radio dot — top-right of card */
.em-radio-dot {
    width: 18px; height: 18px; border-radius: 50%; flex-shrink: 0;
    border: 1.5px solid var(--em-border-dark);
    background: var(--em-white);
    position: relative; transition: border-color .15s;
    margin-top: 1px;
}
.em-radio-dot::after {
    content: ''; position: absolute; inset: 3px;
    border-radius: 50%; background: var(--em-teal);
    opacity: 0; transition: opacity .15s;
}
.em-stype-card:has(input:checked) .em-radio-dot { border-color: var(--em-teal); }
.em-stype-card:has(input:checked) .em-radio-dot::after { opacity: 1; }

/* ── Fields ── */
.em-field { display: flex; flex-direction: column; }
.em-label { font-size: .79rem; font-weight: 600; color: var(--em-text2); margin-bottom: 5px; }

/* ── Inputs ── */
.em-input, .em-select, .em-textarea {
    width: 100%; background: var(--em-white);
    border: 1.5px solid var(--em-border); border-radius: 8px;
    color: var(--em-text); font-family: inherit; font-size: .875rem;
    outline: none; transition: border-color .15s, box-shadow .15s;
}
.em-input:focus, .em-select:focus, .em-textarea:focus {
    border-color: var(--em-teal);
    box-shadow: 0 0 0 3px rgba(13,148,136,.12);
}
.em-input { padding: .6rem .85rem !important; }
.em-textarea { padding: .7rem .85rem !important; resize: vertical !important; min-height: 108px !important; line-height: 1.6 !important; }
.em-input::placeholder, .em-textarea::placeholder { color: var(--em-muted); }
.em-select-wrap { position: relative; }
.em-select { padding: .6rem 2rem .6rem .85rem !important; appearance: none !important; -webkit-appearance: none !important; cursor: pointer !important; }
.em-caret {
    position: absolute; right: .65rem; top: 50%; transform: translateY(-50%);
    width: 13px; height: 13px; color: var(--em-muted); pointer-events: none;
}

/* ── Price ── */
.em-price-row {
    display: flex; align-items: flex-start; gap: 10px; flex-wrap: wrap;
    margin-top: 12px; padding: 11px 13px;
    background: var(--em-amber-bg); border: 1px solid #fde68a; border-radius: 8px;
    animation: emFadeIn .2s ease;
}
.em-price-row > svg { width: 16px; height: 16px; color: var(--em-amber); flex-shrink: 0; margin-top: 2px; }
.em-price-content { flex: 1; min-width: 0; }
.em-price-label { display: block; font-size: .74rem; color: #92400e; margin-bottom: 1px; }
.em-price-value { font-size: 1.05rem; font-weight: 700; color: var(--em-amber); }
.em-price-note  { font-size: .72rem; color: #a16207; width: 100%; padding-left: 26px; margin-top: 2px; line-height: 1.5; }

/* ── Textarea footer ── */
.em-textarea-footer { display: flex; justify-content: flex-end; margin-top: 5px; }
.em-char-hint { font-size: .74rem; color: var(--em-muted); }

/* ── Form footer ── */
.em-form-footer {
    padding: 14px 24px 20px !important; box-sizing: border-box !important;
    border-top: 1px solid var(--em-border);
    display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;
}
.em-disclaimer {
    display: flex; align-items: flex-start; gap: 6px;
    font-size: .77rem; color: var(--em-muted); line-height: 1.5; flex: 1; min-width: 150px;
}
.em-disclaimer svg { width: 13px; height: 13px; flex-shrink: 0; margin-top: 1px; }
.em-footer-btns { display: flex; align-items: center; gap: 8px; flex-shrink: 0; }

.em-cancel-btn {
    padding: .6rem 1.2rem; border-radius: 8px;
    border: 1.5px solid var(--em-border); background: var(--em-white);
    color: var(--em-text2); font-family: inherit; font-weight: 600; font-size: .855rem;
    cursor: pointer; transition: all .15s;
}
.em-cancel-btn:hover { border-color: var(--em-border-dark); color: var(--em-text); background: var(--em-bg); }

.em-submit-btn {
    padding: .62rem 1.4rem; border-radius: 8px; border: none;
    background: var(--em-red); color: #fff;
    font-family: inherit; font-weight: 700; font-size: .875rem;
    cursor: pointer; display: flex; align-items: center; gap: 7px;
    transition: background .15s, transform .1s; white-space: nowrap;
    box-shadow: 0 1px 4px rgba(239,68,68,.3);
}
.em-submit-btn:hover    { background: #dc2626; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(239,68,68,.25); }
.em-submit-btn:active   { transform: none; }
.em-submit-btn:disabled { opacity: .55; cursor: not-allowed; transform: none; }
.em-btn-spinner {
    width: 14px; height: 14px;
    border: 2px solid rgba(255,255,255,.35); border-top-color: #fff;
    border-radius: 50%; animation: emSpin .65s linear infinite;
}
@keyframes emSpin { to { transform: rotate(360deg); } }

/* ── Responsive ── */
@media (max-width: 520px) {
    .em-section    { padding: 16px; }
    .em-modal-head { padding: 16px 16px 14px; }
    #emergencyAlertBox { padding: 0 16px; }
    .em-stype-grid { grid-template-columns: 1fr 1fr; }
    .em-coord-grid { grid-template-columns: 1fr; }
    .em-form-footer { padding: 13px 16px 18px; flex-direction: column; align-items: stretch; }
    .em-footer-btns { flex-direction: column; }
    .em-submit-btn, .em-cancel-btn { width: 100%; justify-content: center; }
}

/* ══ OVERRIDE PARENT PAGE RESETS ══ */
#emergencyModalOverlay { display: none; }
#emergencyModalOverlay.active { display: flex !important; }
#emergencyModalOverlay .em-modal { overflow: hidden !important; }
#emergencyModalOverlay .em-modal-body { overflow-y: auto !important; overflow-x: hidden !important; }
#emergencyModalOverlay .em-modal-head { padding: 20px 24px 16px !important; display: flex !important; align-items: center !important; }
#emergencyModalOverlay .em-section { padding: 20px 24px !important; }
#emergencyModalOverlay .em-section:last-of-type { border-bottom: none !important; }
#emergencyModalOverlay .em-form-footer { padding: 14px 24px 20px !important; display: flex !important; }
#emergencyModalOverlay #emergencyAlertBox { padding: 0 24px !important; }
#emergencyModalOverlay .em-location-row { padding: 14px 16px !important; display: flex !important; align-items: center !important; gap: 12px !important; border-radius: 12px !important; }
#emergencyModalOverlay .em-stype-grid { display: grid !important; grid-template-columns: 1fr 1fr !important; gap: 14px !important; }
#emergencyModalOverlay .em-stype-card { padding: 14px !important; display: flex !important; align-items: flex-start !important; gap: 10px !important; border-radius: 12px !important; border: 1.5px solid var(--em-border) !important; }
#emergencyModalOverlay .em-stype-card:has(input:checked) { border-color: var(--em-teal) !important; background: var(--em-teal-light) !important; }
#emergencyModalOverlay .em-stype-icon-wrap { width: 38px !important; height: 38px !important; flex-shrink: 0 !important; display: flex !important; align-items: center !important; justify-content: center !important; border-radius: 9px !important; padding: 0 !important; }
#emergencyModalOverlay .em-head-icon { width: 38px !important; height: 38px !important; flex-shrink: 0 !important; display: flex !important; align-items: center !important; justify-content: center !important; padding: 0 !important; border-radius: 9px !important; }
#emergencyModalOverlay .em-step-badge { width: 24px !important; height: 24px !important; flex-shrink: 0 !important; display: flex !important; align-items: center !important; justify-content: center !important; border-radius: 50% !important; padding: 0 !important; background: var(--em-teal) !important; color: #fff !important; }
#emergencyModalOverlay .em-section-label { display: flex !important; align-items: center !important; gap: 9px !important; margin-bottom: 14px !important; padding: 0 !important; }
#emergencyModalOverlay .em-input, #emergencyModalOverlay .em-select, #emergencyModalOverlay .em-textarea { padding: .6rem .85rem !important; width: 100% !important; border: 1.5px solid var(--em-border) !important; border-radius: 8px !important; font-family: inherit !important; font-size: .875rem !important; background: #fff !important; }
#emergencyModalOverlay .em-select { padding: .6rem 2rem .6rem .85rem !important; }
#emergencyModalOverlay .em-textarea { padding: .7rem .85rem !important; min-height: 108px !important; }
#emergencyModalOverlay .em-footer-btns { display: flex !important; align-items: center !important; gap: 8px !important; flex-shrink: 0 !important; }
#emergencyModalOverlay .em-submit-btn { display: flex !important; align-items: center !important; padding: .62rem 1.4rem !important; border-radius: 8px !important; background: var(--em-red) !important; color: #fff !important; border: none !important; cursor: pointer !important; font-weight: 700 !important; }
#emergencyModalOverlay .em-cancel-btn { padding: .6rem 1.2rem !important; border-radius: 8px !important; border: 1.5px solid var(--em-border) !important; background: #fff !important; cursor: pointer !important; }
#emergencyModalOverlay .em-label { display: block !important; font-size: .79rem !important; font-weight: 600 !important; margin-bottom: 5px !important; padding: 0 !important; }
#emergencyModalOverlay .em-field { display: flex !important; flex-direction: column !important; }
#emergencyModalOverlay .em-select-wrap { position: relative !important; display: block !important; }
#emergencyModalOverlay .em-location-icon { width: 38px !important; height: 38px !important; border-radius: 50% !important; flex-shrink: 0 !important; display: flex !important; align-items: center !important; justify-content: center !important; padding: 0 !important; }
#emergencyModalOverlay .em-location-text { flex: 1 !important; min-width: 0 !important; }
#emergencyModalOverlay .em-refresh-btn { display: flex !important; align-items: center !important; gap: 5px !important; padding: .4rem .75rem !important; border-radius: 7px !important; white-space: nowrap !important; flex-shrink: 0 !important; cursor: pointer !important; }
#emergencyModalOverlay .em-radio-dot { width: 18px !important; height: 18px !important; border-radius: 50% !important; flex-shrink: 0 !important; padding: 0 !important; position: relative !important; }
#emergencyModalOverlay .em-disclaimer { display: flex !important; align-items: flex-start !important; gap: 6px !important; flex: 1 !important; }
#emergencyModalOverlay .em-price-row { display: flex !important; padding: 12px 14px !important; border-radius: 8px !important; gap: 10px !important; flex-wrap: wrap !important; margin-top: 14px !important; }

</style>

<script>
(function () {
    var priceMap    = <?= $price_map_json ?>;
    var vtypeMap    = <?= $vtype_map_json ?>;
    var servicesMap = <?= $services_map_json ?>;
    var ajaxBase    = window.location.pathname.includes('/pages/') ? '../ajax/' : 'ajax/';

    function setLocation(lat, lng) {
        var elLat = document.getElementById('em_latitude');
        var elLng = document.getElementById('em_longitude');
        if (elLat) elLat.value = lat.toFixed(6);
        if (elLng) elLng.value = lng.toFixed(6);
        var strip  = document.getElementById('em-location-strip');
        var status = document.getElementById('em-location-status');
        var coords = document.getElementById('em-location-coords');
        if (strip)  { strip.classList.remove('gps-error'); strip.classList.add('located'); }
        if (status) status.textContent = 'Detecting your location…';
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
        var cancelBtn     = document.getElementById('emCancelBtn');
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
        if (cancelBtn) cancelBtn.addEventListener('click', window.closeEmergencyModal);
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
                charHint.style.color = l > 480 ? '#ef4444' : '';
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