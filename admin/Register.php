<?php
session_start();
require_once '../config/db.php';

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']            ?? '');
    $password = trim($_POST['password']         ?? '');
    $confirm  = trim($_POST['confirm_password'] ?? '');
    $secret   = trim($_POST['admin_secret']     ?? '');

    // ── Simple secret key to prevent public registration ──
    // Change this to a strong passphrase and keep it private
    $ADMIN_SECRET = 'mss-admin-2026';

    if (!$email || !$password || !$confirm || !$secret) {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } elseif ($secret !== $ADMIN_SECRET) {
        $error = 'Invalid admin secret key.';
    } else {
        // Check if email already exists
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);

        if ($check->fetch()) {
            $error = 'An account with that email already exists.';
        } else {
            $hashed = password_hash($password, PASSWORD_BCRYPT);
            $stmt   = $conn->prepare(
                "INSERT INTO users (email, password, role, status) VALUES (?, ?, 'admin', 'active')"
            );
            $stmt->execute([$email, $hashed]);
            $success = 'Admin account created! You can now <a href="login.php">sign in</a>.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MSS Admin — Register</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/admin.css">
    <style>
        .strength-bar {
            height: 4px;
            border-radius: 2px;
            background: var(--border);
            margin-top: 8px;
            overflow: hidden;
        }
        .strength-fill {
            height: 100%;
            width: 0;
            border-radius: 2px;
            transition: width 0.3s, background 0.3s;
        }
        .strength-label {
            font-size: 11px;
            margin-top: 4px;
            color: var(--text-muted);
        }
        .divider {
            border: none;
            border-top: 1px solid var(--border);
            margin: 20px 0;
        }
        .login-card { max-width: 420px; }
        .input-wrap { position: relative; }
        .input-wrap .form-control { padding-right: 40px; }
        .toggle-pw {
            position: absolute;
            right: 12px; top: 50%;
            transform: translateY(-50%);
            background: none; border: none;
            color: var(--text-muted);
            cursor: pointer;
            font-size: 14px;
            padding: 0;
            transition: color 0.2s;
        }
        .toggle-pw:hover { color: var(--accent); }
        .secret-hint {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            background: rgba(245,166,35,0.07);
            border: 1px solid rgba(245,166,35,0.2);
            border-radius: 6px;
            padding: 10px 12px;
            font-size: 12px;
            color: var(--warning);
            margin-bottom: 16px;
            line-height: 1.5;
        }
        .secret-hint i { margin-top: 1px; flex-shrink: 0; }
    </style>
</head>
<body>
<div class="login-page">
    <div class="login-card">

        <!-- Brand -->
        <div class="login-logo">
            <div class="brand-icon"><i class="fa-solid fa-wrench"></i></div>
            <div>
                <div class="login-title">Create Admin</div>
                <div class="login-sub">Mechanic Service System</div>
            </div>
        </div>

        <!-- Alerts -->
        <?php if ($error): ?>
            <div class="alert alert-danger"><i class="fa-solid fa-circle-xmark"></i> <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?= $success ?></div>
        <?php endif; ?>

        <?php if (!$success): ?>

        <div class="secret-hint">
            <i class="fa-solid fa-shield-halved"></i>
            <span>Admin registration requires a secret key. Contact your system administrator if you don't have one.</span>
        </div>

        <form method="POST" id="registerForm" novalidate>

            <!-- Email -->
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control"
                       placeholder="admin@example.com"
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
            </div>

            <hr class="divider">

            <!-- Password -->
            <div class="form-group">
                <label class="form-label">Password</label>
                <div class="input-wrap">
                    <input type="password" name="password" id="password" class="form-control"
                           placeholder="Min. 8 characters" required
                           oninput="checkStrength(this.value)">
                    <button type="button" class="toggle-pw" onclick="togglePw('password', this)">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                </div>
                <div class="strength-bar"><div class="strength-fill" id="strengthFill"></div></div>
                <div class="strength-label" id="strengthLabel">Enter a password</div>
            </div>

            <!-- Confirm Password -->
            <div class="form-group">
                <label class="form-label">Confirm Password</label>
                <div class="input-wrap">
                    <input type="password" name="confirm_password" id="confirm_password"
                           class="form-control" placeholder="Re-enter password" required>
                    <button type="button" class="toggle-pw" onclick="togglePw('confirm_password', this)">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                </div>
                <div class="strength-label" id="matchLabel"></div>
            </div>

            <hr class="divider">

            <!-- Secret Key -->
            <div class="form-group">
                <label class="form-label">Admin Secret Key</label>
                <div class="input-wrap">
                    <input type="password" name="admin_secret" id="admin_secret"
                           class="form-control" placeholder="Enter secret key" required>
                    <button type="button" class="toggle-pw" onclick="togglePw('admin_secret', this)">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-login" style="margin-top:4px">
                Create Account <i class="fa-solid fa-user-shield"></i>
            </button>

        </form>

        <?php endif; ?>

        <p style="text-align:center;margin-top:18px;font-size:13px;color:var(--text-muted)">
            Already have an account?
            <a href="login.php" style="color:var(--accent);font-weight:600">Sign in</a>
        </p>

    </div>
</div>

<script>
// ── Password strength ──
function checkStrength(val) {
    const fill  = document.getElementById('strengthFill');
    const label = document.getElementById('strengthLabel');
    let score = 0;
    if (val.length >= 8)            score++;
    if (/[A-Z]/.test(val))          score++;
    if (/[0-9]/.test(val))          score++;
    if (/[^A-Za-z0-9]/.test(val))   score++;

    const levels = [
        { w: '0%',   bg: 'transparent', text: 'Enter a password' },
        { w: '25%',  bg: '#f56565',     text: 'Weak' },
        { w: '50%',  bg: '#f5a623',     text: 'Fair' },
        { w: '75%',  bg: '#63b3ed',     text: 'Good' },
        { w: '100%', bg: '#3ecf8e',     text: 'Strong' },
    ];

    const lvl = val.length === 0 ? levels[0] : levels[score] || levels[1];
    fill.style.width      = lvl.w;
    fill.style.background = lvl.bg;
    label.textContent     = val.length ? lvl.text : 'Enter a password';
    label.style.color     = lvl.bg || 'var(--text-muted)';

    checkMatch();
}

// ── Password match ──
function checkMatch() {
    const pw  = document.getElementById('password').value;
    const cpw = document.getElementById('confirm_password').value;
    const lbl = document.getElementById('matchLabel');
    if (!cpw) { lbl.textContent = ''; return; }
    if (pw === cpw) {
        lbl.textContent = '✓ Passwords match';
        lbl.style.color = '#3ecf8e';
    } else {
        lbl.textContent = '✗ Passwords do not match';
        lbl.style.color = '#f56565';
    }
}
document.getElementById('confirm_password')?.addEventListener('input', checkMatch);

// ── Toggle password visibility ──
function togglePw(id, btn) {
    const input = document.getElementById(id);
    const icon  = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}

// ── Auto-dismiss alerts ──
document.querySelectorAll('.alert').forEach(el => {
    setTimeout(() => {
        el.style.transition = 'opacity 0.5s';
        el.style.opacity    = '0';
        setTimeout(() => el.remove(), 500);
    }, 5000);
});
</script>

</body>
</html>