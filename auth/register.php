<?php
session_start();
require_once __DIR__ . '/../config/db.php';

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $role             = $_POST['role'] ?? '';
    $full_name        = trim($_POST['full_name'] ?? '');
    $phone            = trim($_POST['phone'] ?? '');
    $email            = trim($_POST['email'] ?? '');
    $password         = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($role) || empty($full_name) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = "Please fill in all required fields.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {

        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);

        if ($check->rowCount() > 0) {
            $error = "Email already registered.";
        } else {

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare(
                "INSERT INTO users (email, password, role, status) VALUES (?, ?, ?, 'active')"
            );
            $stmt->execute([$email, $hashedPassword, $role]);
            $user_id = $conn->lastInsertId();

            if ($role === 'customer') {

                $address      = trim($_POST['address'] ?? '');
                $vehicle_type = trim($_POST['vehicle_type'] ?? '');
                $vehicle_model= trim($_POST['vehicle_model'] ?? '');

                $stmt = $conn->prepare(
                    "INSERT INTO customers (user_id, full_name, phone, address) VALUES (?, ?, ?, ?)"
                );
                $stmt->execute([$user_id, $full_name, $phone, $address]);
                $customer_id = $conn->lastInsertId();

                if (!empty($vehicle_type) && !empty($vehicle_model)) {
                    $stmt = $conn->prepare(
                        "INSERT INTO customer_vehicles (customer_id, vehicle_type, model) VALUES (?, ?, ?)"
                    );
                    $stmt->execute([$customer_id, $vehicle_type, $vehicle_model]);
                }

            } elseif ($role === 'mechanic') {

                $workshop_name      = trim($_POST['workshop_name'] ?? '');
                $experience_years   = intval($_POST['experience_years'] ?? 0);
                $selected_specialties = $_POST['specialties'] ?? [];

                $stmt = $conn->prepare(
                    "INSERT INTO mechanics (user_id, full_name, phone, workshop_name, experience_years) VALUES (?, ?, ?, ?, ?)"
                );
                $stmt->execute([$user_id, $full_name, $phone, $workshop_name, $experience_years]);
                $mechanic_id = $conn->lastInsertId();

                if (!empty($selected_specialties)) {
                    $stmt = $conn->prepare(
                        "INSERT INTO mechanic_specialties (mechanic_id, specialty_name) VALUES (?, ?)"
                    );
                    foreach ($selected_specialties as $specialty) {
                        $clean = htmlspecialchars(strip_tags(trim($specialty)));
                        if (!empty($clean)) {
                            $stmt->execute([$mechanic_id, $clean]);
                        }
                    }
                }

                if (!empty($_FILES['documents']['name'][0])) {
                    $total     = count($_FILES['documents']['name']);
                    $uploadDir = __DIR__ . '/../uploads/mechanic_docs/';
                    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

                    for ($i = 0; $i < $total; $i++) {
                        $tmpName = $_FILES['documents']['tmp_name'][$i];
                        $name    = basename($_FILES['documents']['name'][$i]);
                        $path    = $uploadDir . time() . "_" . $name;

                        if (move_uploaded_file($tmpName, $path)) {
                            $stmt = $conn->prepare(
                                "INSERT INTO mechanic_documents (mechanic_id, document_type, file_path) VALUES (?, ?, ?)"
                            );
                            $stmt->execute([$mechanic_id, $name, $path]);
                        }
                    }
                }
            }

            $_SESSION['success'] = "Registration successful! You can now login.";
            header("Location: login.php");
            exit();
        }
    }
}

$specialties = [
    "Engine Repair","Transmission Repair","Brake System","Electrical System",
    "Air Conditioning","Suspension & Steering","Exhaust System","Fuel System",
    "Cooling System","Tire & Wheel","Oil Change","Battery & Charging",
    "Diagnostics","Body & Paint","Windshield & Glass","4WD / AWD Systems",
    "Hybrid & Electric","Welding","Fleet Maintenance","Motorcycle Repair",
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register – VSMS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }

        :root {
            --rust:    #C0441F;
            --amber:   #E8843A;
            --cream:   #F5EFE6;
            --sand:    #E8D9C4;
            --charcoal:#1C1C1E;
            --iron:    #3A3A3C;
            --smoke:   #8A8A8E;
            --white:   #FAFAF8;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--white);
            min-height: 100vh;
            display: flex;
            overflow-x: hidden;
        }

        /* ── LEFT SIDEBAR (sticky) ─────────────────── */
        .left-panel {
            width: 400px;
            min-width: 400px;
            background: var(--charcoal);
            position: sticky;
            top: 0;
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 44px 44px 40px;
            overflow: hidden;
        }

        /* bg glows */
        .left-panel::before {
            content:'';
            position:absolute; top:-100px; left:-80px;
            width:400px; height:400px; border-radius:50%;
            background: radial-gradient(circle, rgba(192,68,31,.2) 0%, transparent 70%);
            pointer-events:none;
        }
        .left-panel::after {
            content:'';
            position:absolute; bottom:-80px; right:-60px;
            width:320px; height:320px; border-radius:50%;
            background: radial-gradient(circle, rgba(232,132,58,.12) 0%, transparent 70%);
            pointer-events:none;
        }

        /* decorative circles */
        .dc { position:absolute; border-radius:50%; pointer-events:none; }
        .dc1 { width:70px; height:70px; top:32px; right:40px; background:var(--rust); opacity:.65; }
        .dc2 { width:14px; height:14px; top:130px; right:140px; background:var(--amber); opacity:.9; }
        .dc3 { width:22px; height:22px; top:200px; left:200px; background:rgba(232,132,58,.35); }
        .dc4 { width:10px; height:10px; bottom:180px; right:100px; background:var(--rust); opacity:.5; }

        .gear { position:absolute; color:var(--rust); opacity:.7; }
        .gear1 { top:24px; left:44px; font-size:26px; animation:spin-slow 14s linear infinite; }
        .gear2 { top:46px; left:76px; font-size:14px; color:var(--amber); opacity:.55; animation:spin-slow 9s linear infinite reverse; }
        @keyframes spin-slow { to { transform:rotate(360deg); } }

        /* logo */
        .logo-mark {
            display:flex; align-items:center; gap:10px;
            position:relative; z-index:2;
        }
        .logo-icon {
            width:40px; height:40px;
            background:var(--rust); border-radius:10px;
            display:flex; align-items:center; justify-content:center;
        }
        .logo-icon i { color:#fff; font-size:17px; }
        .logo-name {
            font-family:'Syne',sans-serif; font-weight:700;
            font-size:18px; color:var(--white); letter-spacing:.5px;
        }
        .logo-name span { color:var(--amber); }

        /* steps tracker */
        .steps-wrap {
            position:relative; z-index:2;
            flex:1; display:flex; flex-direction:column;
            justify-content:center; gap:0;
            padding: 20px 0;
        }
        .step-item {
            display:flex; align-items:flex-start; gap:16px;
            padding: 14px 0;
            position:relative;
        }
        .step-item:not(:last-child)::after {
            content:'';
            position:absolute; left:19px; top:50px;
            width:2px; height:calc(100% - 30px);
            background:rgba(255,255,255,.12);
        }
        .step-dot {
            width:40px; height:40px; border-radius:50%;
            display:flex; align-items:center; justify-content:center;
            flex-shrink:0;
            font-size:14px; font-weight:700; font-family:'Syne',sans-serif;
            transition: all .3s;
        }
        .step-dot.active   { background:var(--rust); color:#fff; box-shadow:0 4px 14px rgba(192,68,31,.45); }
        .step-dot.done     { background:rgba(232,132,58,.25); color:var(--amber); border:2px solid var(--amber); }
        .step-dot.inactive { background:rgba(255,255,255,.08); color:rgba(255,255,255,.35); border:2px solid rgba(255,255,255,.12); }
        .step-text { padding-top:6px; }
        .step-label { font-family:'Syne',sans-serif; font-size:13px; font-weight:700; color:rgba(255,255,255,.9); margin-bottom:3px; }
        .step-desc  { font-size:12px; color:rgba(255,255,255,.4); line-height:1.5; }

        /* bottom badges */
        .side-badges {
            position:relative; z-index:2;
            display:flex; flex-direction:column; gap:10px;
        }
        .side-badge {
            display:flex; align-items:center; gap:10px;
            background:rgba(255,255,255,.05);
            border:1px solid rgba(255,255,255,.08);
            border-radius:10px; padding:10px 14px;
            font-size:12.5px; color:rgba(255,255,255,.6);
        }
        .side-badge i { color:var(--amber); font-size:14px; width:16px; text-align:center; }

        /* ── RIGHT / FORM AREA ─────────────────────── */
        .right-panel {
            flex:1; overflow-y:auto;
            padding: 56px 64px;
            background: var(--white);
        }

        .form-box {
            max-width: 580px;
            animation: fadeUp .6s ease-out both;
        }
        @keyframes fadeUp {
            from { opacity:0; transform:translateY(20px); }
            to   { opacity:1; transform:translateY(0); }
        }

        .form-box h2 {
            font-family:'Syne',sans-serif; font-weight:800;
            font-size:28px; color:var(--charcoal); margin-bottom:6px;
        }
        .form-box .subtitle {
            font-size:14px; color:var(--smoke); margin-bottom:36px;
        }

        /* alerts */
        .alert {
            padding:13px 16px; border-radius:10px;
            font-size:13.5px; display:flex; align-items:center;
            gap:10px; margin-bottom:24px; font-weight:500;
            animation:fadeUp .4s ease both;
        }
        .alert-error   { background:#fdf0ee; color:#b83c1f; border:1px solid #f0c4ba; }
        .alert-success { background:#eef7f0; color:#246b38; border:1px solid #b8dfc2; }
        .alert i { flex-shrink:0; }

        /* section headers */
        .section-header {
            display:flex; align-items:center; gap:10px;
            font-family:'Syne',sans-serif; font-weight:700;
            font-size:13px; text-transform:uppercase; letter-spacing:1px;
            color:var(--smoke);
            margin: 32px 0 20px;
            padding-bottom: 10px;
            border-bottom: 1.5px solid var(--sand);
        }
        .section-header i { color:var(--rust); font-size:14px; }
        .section-header:first-child { margin-top:0; }

        /* form grid */
        .form-grid {
            display:grid; gap:20px;
        }
        .col-2 { grid-template-columns:1fr 1fr; }
        .col-1 { grid-template-columns:1fr; }

        /* form group */
        .form-group { display:flex; flex-direction:column; gap:8px; }
        .form-group label {
            font-size:13px; font-weight:500;
            color:var(--iron); letter-spacing:.2px;
        }
        .form-group .req { color:var(--rust); }

        /* input */
        .input-field { position:relative; }
        .input-field i.icon {
            position:absolute; left:14px; top:50%;
            transform:translateY(-50%);
            color:var(--smoke); font-size:14px;
            pointer-events:none; transition:color .2s;
        }
        .input-field input,
        .input-field select {
            width:100%;
            padding:12px 14px 12px 40px;
            border:1.5px solid var(--sand); border-radius:10px;
            font-size:14px; font-family:'DM Sans',sans-serif;
            background:var(--cream); color:var(--charcoal);
            transition:all .25s; appearance:none;
        }
        .input-field input::placeholder { color:#b0a898; }
        .input-field input:focus,
        .input-field select:focus {
            outline:none; border-color:var(--rust);
            background:#fff; box-shadow:0 0 0 3px rgba(192,68,31,.1);
        }
        .input-field input:focus + .icon { color:var(--rust); }

        /* eye btn */
        .eye-btn {
            position:absolute; right:12px; top:50%;
            transform:translateY(-50%);
            background:none; border:none; cursor:pointer;
            color:var(--smoke); font-size:14px;
            padding:4px; transition:color .2s;
        }
        .eye-btn:hover { color:var(--rust); }

        /* file input */
        .file-input-wrap { position:relative; }
        .file-input-wrap input[type="file"] {
            width:100%; padding:11px 14px;
            border:1.5px dashed var(--sand); border-radius:10px;
            font-size:13.5px; font-family:'DM Sans',sans-serif;
            background:var(--cream); color:var(--charcoal);
            cursor:pointer; transition:all .25s;
        }
        .file-input-wrap input[type="file"]:hover { border-color:var(--rust); background:#fff; }
        .file-hint { font-size:12px; color:var(--smoke); margin-top:5px; }
        .file-hint i { color:var(--amber); }

        /* role cards */
        .role-grid { display:grid; grid-template-columns:1fr 1fr; gap:14px; }
        .role-card {
            position:relative; cursor:pointer;
            padding:20px 18px; border-radius:14px;
            border:2px solid var(--sand); background:var(--cream);
            transition:all .25s; text-align:center;
        }
        .role-card input[type="radio"] { display:none; }
        .role-card:hover { border-color:var(--rust); transform:translateY(-2px); box-shadow:0 6px 18px rgba(192,68,31,.12); }
        .role-card.active {
            border-color:var(--rust); background:#fff3ef;
            box-shadow:0 6px 20px rgba(192,68,31,.18);
        }
        .role-card.active::after {
            content:'\f00c';
            font-family:'Font Awesome 6 Free'; font-weight:900;
            position:absolute; top:10px; right:10px;
            width:22px; height:22px; border-radius:50%;
            background:var(--rust); color:#fff;
            font-size:10px; display:flex; align-items:center; justify-content:center;
            line-height:22px;
        }
        .role-card i.role-icon { font-size:30px; color:var(--rust); margin-bottom:10px; display:block; }
        .role-title { font-family:'Syne',sans-serif; font-weight:700; font-size:14px; color:var(--charcoal); margin-bottom:4px; }
        .role-desc  { font-size:12px; color:var(--smoke); }

        /* conditional fields */
        .conditional { animation:fadeUp .35s ease both; }

        /* specialty chips */
        .chips-wrap { display:flex; flex-wrap:wrap; gap:8px; }
        .chip-label { cursor:pointer; }
        .chip-label input[type="checkbox"] { display:none; }
        .chip-label span {
            display:inline-block; padding:6px 14px;
            border:1.5px solid var(--sand); border-radius:20px;
            font-size:12.5px; color:var(--iron);
            background:var(--cream); transition:all .2s;
            font-weight:500;
        }
        .chip-label span:hover { border-color:var(--rust); color:var(--rust); }
        .chip-label input:checked + span { background:var(--rust); border-color:var(--rust); color:#fff; }

        /* password strength */
        .strength-bar {
            height:4px; background:var(--sand); border-radius:4px;
            margin-top:8px; overflow:hidden;
        }
        .strength-fill { height:100%; width:0; border-radius:4px; transition:all .4s; }
        .strength-text { font-size:12px; color:var(--smoke); margin-top:5px; }

        /* password match */
        .pw-match { font-size:12px; margin-top:5px; }

        /* submit btn */
        .btn-submit {
            width:100%; padding:15px;
            background:var(--charcoal); color:#fff;
            border:none; border-radius:10px;
            font-family:'Syne',sans-serif; font-weight:700;
            font-size:15px; letter-spacing:.5px;
            cursor:pointer; transition:all .25s;
            display:flex; align-items:center; justify-content:center; gap:10px;
            position:relative; overflow:hidden;
            margin-top:8px;
        }
        .btn-submit::before {
            content:''; position:absolute; inset:0;
            background:linear-gradient(135deg, var(--rust), var(--amber));
            opacity:0; transition:opacity .3s;
        }
        .btn-submit:hover::before { opacity:1; }
        .btn-submit span, .btn-submit i { position:relative; z-index:1; }
        .btn-submit:hover { transform:translateY(-2px); box-shadow:0 8px 24px rgba(192,68,31,.35); }
        .btn-submit:active { transform:translateY(0); }

        /* login link */
        .login-link {
            text-align:center; margin-top:24px;
            font-size:13.5px; color:var(--smoke);
            padding-top:24px; border-top:1.5px solid var(--sand);
        }
        .login-link a { color:var(--rust); font-weight:600; text-decoration:none; }
        .login-link a:hover { opacity:.7; }

        /* loading overlay */
        .loading-overlay {
            display:none; position:fixed; inset:0;
            background:rgba(0,0,0,.65); z-index:9999;
            justify-content:center; align-items:center;
        }
        .loading-overlay.active { display:flex; }
        .spinner {
            width:48px; height:48px; border-radius:50%;
            border:4px solid rgba(255,255,255,.2);
            border-top-color:var(--amber);
            animation:spin .9s linear infinite;
        }
        @keyframes spin { to { transform:rotate(360deg); } }

        /* responsive */
        @media (max-width: 900px) {
            .left-panel { display:none; }
            .right-panel { padding:36px 24px; }
            .col-2 { grid-template-columns:1fr; }
        }
        @media (max-width: 540px) {
            .role-grid { grid-template-columns:1fr; }
        }
    </style>
</head>
<body>

<div class="loading-overlay" id="loadingOverlay">
    <div class="spinner"></div>
</div>

<!-- ══ LEFT SIDEBAR ══════════════════════════════════════ -->
<div class="left-panel">
    <i class="fas fa-cog gear gear1"></i>
    <i class="fas fa-cog gear gear2"></i>
    <div class="dc dc1"></div>
    <div class="dc dc2"></div>
    <div class="dc dc3"></div>
    <div class="dc dc4"></div>

    <div class="logo-mark">
        <div class="logo-icon"><i class="fas fa-wrench"></i></div>
        <div class="logo-name">VS<span>MS</span></div>
    </div>

    <div class="steps-wrap">
        <div class="step-item">
            <div class="step-dot active" id="step1dot">1</div>
            <div class="step-text">
                <div class="step-label">Your Details</div>
                <div class="step-desc">Name, email &amp; contact info</div>
            </div>
        </div>
        <div class="step-item">
            <div class="step-dot inactive" id="step2dot">2</div>
            <div class="step-text">
                <div class="step-label">Choose Role</div>
                <div class="step-desc">Customer or Mechanic</div>
            </div>
        </div>
        <div class="step-item">
            <div class="step-dot inactive" id="step3dot">3</div>
            <div class="step-text">
                <div class="step-label">Role Details</div>
                <div class="step-desc">Vehicle or workshop info</div>
            </div>
        </div>
        <div class="step-item">
            <div class="step-dot inactive" id="step4dot">4</div>
            <div class="step-text">
                <div class="step-label">Secure Password</div>
                <div class="step-desc">Create your login credentials</div>
            </div>
        </div>
    </div>

    <div class="side-badges">
        <div class="side-badge"><i class="fas fa-shield-halved"></i> Your data is encrypted &amp; safe</div>
        <div class="side-badge"><i class="fas fa-clock"></i> Takes less than 2 minutes</div>
        <div class="side-badge"><i class="fas fa-check-circle"></i> Free to join, always</div>
    </div>
</div>

<!-- ══ RIGHT / FORM AREA ══════════════════════════════════ -->
<div class="right-panel">
    <div class="form-box">

        <h2>Create Your Account</h2>
        <p class="subtitle">Join the VSMS platform and get started today.</p>

        <?php if ($error): ?>
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i>
            <?= htmlspecialchars($error) ?>
        </div>
        <?php endif; ?>

        <?php if ($success): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i>
            <?= htmlspecialchars($success) ?>
        </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" id="registerForm">

            <!-- ── BASIC INFO ─────────────────────── -->
            <div class="section-header"><i class="fas fa-user"></i> Basic Information</div>

            <div class="form-grid col-2">
                <div class="form-group">
                    <label>Full Name <span class="req">*</span></label>
                    <div class="input-field">
                        <i class="fas fa-user icon"></i>
                        <input type="text" name="full_name" placeholder="Juan dela Cruz" required
                               value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label>Phone Number</label>
                    <div class="input-field">
                        <i class="fas fa-phone icon"></i>
                        <input type="text" name="phone" placeholder="+63 9XX XXX XXXX"
                               value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                    </div>
                </div>
            </div>

            <div class="form-grid col-1" style="margin-top:20px;">
                <div class="form-group">
                    <label>Email Address <span class="req">*</span></label>
                    <div class="input-field">
                        <i class="fas fa-envelope icon"></i>
                        <input type="email" name="email" placeholder="you@example.com" required
                               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                    </div>
                </div>
            </div>

            <!-- ── ROLE SELECTION ─────────────────── -->
            <div class="section-header"><i class="fas fa-id-badge"></i> Select Your Role</div>

            <div class="role-grid">
                <label class="role-card" id="customerCard">
                    <input type="radio" name="role" value="customer" id="role-customer"
                           <?= (isset($_POST['role']) && $_POST['role']==='customer') ? 'checked' : '' ?>>
                    <i class="fas fa-user-circle role-icon"></i>
                    <div class="role-title">Customer</div>
                    <div class="role-desc">I need repair &amp; service</div>
                </label>
                <label class="role-card" id="mechanicCard">
                    <input type="radio" name="role" value="mechanic" id="role-mechanic"
                           <?= (isset($_POST['role']) && $_POST['role']==='mechanic') ? 'checked' : '' ?>>
                    <i class="fas fa-tools role-icon"></i>
                    <div class="role-title">Mechanic</div>
                    <div class="role-desc">I offer repair services</div>
                </label>
            </div>

            <!-- ── CUSTOMER FIELDS ────────────────── -->
            <div id="customerFields" class="conditional" style="display:none;">
                <div class="section-header"><i class="fas fa-car"></i> Vehicle Information</div>
                <div class="form-grid col-1">
                    <div class="form-group">
                        <label>Address</label>
                        <div class="input-field">
                            <i class="fas fa-map-marker-alt icon"></i>
                            <input type="text" name="address" placeholder="Your address"
                                   value="<?= htmlspecialchars($_POST['address'] ?? '') ?>">
                        </div>
                    </div>
                </div>
                <div class="form-grid col-2" style="margin-top:20px;">
                    <div class="form-group">
                        <label>Vehicle Type</label>
                        <div class="input-field">
                            <i class="fas fa-car-side icon"></i>
                            <input type="text" name="vehicle_type" placeholder="e.g. Sedan, SUV"
                                   value="<?= htmlspecialchars($_POST['vehicle_type'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Vehicle Model</label>
                        <div class="input-field">
                            <i class="fas fa-car icon"></i>
                            <input type="text" name="vehicle_model" placeholder="e.g. Toyota Vios 2021"
                                   value="<?= htmlspecialchars($_POST['vehicle_model'] ?? '') ?>">
                        </div>
                    </div>
                </div>
            </div>

            <!-- ── MECHANIC FIELDS ────────────────── -->
            <div id="mechanicFields" class="conditional" style="display:none;">
                <div class="section-header"><i class="fas fa-wrench"></i> Professional Information</div>
                <div class="form-grid col-2">
                    <div class="form-group">
                        <label>Workshop Name</label>
                        <div class="input-field">
                            <i class="fas fa-store icon"></i>
                            <input type="text" name="workshop_name" placeholder="Your workshop"
                                   value="<?= htmlspecialchars($_POST['workshop_name'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Years of Experience</label>
                        <div class="input-field">
                            <i class="fas fa-calendar-check icon"></i>
                            <input type="number" name="experience_years" min="0" max="50" placeholder="0"
                                   value="<?= htmlspecialchars($_POST['experience_years'] ?? '') ?>">
                        </div>
                    </div>
                </div>


                <div class="form-group" style="margin-top:20px;">
                    <label>Upload Certifications <span style="color:var(--smoke);font-weight:400;">(optional)</span></label>
                    <div class="file-input-wrap">
                        <input type="file" id="documents" name="documents[]" multiple accept=".pdf,.jpg,.jpeg,.png">
                    </div>
                    <div class="file-hint" id="fileHint"><i class="fas fa-info-circle"></i> PDF, JPG or PNG — licenses &amp; certifications</div>
                </div>
            </div>

            <!-- ── PASSWORD ───────────────────────── -->
            <div class="section-header" style="margin-top:32px;"><i class="fas fa-lock"></i> Create Password</div>

            <div class="form-grid col-2">
                <div class="form-group">
                    <label>Password <span class="req">*</span></label>
                    <div class="input-field">
                        <i class="fas fa-lock icon"></i>
                        <input type="password" id="password" name="password"
                               placeholder="Create a strong password" required>
                        <button type="button" class="eye-btn" id="eyeBtn1"><i class="fas fa-eye" id="eye1"></i></button>
                    </div>
                    <div class="strength-bar"><div class="strength-fill" id="sBar"></div></div>
                    <div class="strength-text" id="sText"></div>
                </div>
                <div class="form-group">
                    <label>Confirm Password <span class="req">*</span></label>
                    <div class="input-field">
                        <i class="fas fa-lock icon"></i>
                        <input type="password" id="confirm_password" name="confirm_password"
                               placeholder="Repeat your password" required>
                        <button type="button" class="eye-btn" id="eyeBtn2"><i class="fas fa-eye" id="eye2"></i></button>
                    </div>
                    <div class="pw-match" id="pwMatch"></div>
                </div>
            </div>

            <button type="submit" class="btn-submit">
                <i class="fas fa-user-plus"></i>
                <span>Create Account</span>
            </button>

        </form>

        <div class="login-link">
            Already have an account? <a href="login.php">Sign in here</a>
        </div>

    </div>
</div>

<script>
    // ── Role selection ──────────────────────────────────
    function selectRole(role) {
        document.getElementById('customerCard').classList.toggle('active', role === 'customer');
        document.getElementById('mechanicCard').classList.toggle('active', role === 'mechanic');
        document.getElementById('role-' + role).checked = true;
        document.getElementById('customerFields').style.display = role === 'customer' ? 'block' : 'none';
        document.getElementById('mechanicFields').style.display = role === 'mechanic' ? 'block' : 'none';
        updateStepDots(role);
    }

    document.getElementById('customerCard').addEventListener('click', e => { e.preventDefault(); selectRole('customer'); });
    document.getElementById('mechanicCard').addEventListener('click', e => { e.preventDefault(); selectRole('mechanic'); });

    document.addEventListener('DOMContentLoaded', () => {
        const checked = document.querySelector('input[name="role"]:checked');
        if (checked) selectRole(checked.value);
    });

    // ── Step dots ───────────────────────────────────────
    function updateStepDots(role) {
        ['step1dot','step2dot','step3dot','step4dot'].forEach((id, i) => {
            const el = document.getElementById(id);
            el.className = 'step-dot ' + (i === 0 ? 'done' : i <= 2 ? (role ? 'active' : 'inactive') : 'inactive');
        });
        document.getElementById('step2dot').className = 'step-dot done';
        document.getElementById('step3dot').className = 'step-dot active';
    }

    // Highlight step 4 on password focus
    document.getElementById('password').addEventListener('focus', () => {
        const d = document.getElementById('step4dot');
        if (d.classList.contains('inactive')) {
            d.className = 'step-dot active';
        }
    });

    // ── Password strength ───────────────────────────────
    const pwInput  = document.getElementById('password');
    const sBar     = document.getElementById('sBar');
    const sText    = document.getElementById('sText');

    pwInput.addEventListener('input', function() {
        const v = this.value;
        let score = 0;
        if (v.length >= 8)           score++;
        if (/[a-z]/.test(v))         score++;
        if (/[A-Z]/.test(v))         score++;
        if (/[0-9]/.test(v))         score++;
        if (/[$@#&!%^*]/.test(v))    score++;

        const map = [
            ['0%',   '#E8D9C4', ''],
            ['30%',  '#e74c3c', 'Weak'],
            ['55%',  '#e74c3c', 'Weak'],
            ['75%',  '#E8843A', 'Medium'],
            ['88%',  '#E8843A', 'Good'],
            ['100%', '#27ae60', 'Strong'],
        ];
        const [w, c, t] = map[score] || map[0];
        sBar.style.width = w; sBar.style.backgroundColor = c;
        sText.textContent = t; sText.style.color = c;
        checkMatch();
    });

    // ── Password match ──────────────────────────────────
    const cpInput  = document.getElementById('confirm_password');
    const pwMatch  = document.getElementById('pwMatch');

    function checkMatch() {
        if (!cpInput.value) { pwMatch.innerHTML = ''; return; }
        if (pwInput.value === cpInput.value) {
            pwMatch.innerHTML = '<i class="fas fa-check-circle" style="color:#27ae60"></i> <span style="color:#27ae60">Passwords match</span>';
        } else {
            pwMatch.innerHTML = '<i class="fas fa-times-circle" style="color:#e74c3c"></i> <span style="color:#e74c3c">Passwords do not match</span>';
        }
    }
    cpInput.addEventListener('input', checkMatch);

    // ── Eye toggles ─────────────────────────────────────
    function makeEye(btnId, iconId, inputId) {
        document.getElementById(btnId).addEventListener('click', () => {
            const inp  = document.getElementById(inputId);
            const show = inp.type === 'password';
            inp.type   = show ? 'text' : 'password';
            document.getElementById(iconId).className = show ? 'fas fa-eye-slash' : 'fas fa-eye';
        });
    }
    makeEye('eyeBtn1', 'eye1', 'password');
    makeEye('eyeBtn2', 'eye2', 'confirm_password');

    // ── File feedback ───────────────────────────────────
    document.getElementById('documents')?.addEventListener('change', function() {
        const hint = document.getElementById('fileHint');
        if (this.files.length > 0) {
            hint.innerHTML = `<i class="fas fa-check-circle" style="color:#27ae60"></i> ${this.files.length} file(s) selected`;
        } else {
            hint.innerHTML = '<i class="fas fa-info-circle"></i> PDF, JPG or PNG — licenses &amp; certifications';
        }
    });

    // ── Submit ──────────────────────────────────────────
    document.getElementById('registerForm').addEventListener('submit', function(e) {
        if (!document.querySelector('input[name="role"]:checked')) {
            e.preventDefault();
            alert('Please select your role (Customer or Mechanic).');
            return;
        }
        document.getElementById('loadingOverlay').classList.add('active');
    });
</script>
</body>
</html>