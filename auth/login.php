<?php
session_start();
require_once "../config/db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare(
        "SELECT * FROM users 
         WHERE email = ? 
         AND status = 'active' 
         AND role IN ('customer','mechanic')"
    );
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role']    = $user['role'];

        if ($user['role'] === 'customer') {
            $custStmt = $conn->prepare("SELECT id FROM customers WHERE user_id = ?");
            $custStmt->execute([$user['id']]);
            $custRow = $custStmt->fetch(PDO::FETCH_ASSOC);
            $_SESSION['customer_id'] = $custRow['id'] ?? null;
            header("Location: ../customer/index.php");

        } elseif ($user['role'] === 'mechanic') {
            $mechStmt = $conn->prepare("SELECT id FROM mechanics WHERE user_id = ?");
            $mechStmt->execute([$user['id']]);
            $mechRow = $mechStmt->fetch(PDO::FETCH_ASSOC);
            $_SESSION['mechanic_id'] = $mechRow['id'] ?? null;
            header("Location: ../mechanic/index.php");
        }
        exit;

    } else {
        $error = "Invalid email or password.";
    }
}

$success = $_SESSION['success'] ?? '';
unset($_SESSION['success']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login – VSMS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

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
            background: var(--cream);
            min-height: 100vh;
            display: flex;
            align-items: stretch;
            overflow: hidden;
        }

        /* ── LEFT PANEL ─────────────────────────────── */
        .left-panel {
            width: 52%;
            background: var(--charcoal);
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            overflow: hidden;
            padding: 48px 52px;
        }

        /* background texture rings */
        .left-panel::before {
            content: '';
            position: absolute;
            top: -120px; left: -120px;
            width: 520px; height: 520px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(192,68,31,0.18) 0%, transparent 70%);
        }
        .left-panel::after {
            content: '';
            position: absolute;
            bottom: -80px; right: -100px;
            width: 420px; height: 420px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(232,132,58,0.12) 0%, transparent 70%);
        }

        /* decorative floating circles */
        .deco-circle {
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
        }
        .deco-circle.c1 { width: 90px; height: 90px; top: 40px; right: 80px; background: var(--rust); opacity: .7; }
        .deco-circle.c2 { width: 18px; height: 18px; top: 170px; right: 200px; background: var(--amber); opacity: .9; }
        .deco-circle.c3 { width: 30px; height: 30px; top: 260px; left: 280px; background: rgba(232,132,58,.4); }
        .deco-circle.c4 { width: 12px; height: 12px; bottom: 220px; right: 140px; background: var(--rust); opacity:.6; }

        /* gear decoration */
        .gear-deco {
            position: absolute;
            top: 30px; left: 48px;
            font-size: 28px;
            color: var(--rust);
            opacity: .85;
            animation: spin-slow 12s linear infinite;
        }
        .gear-deco2 {
            position: absolute;
            top: 52px; left: 84px;
            font-size: 16px;
            color: var(--amber);
            opacity: .6;
            animation: spin-slow 8s linear infinite reverse;
        }
        @keyframes spin-slow { to { transform: rotate(360deg); } }

        /* scratch lines */
        .scratch {
            position: absolute;
            background: rgba(255,255,255,.04);
            transform-origin: center;
        }
        .scratch.s1 { width: 2px; height: 200px; top: 100px; right: 30%; transform: rotate(25deg); }
        .scratch.s2 { width: 2px; height: 130px; top: 200px; right: 18%; transform: rotate(-15deg); }
        .scratch.s3 { width: 180px; height: 2px; top: 55%; left: 10%; transform: rotate(8deg); }

        /* illustration */
        .illustration {
            position: relative;
            z-index: 2;
            margin-bottom: 20px;
        }

        .car-svg-wrap {
            display: flex;
            align-items: flex-end;
            justify-content: center;
            height: 240px;
        }

        /* chat bubbles */
        .bubble {
            position: absolute;
            background: var(--rust);
            border-radius: 12px;
            padding: 10px 18px;
            display: flex;
            gap: 5px;
            align-items: center;
            z-index: 3;
            box-shadow: 0 8px 24px rgba(0,0,0,.3);
        }
        .bubble::after {
            content: '';
            position: absolute;
            bottom: -10px;
            width: 0; height: 0;
            border-left: 10px solid transparent;
            border-right: 10px solid transparent;
            border-top: 10px solid var(--rust);
        }
        .bubble.b1 { top: 60px; left: 50px; }
        .bubble.b1::after { left: 20px; }
        .bubble.b2 { top: 40px; right: 60px; background: var(--amber); }
        .bubble.b2::after { border-top-color: var(--amber); right: 20px; }
        .bubble .dot {
            width: 8px; height: 8px;
            background: rgba(255,255,255,.7);
            border-radius: 50%;
            animation: pulse-dot 1.2s ease-in-out infinite;
        }
        .bubble .dot:nth-child(2) { animation-delay: .2s; }
        .bubble .dot:nth-child(3) { animation-delay: .4s; }
        @keyframes pulse-dot {
            0%,100% { opacity: .4; transform: scale(.8); }
            50%      { opacity: 1;  transform: scale(1.1); }
        }

        /* tagline */
        .tagline {
            position: relative;
            z-index: 2;
        }
        .tagline h1 {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 32px;
            color: var(--white);
            line-height: 1.15;
            margin-bottom: 12px;
        }
        .tagline h1 span { color: var(--amber); }
        .tagline p {
            font-size: 14px;
            color: rgba(255,255,255,.55);
            max-width: 360px;
            line-height: 1.65;
        }

        /* trust badges */
        .badges {
            display: flex;
            gap: 20px;
            margin-top: 32px;
            position: relative;
            z-index: 2;
        }
        .badge {
            display: flex;
            align-items: center;
            gap: 8px;
            background: rgba(255,255,255,.06);
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 30px;
            padding: 8px 16px;
            font-size: 12px;
            color: rgba(255,255,255,.7);
        }
        .badge i { color: var(--amber); font-size: 13px; }

        /* ── RIGHT PANEL ────────────────────────────── */
        .right-panel {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px 56px;
            background: var(--white);
        }

        .form-box {
            width: 100%;
            max-width: 380px;
            animation: fadeUp .7s ease-out both;
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* logo mark */
        .logo-mark {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 36px;
        }
        .logo-icon {
            width: 42px; height: 42px;
            background: var(--charcoal);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
        }
        .logo-icon i { color: var(--amber); font-size: 18px; }
        .logo-name {
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            font-size: 18px;
            color: var(--charcoal);
            letter-spacing: .5px;
        }
        .logo-name span { color: var(--rust); }

        .form-box h2 {
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            font-size: 26px;
            color: var(--charcoal);
            margin-bottom: 6px;
        }
        .form-box .subtitle {
            font-size: 14px;
            color: var(--smoke);
            margin-bottom: 32px;
        }

        /* alerts */
        .alert {
            padding: 13px 16px;
            border-radius: 10px;
            font-size: 13.5px;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 22px;
            font-weight: 500;
            animation: fadeUp .4s ease both;
        }
        .alert-error   { background: #fdf0ee; color: #b83c1f; border: 1px solid #f0c4ba; }
        .alert-success { background: #eef7f0; color: #246b38; border: 1px solid #b8dfc2; }
        .alert i { flex-shrink: 0; }

        /* form groups */
        .form-group { margin-bottom: 20px; }
        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: var(--iron);
            margin-bottom: 8px;
            letter-spacing: .2px;
        }

        .input-field {
            position: relative;
        }
        .input-field i.icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--smoke);
            font-size: 15px;
            pointer-events: none;
            transition: color .2s;
        }
        .input-field input {
            width: 100%;
            padding: 13px 14px 13px 42px;
            border: 1.5px solid var(--sand);
            border-radius: 10px;
            font-size: 14.5px;
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--charcoal);
            transition: all .25s;
        }
        .input-field input::placeholder { color: #b0a898; }
        .input-field input:focus {
            outline: none;
            border-color: var(--rust);
            background: #fff;
            box-shadow: 0 0 0 3px rgba(192,68,31,.1);
        }
        .input-field input:focus ~ i.icon { color: var(--rust); }
        .input-field input:focus + .icon { color: var(--rust); }

        /* password toggle */
        .eye-btn {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: var(--smoke);
            font-size: 15px;
            padding: 4px;
            transition: color .2s;
        }
        .eye-btn:hover { color: var(--rust); }

        /* remember / forgot row */
        .form-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 28px;
            font-size: 13px;
        }
        .remember {
            display: flex;
            align-items: center;
            gap: 7px;
            color: var(--smoke);
            cursor: pointer;
            user-select: none;
        }
        .remember input[type="checkbox"] {
            accent-color: var(--rust);
            width: 14px; height: 14px;
            cursor: pointer;
        }
        .forgot {
            color: var(--rust);
            font-weight: 500;
            text-decoration: none;
            font-size: 13px;
            transition: opacity .2s;
        }
        .forgot:hover { opacity: .7; }

        /* submit button */
        .btn-login {
            width: 100%;
            padding: 14px;
            background: var(--charcoal);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            font-size: 15px;
            letter-spacing: .5px;
            cursor: pointer;
            transition: all .25s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            position: relative;
            overflow: hidden;
        }
        .btn-login::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, var(--rust), var(--amber));
            opacity: 0;
            transition: opacity .3s;
        }
        .btn-login:hover::before { opacity: 1; }
        .btn-login span, .btn-login i { position: relative; z-index: 1; }
        .btn-login:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(192,68,31,.35); }
        .btn-login:active { transform: translateY(0); }

        /* register link */
        .register-link {
            text-align: center;
            margin-top: 28px;
            font-size: 13.5px;
            color: var(--smoke);
        }
        .register-link a {
            color: var(--rust);
            font-weight: 600;
            text-decoration: none;
            transition: opacity .2s;
        }
        .register-link a:hover { opacity: .7; }

        /* ── CAR SVG ────────────────────────────────── */
        .car-group { animation: float-car 3.5s ease-in-out infinite; }
        @keyframes float-car {
            0%,100% { transform: translateY(0); }
            50%      { transform: translateY(-12px); }
        }
        .wrench-spin { animation: wrench-bounce 2s ease-in-out infinite; transform-origin: 50% 80%; }
        @keyframes wrench-bounce {
            0%,100% { transform: rotate(-10deg); }
            50%      { transform: rotate(10deg); }
        }
        .wheel { animation: spin-slow 3s linear infinite; transform-box: fill-box; transform-origin: center; }

        /* responsive */
        @media (max-width: 768px) {
            .left-panel { display: none; }
            .right-panel { padding: 40px 28px; }
        }
    </style>
</head>
<body>

<!-- ══ LEFT PANEL ══════════════════════════════════════════ -->
<div class="left-panel">
    <!-- decorations -->
    <div class="deco-circle c1"></div>
    <div class="deco-circle c2"></div>
    <div class="deco-circle c3"></div>
    <div class="deco-circle c4"></div>
    <i class="fas fa-cog gear-deco"></i>
    <i class="fas fa-cog gear-deco2"></i>
    <div class="scratch s1"></div>
    <div class="scratch s2"></div>
    <div class="scratch s3"></div>

    <!-- illustration -->
    <div class="illustration">
        <div class="car-svg-wrap" style="position:relative;">
            <!-- chat bubbles -->
            <div class="bubble b1"><div class="dot"></div><div class="dot"></div><div class="dot"></div></div>
            <div class="bubble b2"><div class="dot"></div><div class="dot"></div><div class="dot"></div></div>

            <!-- inline SVG car + mechanic -->
            <svg width="420" height="220" viewBox="0 0 420 220" fill="none" xmlns="http://www.w3.org/2000/svg" style="position:relative;z-index:2;">
                <!-- ground shadow -->
                <ellipse cx="195" cy="208" rx="160" ry="10" fill="rgba(0,0,0,.25)"/>

                <!-- car body group -->
                <g class="car-group">
                    <!-- body -->
                    <rect x="40" y="120" width="290" height="72" rx="14" fill="#2A2A2C"/>
                    <!-- cabin -->
                    <path d="M90 120 C100 80 160 62 220 62 C265 62 295 80 310 120Z" fill="#3A3A3C"/>
                    <!-- window left -->
                    <path d="M110 118 C118 92 148 76 180 74 L180 118Z" fill="#4a90d9" opacity=".7"/>
                    <!-- window right -->
                    <path d="M186 118 L186 72 C210 72 248 84 270 118Z" fill="#4a90d9" opacity=".7"/>
                    <!-- window divider -->
                    <rect x="182" y="72" width="4" height="48" rx="2" fill="#1C1C1E"/>
                    <!-- hood accent -->
                    <rect x="290" y="118" width="38" height="6" rx="3" fill="#C0441F"/>
                    <!-- stripe -->
                    <rect x="40" y="148" width="290" height="5" rx="2.5" fill="#C0441F" opacity=".6"/>
                    <!-- headlight -->
                    <ellipse cx="322" cy="152" rx="12" ry="7" fill="#E8D9C4" opacity=".9"/>
                    <ellipse cx="322" cy="152" rx="7" ry="4" fill="#fff" opacity=".8"/>
                    <!-- tail light -->
                    <ellipse cx="58" cy="152" rx="10" ry="7" fill="#C0441F" opacity=".9"/>
                    <!-- bumper front -->
                    <rect x="314" y="170" width="20" height="10" rx="4" fill="#555"/>
                    <!-- bumper rear -->
                    <rect x="36" y="170" width="18" height="10" rx="4" fill="#555"/>
                    <!-- wheels -->
                    <g class="wheel">
                        <circle cx="110" cy="196" r="28" fill="#1C1C1E"/>
                        <circle cx="110" cy="196" r="19" fill="#3A3A3C"/>
                        <circle cx="110" cy="196" r="9" fill="#E8D9C4"/>
                        <line x1="110" y1="177" x2="110" y2="215" stroke="#1C1C1E" stroke-width="3"/>
                        <line x1="91" y1="196" x2="129" y2="196" stroke="#1C1C1E" stroke-width="3"/>
                    </g>
                    <g class="wheel">
                        <circle cx="280" cy="196" r="28" fill="#1C1C1E"/>
                        <circle cx="280" cy="196" r="19" fill="#3A3A3C"/>
                        <circle cx="280" cy="196" r="9" fill="#E8D9C4"/>
                        <line x1="280" y1="177" x2="280" y2="215" stroke="#1C1C1E" stroke-width="3"/>
                        <line x1="261" y1="196" x2="299" y2="196" stroke="#1C1C1E" stroke-width="3"/>
                    </g>
                    <!-- door handle -->
                    <rect x="175" y="150" width="22" height="5" rx="2.5" fill="#555"/>
                </g>

                <!-- mechanic figure -->
                <g transform="translate(340, 78)">
                    <!-- body / overalls -->
                    <rect x="12" y="44" width="36" height="52" rx="8" fill="#C0441F"/>
                    <!-- pocket -->
                    <rect x="16" y="56" width="12" height="10" rx="3" fill="#a03818"/>
                    <!-- head -->
                    <circle cx="30" cy="32" r="20" fill="#E8C9A0"/>
                    <!-- hair -->
                    <path d="M10 28 Q12 10 30 10 Q48 10 50 28 Q46 14 30 14 Q14 14 10 28Z" fill="#3A2010"/>
                    <!-- face - eyes -->
                    <circle cx="23" cy="30" r="3" fill="#3A2010"/>
                    <circle cx="37" cy="30" r="3" fill="#3A2010"/>
                    <!-- smile -->
                    <path d="M22 38 Q30 44 38 38" stroke="#3A2010" stroke-width="2" fill="none" stroke-linecap="round"/>
                    <!-- arms -->
                    <rect x="-2" y="48" width="14" height="8" rx="4" fill="#C0441F"/>
                    <rect x="48" y="48" width="14" height="8" rx="4" fill="#C0441F"/>
                    <!-- hands -->
                    <circle cx="-2" cy="52" r="6" fill="#E8C9A0"/>
                    <circle cx="62" cy="52" r="6" fill="#E8C9A0"/>
                    <!-- wrench in hand -->
                    <g class="wrench-spin" transform="translate(-14, 40)">
                        <rect x="0" y="0" width="6" height="28" rx="3" fill="#E8843A"/>
                        <rect x="-5" y="0" width="16" height="7" rx="3" fill="#E8843A"/>
                        <rect x="-5" y="21" width="16" height="7" rx="3" fill="#E8843A"/>
                    </g>
                    <!-- legs -->
                    <rect x="14" y="92" width="14" height="28" rx="5" fill="#2A4080"/>
                    <rect x="32" y="92" width="14" height="28" rx="5" fill="#2A4080"/>
                    <!-- boots -->
                    <rect x="10" y="116" width="18" height="10" rx="4" fill="#1C1C1E"/>
                    <rect x="30" y="116" width="18" height="10" rx="4" fill="#1C1C1E"/>
                </g>
            </svg>
        </div>
    </div>

    <!-- tagline -->
    <div class="tagline">
        <h1>Keep your ride<br><span>running strong.</span></h1>
        <p>Connect with certified mechanics, book services, and track your vehicle's health — all in one platform.</p>
    </div>

    <!-- trust badges -->
    <div class="badges">
        <div class="badge"><i class="fas fa-shield-check"></i> Verified Mechanics</div>
        <div class="badge"><i class="fas fa-bolt"></i> Fast Booking</div>
        <div class="badge"><i class="fas fa-star"></i> Rated 4.9</div>
    </div>
</div>

<!-- ══ RIGHT PANEL ═════════════════════════════════════════ -->
<div class="right-panel">
    <div class="form-box">

        <!-- logo -->
        <div class="logo-mark">
            <div class="logo-icon"><i class="fas fa-wrench"></i></div>
            <div class="logo-name">VS<span>MS</span></div>
        </div>

        <h2>Login to your Account</h2>
        <p class="subtitle">See what's going on with your vehicle service</p>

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

        <form method="POST" autocomplete="on">

            <div class="form-group">
                <label for="email">Email</label>
                <div class="input-field">
                    <i class="fas fa-envelope icon"></i>
                    <input type="email" id="email" name="email"
                           placeholder="you@example.com" required
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                </div>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-field">
                    <i class="fas fa-lock icon"></i>
                    <input type="password" id="password" name="password"
                           placeholder="Enter your password" required>
                    <button type="button" class="eye-btn" id="eyeBtn" aria-label="Toggle password visibility">
                        <i class="fas fa-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>

            <div class="form-meta">
                <label class="remember">
                    <input type="checkbox" name="remember"> Remember me
                </label>
                <a href="forgot_password.php" class="forgot">Forgot Password?</a>
            </div>

            <button type="submit" class="btn-login">
                <i class="fas fa-arrow-right-to-bracket"></i>
                <span>Sign In</span>
            </button>
        </form>

        <p class="register-link">
            Not registered yet? <a href="register.php">Create an account</a>
        </p>

    </div>
</div>

<script>
    const eyeBtn  = document.getElementById('eyeBtn');
    const eyeIcon = document.getElementById('eyeIcon');
    const pwdInput = document.getElementById('password');

    eyeBtn.addEventListener('click', () => {
        const show = pwdInput.type === 'password';
        pwdInput.type = show ? 'text' : 'password';
        eyeIcon.className = show ? 'fas fa-eye-slash' : 'fas fa-eye';
    });
</script>
</body>
</html>