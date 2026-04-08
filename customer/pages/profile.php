<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') { header("Location: ../../auth/login.php"); exit; }
require_once __DIR__ . '/../../config/db.php';

$user_id = (int)$_SESSION['user_id'];
$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $phone     = trim($_POST['phone'] ?? '');
    $address   = trim($_POST['address'] ?? '');
    $photo_path = null;

    if (!empty($_FILES['profile_photo']['name'])) {
        $dir = '../../uploads/profile_photos/';
        if (!is_dir($dir)) mkdir($dir, 0755, true);
        $fname = time().'_'.basename($_FILES['profile_photo']['name']);
        if (move_uploaded_file($_FILES['profile_photo']['tmp_name'], $dir.$fname)) {
            $photo_path = 'uploads/profile_photos/'.$fname;
        }
    }

    try {
        $conn->prepare("UPDATE users SET email=? WHERE id=?")->execute([$email, $user_id]);
        if ($photo_path) {
            $conn->prepare("UPDATE customers SET full_name=?,phone=?,address=?,profile_photo=? WHERE user_id=?")
                 ->execute([$full_name,$phone,$address,$photo_path,$user_id]);
        } else {
            $conn->prepare("UPDATE customers SET full_name=?,phone=?,address=? WHERE user_id=?")
                 ->execute([$full_name,$phone,$address,$user_id]);
        }
        $success = 'Profile updated successfully!';
    } catch(Exception $e) {
        $error = 'Failed to update profile.';
    }
}

include '../includes/header.php';

// Re-fetch
$stmt = $conn->prepare("SELECT c.*,u.email FROM customers c JOIN users u ON u.id=c.user_id WHERE c.user_id=?");
$stmt->execute([$user_id]);
$customer = $stmt->fetch(PDO::FETCH_ASSOC);
$photo_url = custPhotoUrl($customer['profile_photo']);
$initials  = custInitials($customer['full_name']);
?>
<div class="main">
    <?php if ($success): ?>
    <div style="background:#f0fdf4;border:1px solid #bbf7d0;color:#16a34a;border-radius:var(--radius-sm);
                padding:.75rem 1.25rem;margin-bottom:1.25rem;font-size:.84rem;font-weight:500;">
        ✓ <?= htmlspecialchars($success) ?>
    </div>
    <?php elseif ($error): ?>
    <div style="background:var(--red-pale);border:1px solid #fca5a5;color:var(--red);border-radius:var(--radius-sm);
                padding:.75rem 1.25rem;margin-bottom:1.25rem;font-size:.84rem;font-weight:500;">
        ✗ <?= htmlspecialchars($error) ?>
    </div>
    <?php endif; ?>

    <div class="grid-2">
        <!-- Form -->
        <div class="card fade-up">
            <div class="card-head">
                <div class="card-title"><i class="fas fa-edit"></i> Edit Profile</div>
            </div>
            <div style="padding:1.5rem;">
                <!-- Avatar -->
                <div style="text-align:center;margin-bottom:1.5rem;">
                    <div style="width:80px;height:80px;border-radius:50%;background:var(--teal);
                                display:flex;align-items:center;justify-content:center;
                                font-family:'Fraunces',serif;font-weight:700;font-size:1.5rem;color:white;
                                margin:0 auto .875rem;overflow:hidden;border:3px solid var(--teal-pale);"
                         id="avatarPreview">
                        <?php if ($photo_url): ?>
                            <img src="<?= htmlspecialchars($photo_url) ?>" style="width:100%;height:100%;object-fit:cover;" id="avatarImg">
                        <?php else: ?>
                            <span id="avatarInit"><?= $initials ?></span>
                        <?php endif; ?>
                    </div>
                    <label for="photo_input" style="cursor:pointer;">
                        <span class="btn btn-ghost btn-sm"><i class="fas fa-camera"></i> Change Photo</span>
                    </label>
                </div>

                <form method="POST" enctype="multipart/form-data">
                    <input type="file" name="profile_photo" id="photo_input" accept="image/*" style="display:none;">
                    <div class="form-group">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="full_name" class="form-input" value="<?= htmlspecialchars($customer['full_name']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-input" value="<?= htmlspecialchars($customer['email']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-input" value="<?= htmlspecialchars($customer['phone'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Address</label>
                        <textarea name="address" class="form-textarea"><?= htmlspecialchars($customer['address'] ?? '') ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-teal" style="width:100%;">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </form>
            </div>
        </div>

        <!-- Info summary -->
        <div class="card fade-up d2">
            <div class="card-head">
                <div class="card-title"><i class="fas fa-id-card"></i> Account Summary</div>
            </div>
            <div style="padding:1.5rem;display:grid;gap:1rem;">
                <?php foreach ([
                    ['fas fa-envelope','Email', $customer['email']],
                    ['fas fa-phone',   'Phone', $customer['phone'] ?: 'Not set'],
                    ['fas fa-map-marker-alt','Address', $customer['address'] ?: 'Not set'],
                ] as [$ico,$lbl,$val]): ?>
                <div style="display:flex;gap:.875rem;align-items:flex-start;">
                    <div style="width:36px;height:36px;background:var(--teal-pale);border-radius:8px;
                                display:flex;align-items:center;justify-content:center;color:var(--teal);font-size:.85rem;flex-shrink:0;">
                        <i class="<?= $ico ?>"></i>
                    </div>
                    <div>
                        <div style="font-size:.72rem;color:var(--text4);font-weight:600;text-transform:uppercase;letter-spacing:.4px;"><?= $lbl ?></div>
                        <div style="font-size:.875rem;color:var(--text2);"><?= htmlspecialchars($val) ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('photo_input').addEventListener('change', function() {
    const f = this.files[0];
    if (!f) return;
    const r = new FileReader();
    r.onload = e => {
        const p = document.getElementById('avatarPreview');
        p.innerHTML = `<img src="${e.target.result}" style="width:100%;height:100%;object-fit:cover;">`;
    };
    r.readAsDataURL(f);
});
</script>

<?php include '../includes/footer.php'; ?>
