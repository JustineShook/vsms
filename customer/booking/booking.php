<?php
session_start();

// --- DB Connection ---
$host = 'localhost';
$db   = 'mss';
$user = 'root';
$pass = '';
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Guard: must be logged-in customer
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header('Location: ../auth/login.php');
    exit;
}

// resolve customer_id from session or fall back to DB lookup
$customer_id = $_SESSION['customer_id'] ?? null;
if (!$customer_id) {
    $res = $conn->query("SELECT id FROM customers WHERE user_id = " . (int)$_SESSION['user_id']);
    $row = $res ? $res->fetch_assoc() : null;
    $customer_id = $row['id'] ?? null;
    if ($customer_id) {
        $_SESSION['customer_id'] = $customer_id;
    }
}
if (!$customer_id) {
    die("Error: Could not identify customer. Please <a href='../auth/login.php'>log in again</a>.");
}

// --- Fetch customer's vehicles ---
$vehicles = [];
if ($customer_id) {
    $res = $conn->query("SELECT * FROM customer_vehicles WHERE customer_id = $customer_id");
    while ($row = $res->fetch_assoc()) $vehicles[] = $row;
}

// --- AJAX endpoints ---
if (isset($_GET['ajax'])) {

    // 1. Get services for a vehicle type
    if ($_GET['ajax'] === 'services' && isset($_GET['vehicle_type'])) {
        $vt = $conn->real_escape_string(strtoupper($_GET['vehicle_type']));
        $sql = "SELECT DISTINCT st.id, st.service_name
                FROM vehicle_service_types vst
                JOIN service_types st ON st.id = vst.service_type_id
                WHERE vst.vehicle_type = '$vt'
                ORDER BY st.service_name";
        $res = $conn->query($sql);
        $data = [];
        while ($row = $res->fetch_assoc()) $data[] = $row;
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    // 2. Get mechanics for a vehicle type + service
    if ($_GET['ajax'] === 'mechanics' && isset($_GET['vehicle_type'], $_GET['service_name'])) {
        $vt  = $conn->real_escape_string($_GET['vehicle_type']);
        $svc = $conn->real_escape_string($_GET['service_name']);
        $sql = "SELECT m.id, m.full_name, m.workshop_name, m.experience_years,
                       m.availability, m.profile_photo, m.latitude, m.longitude,
                       COALESCE(ROUND(AVG(r.rating),1), 0) AS avg_rating,
                       COUNT(r.id) AS total_reviews
                FROM mechanics m
                JOIN mechanic_vehicle_specialties mvs ON mvs.mechanic_id = m.id
                JOIN mechanic_specialties ms ON ms.mechanic_id = m.id
                LEFT JOIN ratings_reviews r ON r.mechanic_id = m.id
                WHERE m.verified = 'yes'
                  AND LOWER(mvs.vehicle_type) = LOWER('$vt')
                  AND ms.specialty_name = '$svc'
                GROUP BY m.id
                ORDER BY avg_rating DESC";
        $res = $conn->query($sql);
        $data = [];
        while ($row = $res->fetch_assoc()) $data[] = $row;
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    // 3. Get base price for vehicle type + service  ← FIXED: now before the fallback exit
    if ($_GET['ajax'] === 'price' && isset($_GET['vehicle_type'], $_GET['service_id'])) {
        $vt  = $conn->real_escape_string(strtoupper($_GET['vehicle_type']));
        $sid = (int)$_GET['service_id'];
        $sql = "SELECT base_price FROM vehicle_service_types
                WHERE vehicle_type = '$vt' AND service_type_id = $sid LIMIT 1";
        $res  = $conn->query($sql);
        $row  = $res ? $res->fetch_assoc() : null;
        header('Content-Type: application/json');
        echo json_encode(['base_price' => $row ? (float)$row['base_price'] : null]);
        exit;
    }

    exit; // fallback for unknown ajax requests
}

// --- Handle form submission ---
$booking_error = '';
$booking_success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_booking'])) {
    $mechanic_id      = (int)$_POST['mechanic_id'];
    $vid_val          = isset($_POST['vehicle_id']) && $_POST['vehicle_id'] !== '' ? (int)$_POST['vehicle_id'] : null;
    $service_type     = $conn->real_escape_string($_POST['service_type']);
    $problem_desc     = $conn->real_escape_string($_POST['problem_description']);
    $service_date_raw = $_POST['service_date'];
    $service_date     = date('Y-m-d H:i:s', strtotime($service_date_raw));
    $lat_val          = isset($_POST['latitude']) && $_POST['latitude'] !== '' ? (float)$_POST['latitude'] : null;
    $lng_val          = isset($_POST['longitude']) && $_POST['longitude'] !== '' ? (float)$_POST['longitude'] : null;

    $sql = "INSERT INTO service_bookings
      (customer_id, mechanic_id, vehicle_id, service_type, problem_description,
       status, service_date, latitude, longitude, created_at)
      VALUES
      ($customer_id, $mechanic_id, ".($vid_val !== null ? $vid_val : 'NULL').", '$service_type', '$problem_desc',
       'pending', '$service_date', ".($lat_val !== null ? $lat_val : 'NULL').", ".($lng_val !== null ? $lng_val : 'NULL').", NOW())";

    if ($conn->query($sql)) {
        $booking_id = $conn->insert_id;
        $conn->query("INSERT INTO notifications (user_id, message, type)
                      VALUES ({$_SESSION['user_id']}, 'Your booking for $service_type has been submitted.', 'general')");
        $mech_user = $conn->query("SELECT user_id FROM mechanics WHERE id = $mechanic_id")->fetch_assoc();
        if ($mech_user) {
            $mu = $mech_user['user_id'];
            $conn->query("INSERT INTO notifications (user_id, message, type)
                          VALUES ($mu, 'New service booking request received for $service_type', 'general')");
        }
        $booking_success = "Booking submitted successfully! Booking ID: #$booking_id";
    } else {
        $booking_error = "Failed to submit booking: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Book a Service — MSS</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --bg: #0d0d10;
    --surface: #16161c;
    --surface2: #1e1e27;
    --border: #2a2a38;
    --accent: #f0b429;
    --accent2: #e05c2b;
    --text: #f0eff5;
    --muted: #8a8a9e;
    --success: #2dd4a0;
    --danger: #f06060;
    --radius: 14px;
    --font-head: 'Syne', sans-serif;
    --font-body: 'DM Sans', sans-serif;
  }

  body {
    background: var(--bg);
    color: var(--text);
    font-family: var(--font-body);
    min-height: 100vh;
    padding: 2rem 1rem 4rem;
  }

  body::before {
    content: '';
    position: fixed; inset: 0;
    background:
      radial-gradient(ellipse 60% 40% at 80% 10%, rgba(240,180,41,.08) 0%, transparent 60%),
      radial-gradient(ellipse 40% 30% at 10% 80%, rgba(224,92,43,.07) 0%, transparent 60%);
    pointer-events: none;
    z-index: 0;
  }

  .page-wrap { max-width: 860px; margin: 0 auto; position: relative; z-index: 1; }

  .page-header { margin-bottom: 2.5rem; }
  .page-header h1 {
    font-family: var(--font-head);
    font-size: clamp(1.8rem, 4vw, 2.6rem);
    font-weight: 800;
    line-height: 1.1;
    letter-spacing: -0.02em;
  }
  .page-header h1 span { color: var(--accent); }
  .page-header p { color: var(--muted); margin-top: .5rem; font-size: .95rem; }

  .stepper { display: flex; align-items: center; gap: 0; margin-bottom: 2.5rem; }
  .step {
    display: flex; align-items: center; gap: .6rem;
    font-family: var(--font-head); font-size: .82rem; font-weight: 600;
    color: var(--muted); letter-spacing: .04em; text-transform: uppercase;
    transition: color .3s;
  }
  .step.active { color: var(--accent); }
  .step.done   { color: var(--success); }
  .step-num {
    width: 28px; height: 28px; border-radius: 50%;
    border: 2px solid var(--border);
    display: flex; align-items: center; justify-content: center;
    font-size: .8rem; font-weight: 700;
    transition: all .3s; flex-shrink: 0;
  }
  .step.active .step-num { border-color: var(--accent); background: var(--accent); color: #000; }
  .step.done   .step-num { border-color: var(--success); background: var(--success); color: #000; }
  .step-line { flex: 1; height: 2px; background: var(--border); margin: 0 .6rem; transition: background .3s; min-width: 20px; }
  .step-line.done { background: var(--success); }

  .step-panel { display: none; }
  .step-panel.active { display: block; animation: fadeUp .4s ease both; }
  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(16px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  .card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 1.8rem;
    margin-bottom: 1.2rem;
  }
  .card-title {
    font-family: var(--font-head); font-size: 1.1rem; font-weight: 700;
    margin-bottom: 1.2rem; letter-spacing: -.01em;
  }
  .card-title small { color: var(--muted); font-weight: 400; font-size: .8rem; margin-left: .5rem; }

  .vtype-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(130px, 1fr)); gap: 1rem; }
  .vtype-card {
    border: 2px solid var(--border); border-radius: var(--radius);
    padding: 1.2rem .8rem; text-align: center;
    cursor: pointer; transition: all .2s; background: var(--surface2);
  }
  .vtype-card:hover  { border-color: var(--accent); transform: translateY(-2px); }
  .vtype-card.active { border-color: var(--accent); background: rgba(240,180,41,.1); }
  .vtype-icon { font-size: 2rem; margin-bottom: .5rem; display: block; }
  .vtype-label { font-family: var(--font-head); font-size: .82rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; }

  .vehicle-chip {
    display: inline-flex; align-items: center; gap: .5rem;
    border: 2px solid var(--border); border-radius: 999px; padding: .4rem 1rem;
    cursor: pointer; background: var(--surface2);
    font-size: .85rem; margin: .3rem .3rem 0 0; transition: all .2s;
  }
  .vehicle-chip:hover  { border-color: var(--accent); }
  .vehicle-chip.active { border-color: var(--accent); background: rgba(240,180,41,.12); color: var(--accent); }
  .vehicle-chip .chip-dot { width: 8px; height: 8px; border-radius: 50%; background: var(--accent); }

  .service-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: .8rem; }
  .service-item {
    border: 2px solid var(--border); border-radius: 10px;
    padding: .9rem 1rem; cursor: pointer;
    background: var(--surface2); transition: all .2s;
    font-size: .9rem; display: flex; align-items: center; gap: .6rem;
  }
  .service-item::before { content: '⚙'; font-size: 1rem; opacity: .5; transition: opacity .2s; }
  .service-item:hover  { border-color: var(--accent); }
  .service-item:hover::before { opacity: 1; }
  .service-item.active { border-color: var(--accent); background: rgba(240,180,41,.1); color: var(--accent); font-weight: 600; }
  .service-item.active::before { opacity: 1; }

  /* Price estimate tag */
  .price-tag {
    display: none;
    margin-top: 1.2rem;
    background: rgba(240,180,41,.08);
    border: 1px solid rgba(240,180,41,.35);
    border-radius: 10px;
    padding: 1rem 1.2rem;
    align-items: center;
    gap: .8rem;
    font-size: .95rem;
  }
  .price-tag.visible { display: flex; }
  .price-tag-amount {
    color: var(--accent);
    font-family: var(--font-head);
    font-size: 1.4rem;
    font-weight: 700;
  }
  .price-tag-note {
    color: var(--muted);
    font-size: .75rem;
    margin-left: auto;
  }

  .mechanic-list { display: flex; flex-direction: column; gap: 1rem; }
  .mechanic-card {
    border: 2px solid var(--border); border-radius: var(--radius);
    padding: 1.2rem; background: var(--surface2);
    display: flex; align-items: center; gap: 1.2rem;
    cursor: pointer; transition: all .2s;
  }
  .mechanic-card:hover  { border-color: var(--accent); transform: translateX(4px); }
  .mechanic-card.active { border-color: var(--accent); background: rgba(240,180,41,.08); }
  .mechanic-avatar {
    width: 56px; height: 56px; border-radius: 50%;
    background: var(--border); flex-shrink: 0;
    overflow: hidden; display: flex; align-items: center; justify-content: center;
    font-size: 1.4rem;
  }
  .mechanic-avatar img { width: 100%; height: 100%; object-fit: cover; }
  .mechanic-info { flex: 1; min-width: 0; }
  .mechanic-name { font-family: var(--font-head); font-weight: 700; font-size: 1rem; }
  .mechanic-shop { color: var(--muted); font-size: .82rem; margin-top: .15rem; }
  .mechanic-meta { display: flex; flex-wrap: wrap; gap: .5rem; margin-top: .5rem; }
  .badge {
    font-size: .72rem; font-weight: 600; padding: .25rem .7rem; border-radius: 999px;
    font-family: var(--font-head); letter-spacing: .04em; text-transform: uppercase;
  }
  .badge-online  { background: rgba(45,212,160,.15); color: var(--success); border: 1px solid rgba(45,212,160,.3); }
  .badge-offline { background: rgba(138,138,158,.12); color: var(--muted); border: 1px solid var(--border); }
  .badge-exp     { background: rgba(240,180,41,.12); color: var(--accent); border: 1px solid rgba(240,180,41,.25); }
  .stars { color: var(--accent); font-size: .8rem; }
  .mechanic-check {
    width: 22px; height: 22px; border-radius: 50%;
    border: 2px solid var(--border); flex-shrink: 0;
    display: flex; align-items: center; justify-content: center;
    transition: all .2s;
  }
  .mechanic-card.active .mechanic-check { border-color: var(--accent); background: var(--accent); }
  .mechanic-card.active .mechanic-check::after { content: '✓'; font-size: .7rem; color: #000; font-weight: 900; }

  .form-group { margin-bottom: 1.2rem; }
  .form-group label {
    display: block; font-size: .82rem; font-weight: 600;
    color: var(--muted); margin-bottom: .45rem;
    font-family: var(--font-head); text-transform: uppercase; letter-spacing: .06em;
  }
  .form-control {
    width: 100%; background: var(--surface2);
    border: 2px solid var(--border); border-radius: 10px;
    color: var(--text); font-family: var(--font-body); font-size: .95rem;
    padding: .75rem 1rem; outline: none; transition: border-color .2s;
  }
  .form-control:focus { border-color: var(--accent); }
  textarea.form-control { resize: vertical; min-height: 90px; }

  .summary-row {
    display: flex; justify-content: space-between; align-items: center;
    padding: .75rem 0; border-bottom: 1px solid var(--border); font-size: .9rem;
  }
  .summary-row:last-child { border-bottom: none; }
  .summary-label { color: var(--muted); font-size: .82rem; }
  .summary-value { font-weight: 600; font-family: var(--font-head); text-align: right; }

  .btn-row { display: flex; gap: .8rem; justify-content: flex-end; margin-top: 1.5rem; }
  .btn {
    padding: .75rem 1.8rem; border-radius: 10px; border: none;
    font-family: var(--font-head); font-weight: 700; font-size: .9rem;
    cursor: pointer; transition: all .2s; letter-spacing: .03em;
  }
  .btn-primary { background: var(--accent); color: #000; }
  .btn-primary:hover { background: #f5c842; transform: translateY(-1px); }
  .btn-primary:disabled { opacity: .4; cursor: not-allowed; transform: none; }
  .btn-ghost { background: transparent; color: var(--muted); border: 2px solid var(--border); }
  .btn-ghost:hover { border-color: var(--text); color: var(--text); }

  .alert { border-radius: 10px; padding: 1rem 1.2rem; margin-bottom: 1.2rem; font-size: .9rem; display: flex; gap: .6rem; align-items: flex-start; }
  .alert-success { background: rgba(45,212,160,.1); border: 1px solid rgba(45,212,160,.3); color: var(--success); }
  .alert-danger  { background: rgba(240,96,96,.1);  border: 1px solid rgba(240,96,96,.3); color: var(--danger); }

  .spinner { display: inline-block; width: 20px; height: 20px; border: 3px solid var(--border); border-top-color: var(--accent); border-radius: 50%; animation: spin .6s linear infinite; }
  @keyframes spin { to { transform: rotate(360deg); } }
  .loading-row { display: flex; justify-content: center; padding: 2rem; }

  .empty { text-align: center; padding: 2rem; color: var(--muted); }
  .empty-icon { font-size: 2.5rem; margin-bottom: .6rem; }

  @media (max-width: 560px) {
    .vtype-grid { grid-template-columns: repeat(3, 1fr); }
    .stepper { gap: 0; }
    .step span:not(.step-num) { display: none; }
    .service-grid { grid-template-columns: 1fr 1fr; }
    .price-tag { flex-wrap: wrap; }
    .price-tag-note { margin-left: 0; }
  }
</style>
</head>
<body>
<div class="page-wrap">

  <div class="page-header">
    <h1>Book a <span>Service</span></h1>
    <p>Choose your vehicle, pick a service, and get matched with the right mechanic.</p>
  </div>

  <?php if ($booking_success): ?>
  <div class="alert alert-success">✅ <?= htmlspecialchars($booking_success) ?>
    &nbsp;<a href="../customer/bookings.php" style="color:inherit;font-weight:700;">View Bookings →</a>
  </div>
  <?php endif; ?>
  <?php if ($booking_error): ?>
  <div class="alert alert-danger">⚠ <?= htmlspecialchars($booking_error) ?></div>
  <?php endif; ?>

  <div class="stepper">
    <div class="step active" id="stp1"><span class="step-num">1</span><span>Vehicle</span></div>
    <div class="step-line" id="line1"></div>
    <div class="step" id="stp2"><span class="step-num">2</span><span>Service</span></div>
    <div class="step-line" id="line2"></div>
    <div class="step" id="stp3"><span class="step-num">3</span><span>Mechanic</span></div>
    <div class="step-line" id="line3"></div>
    <div class="step" id="stp4"><span class="step-num">4</span><span>Details</span></div>
  </div>

  <!-- STEP 1 – Vehicle -->
  <div class="step-panel active" id="panel1">
    <div class="card">
      <div class="card-title">Select Vehicle Type <small>What are we fixing?</small></div>
      <div class="vtype-grid">
        <div class="vtype-card" data-type="CAR"><span class="vtype-icon">🚗</span><span class="vtype-label">Car</span></div>
        <div class="vtype-card" data-type="MOTORCYCLE"><span class="vtype-icon">🏍️</span><span class="vtype-label">Motorcycle</span></div>
        <div class="vtype-card" data-type="TRUCK"><span class="vtype-icon">🚛</span><span class="vtype-label">Truck</span></div>
        <div class="vtype-card" data-type="VAN"><span class="vtype-icon">🚐</span><span class="vtype-label">Van</span></div>
        <div class="vtype-card" data-type="BUS"><span class="vtype-icon">🚌</span><span class="vtype-label">Bus</span></div>
        <div class="vtype-card" data-type="SUV"><span class="vtype-icon">🚙</span><span class="vtype-label">SUV</span></div>
      </div>
    </div>

    <?php if (!empty($vehicles)): ?>
    <div class="card">
      <div class="card-title">My Vehicles <small>optional — quick-select</small></div>
      <div>
        <?php foreach ($vehicles as $v): ?>
        <span class="vehicle-chip" data-vid="<?= $v['id'] ?>" data-vtype="<?= strtoupper($v['vehicle_type']) ?>">
          <span class="chip-dot"></span>
          <?= htmlspecialchars($v['brand'] . ' ' . $v['model']) ?>
          <span style="color:var(--muted);font-size:.78rem;">(<?= htmlspecialchars($v['plate_number']) ?>)</span>
        </span>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>

    <div class="btn-row">
      <button class="btn btn-primary" id="btn1next" disabled>Next: Choose Service →</button>
    </div>
  </div>

  <!-- STEP 2 – Service -->
  <div class="step-panel" id="panel2">
    <div class="card">
      <div class="card-title">Select Service <small id="service-for-label"></small></div>
      <div id="service-list">
        <div class="loading-row"><div class="spinner"></div></div>
      </div>
      <!-- Price estimate shown here after selecting a service -->
      <div class="price-tag" id="price-tag">
        <span style="font-size:1.5rem;">💰</span>
        <div>
          <div style="color:var(--muted);font-size:.78rem;margin-bottom:.2rem;">Estimated base price</div>
          <div class="price-tag-amount" id="price-tag-amount">—</div>
        </div>
        <div class="price-tag-note">* Final price set by mechanic</div>
      </div>
    </div>
    <div class="btn-row">
      <button class="btn btn-ghost" id="btn2back">← Back</button>
      <button class="btn btn-primary" id="btn2next" disabled>Next: Pick Mechanic →</button>
    </div>
  </div>

  <!-- STEP 3 – Mechanic -->
  <div class="step-panel" id="panel3">
    <div class="card">
      <div class="card-title">Available Mechanics <small id="mech-for-label"></small></div>
      <div id="mechanic-list">
        <div class="loading-row"><div class="spinner"></div></div>
      </div>
    </div>
    <div class="btn-row">
      <button class="btn btn-ghost" id="btn3back">← Back</button>
      <button class="btn btn-primary" id="btn3next" disabled>Next: Booking Details →</button>
    </div>
  </div>

  <!-- STEP 4 – Details & Submit -->
  <div class="step-panel" id="panel4">
    <div class="card">
      <div class="card-title">Booking Summary</div>
      <div id="summary-box"></div>
    </div>

    <form method="POST" id="booking-form">
      <input type="hidden" name="submit_booking" value="1">
      <input type="hidden" name="mechanic_id" id="fi_mechanic_id">
      <input type="hidden" name="vehicle_id"  id="fi_vehicle_id">
      <input type="hidden" name="service_type" id="fi_service_type">

      <div class="card">
        <div class="card-title">Service Details</div>

        <div class="form-group">
          <label>Preferred Date & Time</label>
          <input type="datetime-local" name="service_date" class="form-control" required
                 min="<?= date('Y-m-d\TH:i') ?>">
        </div>

        <div class="form-group">
          <label>Problem Description</label>
          <textarea name="problem_description" class="form-control"
                    placeholder="Describe the issue in detail…" required></textarea>
        </div>

        <div class="form-group">
          <label>📍 Your Location (optional)</label>
          <div style="display:flex;gap:.6rem;">
            <input type="number" step="any" name="latitude"  id="lat_input"  class="form-control" placeholder="Latitude">
            <input type="number" step="any" name="longitude" id="lng_input"  class="form-control" placeholder="Longitude">
            <button type="button" id="btn-gps" class="btn btn-ghost" style="padding:.75rem 1rem;white-space:nowrap;">📡 Get GPS</button>
          </div>
          <div id="gps-status" style="color:var(--muted);font-size:.8rem;margin-top:.4rem;"></div>
        </div>
      </div>

      <div class="btn-row">
        <button type="button" class="btn btn-ghost" id="btn4back">← Back</button>
        <button type="submit" class="btn btn-primary">🔧 Confirm Booking</button>
      </div>
    </form>
  </div>

</div><!-- /page-wrap -->

<script>
const state = {
  step: 1,
  vehicleType: null,
  vehicleId: null,
  vehicleLabel: '',
  serviceId: null,
  serviceName: null,
  servicePrice: null,
  mechanicId: null,
  mechanicName: null,
  mechanicShop: null,
};

function setStep(n) {
  for (let i = 1; i <= 4; i++) {
    document.getElementById(`panel${i}`).classList.toggle('active', i === n);
    const s = document.getElementById(`stp${i}`);
    s.classList.toggle('active', i === n);
    s.classList.toggle('done', i < n);
  }
  for (let i = 1; i <= 3; i++) {
    document.getElementById(`line${i}`).classList.toggle('done', i < n);
  }
  state.step = n;
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

function starsHtml(rating) {
  const full = Math.round(rating);
  return '★'.repeat(full) + '☆'.repeat(5 - full) +
    ` <span style="color:var(--muted)">(${rating})</span>`;
}

function formatPrice(price) {
  if (price === null || price === undefined) return 'Not listed';
  return '₱' + parseFloat(price).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

// ── Step 1 ──
document.querySelectorAll('.vtype-card').forEach(card => {
  card.addEventListener('click', () => {
    document.querySelectorAll('.vtype-card').forEach(c => c.classList.remove('active'));
    document.querySelectorAll('.vehicle-chip').forEach(c => c.classList.remove('active'));
    card.classList.add('active');
    state.vehicleType  = card.dataset.type;
    state.vehicleId    = null;
    state.vehicleLabel = card.querySelector('.vtype-label').textContent;
    document.getElementById('btn1next').disabled = false;
  });
});

document.querySelectorAll('.vehicle-chip').forEach(chip => {
  chip.addEventListener('click', () => {
    const vt = chip.dataset.vtype;
    document.querySelectorAll('.vtype-card').forEach(c => c.classList.toggle('active', c.dataset.type === vt));
    document.querySelectorAll('.vehicle-chip').forEach(c => c.classList.remove('active'));
    chip.classList.add('active');
    state.vehicleType  = vt;
    state.vehicleId    = chip.dataset.vid;
    state.vehicleLabel = chip.querySelector(':not(.chip-dot)').textContent.trim();
    document.getElementById('btn1next').disabled = false;
  });
});

document.getElementById('btn1next').addEventListener('click', () => {
  document.getElementById('service-for-label').textContent = `for ${state.vehicleLabel}`;
  setStep(2);
  loadServices();
});

// ── Step 2 ──
async function loadServices() {
  const box = document.getElementById('service-list');
  box.innerHTML = '<div class="loading-row"><div class="spinner"></div></div>';

  // Hide price tag when reloading
  document.getElementById('price-tag').classList.remove('visible');

  const res  = await fetch(`?ajax=services&vehicle_type=${encodeURIComponent(state.vehicleType)}`);
  const data = await res.json();

  if (!data.length) {
    box.innerHTML = '<div class="empty"><div class="empty-icon">🔍</div>No services found for this vehicle type.</div>';
    return;
  }

  box.innerHTML = '<div class="service-grid">' +
    data.map(s =>
      `<div class="service-item" data-id="${s.id}" data-name="${s.service_name}">${s.service_name}</div>`
    ).join('') +
  '</div>';

  box.querySelectorAll('.service-item').forEach(item => {
    item.addEventListener('click', async () => {
      box.querySelectorAll('.service-item').forEach(x => x.classList.remove('active'));
      item.classList.add('active');
      state.serviceId    = item.dataset.id;
      state.serviceName  = item.dataset.name;
      state.servicePrice = null;
      document.getElementById('btn2next').disabled = false;

      // Show price tag with loading state
      const priceTag    = document.getElementById('price-tag');
      const priceAmount = document.getElementById('price-tag-amount');
      priceTag.classList.add('visible');
      priceAmount.textContent = 'Loading…';

      try {
        const pr   = await fetch(`?ajax=price&vehicle_type=${encodeURIComponent(state.vehicleType)}&service_id=${encodeURIComponent(state.serviceId)}`);
        const pdat = await pr.json();
        state.servicePrice   = pdat.base_price;
        priceAmount.textContent = formatPrice(state.servicePrice);
      } catch {
        priceAmount.textContent = 'Unavailable';
      }
    });
  });
}

document.getElementById('btn2back').addEventListener('click', () => {
  state.serviceName  = null;
  state.servicePrice = null;
  document.getElementById('btn2next').disabled = true;
  document.getElementById('price-tag').classList.remove('visible');
  setStep(1);
});

document.getElementById('btn2next').addEventListener('click', () => {
  document.getElementById('mech-for-label').textContent = `${state.serviceName} · ${state.vehicleLabel}`;
  setStep(3);
  loadMechanics();
});

// ── Step 3 ──
async function loadMechanics() {
  const box = document.getElementById('mechanic-list');
  box.innerHTML = '<div class="loading-row"><div class="spinner"></div></div>';
  const res  = await fetch(`?ajax=mechanics&vehicle_type=${encodeURIComponent(state.vehicleLabel)}&service_name=${encodeURIComponent(state.serviceName)}`);
  const data = await res.json();

  if (!data.length) {
    box.innerHTML = '<div class="empty"><div class="empty-icon">🔧</div>No mechanics found for this combination. Try a different service.</div>';
    return;
  }

  box.innerHTML = '<div class="mechanic-list">' + data.map(m => {
    const avatar = m.profile_photo ? `<img src="../../${m.profile_photo}" alt="">` : `👷`;
    const avail  = m.availability === 'online'
      ? '<span class="badge badge-online">● Online</span>'
      : '<span class="badge badge-offline">○ Offline</span>';
    return `
      <div class="mechanic-card" data-id="${m.id}" data-name="${m.full_name}" data-shop="${m.workshop_name || ''}">
        <div class="mechanic-avatar">${avatar}</div>
        <div class="mechanic-info">
          <div class="mechanic-name">${m.full_name}</div>
          <div class="mechanic-shop">${m.workshop_name || 'Independent Mechanic'}</div>
          <div class="mechanic-meta">
            ${avail}
            <span class="badge badge-exp">${m.experience_years} yr${m.experience_years != 1 ? 's' : ''} exp</span>
            <span class="stars">${starsHtml(m.avg_rating)} <span style="color:var(--muted);font-size:.75rem;">${m.total_reviews} review${m.total_reviews != 1 ? 's' : ''}</span></span>
          </div>
        </div>
        <div class="mechanic-check"></div>
      </div>`;
  }).join('') + '</div>';

  box.querySelectorAll('.mechanic-card').forEach(card => {
    card.addEventListener('click', () => {
      box.querySelectorAll('.mechanic-card').forEach(c => c.classList.remove('active'));
      card.classList.add('active');
      state.mechanicId   = card.dataset.id;
      state.mechanicName = card.dataset.name;
      state.mechanicShop = card.dataset.shop;
      document.getElementById('btn3next').disabled = false;
    });
  });
}

document.getElementById('btn3back').addEventListener('click', () => {
  state.mechanicId = null;
  document.getElementById('btn3next').disabled = true;
  setStep(2);
});

document.getElementById('btn3next').addEventListener('click', () => {
  document.getElementById('fi_mechanic_id').value  = state.mechanicId;
  document.getElementById('fi_vehicle_id').value   = state.vehicleId || '';
  document.getElementById('fi_service_type').value = state.serviceName;

  const priceRow = state.servicePrice !== null
    ? `<div class="summary-row">
         <span class="summary-label">Estimated Price</span>
         <span class="summary-value" style="color:var(--accent);font-size:1.15rem;">
           ${formatPrice(state.servicePrice)}
           <span style="color:var(--muted);font-size:.72rem;font-weight:400;display:block;">base rate · final price set by mechanic</span>
         </span>
       </div>`
    : '';

  document.getElementById('summary-box').innerHTML = `
    <div class="summary-row">
      <span class="summary-label">Vehicle Type</span>
      <span class="summary-value">${state.vehicleLabel}</span>
    </div>
    <div class="summary-row">
      <span class="summary-label">Service</span>
      <span class="summary-value">${state.serviceName}</span>
    </div>
    ${priceRow}
    <div class="summary-row">
      <span class="summary-label">Mechanic</span>
      <span class="summary-value">${state.mechanicName}${state.mechanicShop ? ' · ' + state.mechanicShop : ''}</span>
    </div>
    ${state.vehicleId ? `<div class="summary-row"><span class="summary-label">My Vehicle</span><span class="summary-value">Vehicle #${state.vehicleId}</span></div>` : ''}
  `;
  setStep(4);
});

document.getElementById('btn4back').addEventListener('click', () => setStep(3));

// ── GPS ──
document.getElementById('btn-gps').addEventListener('click', () => {
  const status = document.getElementById('gps-status');
  if (!navigator.geolocation) { status.textContent = 'Geolocation not supported.'; return; }
  status.textContent = 'Locating…';
  navigator.geolocation.getCurrentPosition(pos => {
    document.getElementById('lat_input').value = pos.coords.latitude.toFixed(7);
    document.getElementById('lng_input').value = pos.coords.longitude.toFixed(7);
    status.textContent = '✅ Location captured.';
  }, () => { status.textContent = '⚠ Unable to get location.'; });
});
</script>
</body>
</html>