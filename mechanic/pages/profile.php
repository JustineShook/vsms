<?php
// pages/profile.php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'mechanic') {
    header("Location: ../../auth/login.php");
    exit;
}
require_once __DIR__ . '/../../config/db.php';

$user_id = (int) $_SESSION['user_id'];

// Fetch mechanic_id early (needed before header.php is included)
$_mStmt = $conn->prepare("SELECT id FROM mechanics WHERE user_id = ?");
$_mStmt->execute([$user_id]);
$mechanic_id = (int) $_mStmt->fetchColumn();

// Available services — matches service_types table exactly
$all_services = [
    'Oil Change',
    'Engine Repair',
    'Engine Diagnostics',
    'Tire Service',
    'Brake Repair',
    'Wheel Alignment',
    'Wheel Balancing',
    'Suspension Repair',
    'Clutch Repair',
    'Transmission Repair',
    'Radiator Repair',
    'Coolant Flush',
    'Air Conditioning Repair',
    'Electrical System Repair',
    'Lighting Repair',
    'Air Filter Replacement',
    'Spark Plug Replacement',
    'Fuel System Cleaning',
    'Fuel Pump Replacement',
    'Gear Oil Change',
    'Battery Replacement',
    'Chain Adjustment',
];

// Available vehicle types — matches vehicle_service_types enum exactly
$all_vehicle_types = [
    'Car',
    'Motorcycle',
    'Truck',
    'Van',
    'Bus',
    'SUV',
];

// Handle profile update
$success = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $full_name        = trim($_POST['full_name'] ?? '');
    $phone            = trim($_POST['phone'] ?? '');
    $workshop_name    = trim($_POST['workshop_name'] ?? '');
    $experience_years = (int) ($_POST['experience_years'] ?? 0);

    $photo_path = null;
    if (!empty($_FILES['profile_photo']['name'])) {
        $upload_dir = '../../uploads/profile_photos/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
        $file_name = time() . '_' . basename($_FILES['profile_photo']['name']);
        if (move_uploaded_file($_FILES['profile_photo']['tmp_name'], $upload_dir . $file_name)) {
            $photo_path = 'uploads/profile_photos/' . $file_name;
        }
    }

    try {
        if ($photo_path) {
            $stmt = $conn->prepare("UPDATE mechanics SET full_name=?,phone=?,workshop_name=?,experience_years=?,profile_photo=? WHERE user_id=?");
            $stmt->execute([$full_name, $phone, $workshop_name, $experience_years, $photo_path, $user_id]);
        } else {
            $stmt = $conn->prepare("UPDATE mechanics SET full_name=?,phone=?,workshop_name=?,experience_years=? WHERE user_id=?");
            $stmt->execute([$full_name, $phone, $workshop_name, $experience_years, $user_id]);
        }

        // Update service specialties
        $selected_specialties = $_POST['specialties'] ?? [];
        $conn->prepare("DELETE FROM mechanic_specialties WHERE mechanic_id=?")->execute([$mechanic_id]);
        if (!empty($selected_specialties)) {
            $ins = $conn->prepare("INSERT INTO mechanic_specialties (mechanic_id, specialty_name) VALUES (?, ?)");
            foreach ($selected_specialties as $sp) {
                if (in_array($sp, $all_services)) {
                    $ins->execute([$mechanic_id, $sp]);
                }
            }
        }

        // Update vehicle specialties
        $selected_vehicles = $_POST['vehicle_types'] ?? [];
        $conn->prepare("DELETE FROM mechanic_vehicle_specialties WHERE mechanic_id=?")->execute([$mechanic_id]);
        if (!empty($selected_vehicles)) {
            $vIns = $conn->prepare("INSERT INTO mechanic_vehicle_specialties (mechanic_id, vehicle_type) VALUES (?, ?)");
            foreach ($selected_vehicles as $vt) {
                if (in_array($vt, $all_vehicle_types)) {
                    $vIns->execute([$mechanic_id, $vt]);
                }
            }
        }

        $success = 'Profile updated successfully!';
    } catch (PDOException $e) {
        $error = 'Failed to update profile.';
    }
}

include '../includes/header.php';

// Re-fetch updated mechanic data
$stmt = $conn->prepare("SELECT m.*,u.email FROM mechanics m JOIN users u ON u.id=m.user_id WHERE m.user_id=?");
$stmt->execute([$user_id]);
$mechanic = $stmt->fetch(PDO::FETCH_ASSOC);

$sStmt = $conn->prepare("SELECT specialty_name FROM mechanic_specialties WHERE mechanic_id=?");
$sStmt->execute([$mechanic_id]);
$specialties = $sStmt->fetchAll(PDO::FETCH_COLUMN);

$vStmt = $conn->prepare("SELECT vehicle_type FROM mechanic_vehicle_specialties WHERE mechanic_id=?");
$vStmt->execute([$mechanic_id]);
$vehicle_specialties = $vStmt->fetchAll(PDO::FETCH_COLUMN);

// If POST was successful, go back to view mode; if error keep edit mode open
$start_in_edit = ($error !== '') || ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['edit']));
?>

<div class="page-content">

    <?php if ($success): ?>
    <div style="background:rgba(34,197,94,.1);border:1px solid rgba(34,197,94,.3);color:var(--green);
                border-radius:var(--radius-sm);padding:.875rem 1.25rem;margin-bottom:1.25rem;font-size:.875rem;font-weight:500;">
        ✓ <?= htmlspecialchars($success) ?>
    </div>
    <?php elseif ($error): ?>
    <div style="background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.3);color:var(--red);
                border-radius:var(--radius-sm);padding:.875rem 1.25rem;margin-bottom:1.25rem;font-size:.875rem;font-weight:500;">
        ✗ <?= htmlspecialchars($error) ?>
    </div>
    <?php endif; ?>

    <!-- ══════════════ VIEW MODE ══════════════ -->
    <div id="view-mode" <?= $start_in_edit ? 'style="display:none;"' : '' ?>>
        <div class="section-grid">

            <!-- Profile card -->
            <div class="card fade-in">
                <div class="card-header">
                    <div class="card-title"><i class="fas fa-user-circle"></i> My Profile</div>
                    <button class="btn btn-primary btn-sm" onclick="toggleEdit(true)">
                        <i class="fas fa-edit"></i> Edit Profile
                    </button>
                </div>
                <div class="card-body" style="text-align:center;padding-bottom:1.5rem;">
                    <!-- Avatar -->
                    <div class="profile-avatar" style="width:100px;height:100px;font-size:2rem;margin:0 auto 1rem;">
                        <?php if ($mechanic['profile_photo']): ?>
                            <img src="../../<?= htmlspecialchars($mechanic['profile_photo']) ?>"
                                 alt="avatar" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">
                        <?php else: ?>
                            <?= $initials ?>
                        <?php endif; ?>
                    </div>
                    <div style="font-size:1.2rem;font-weight:700;color:var(--text);">
                        <?= htmlspecialchars($mechanic['full_name']) ?>
                    </div>
                    <div style="font-size:.85rem;color:var(--text3);margin-top:.25rem;">
                        <?= htmlspecialchars($mechanic['workshop_name'] ?: 'Independent Mechanic') ?>
                    </div>
                    <div style="margin-top:.5rem;">
                        <span style="display:inline-block;padding:3px 12px;border-radius:20px;font-size:.75rem;font-weight:600;
                            background:<?= $mechanic['availability'] === 'online' ? 'rgba(34,197,94,.12)' : 'rgba(156,163,175,.12)' ?>;
                            color:<?= $mechanic['availability'] === 'online' ? 'var(--green)' : 'var(--text3)' ?>;">
                            ● <?= ucfirst($mechanic['availability']) ?>
                        </span>
                    </div>
                </div>

                <!-- Info rows -->
                <div style="border-top:1px solid var(--border);padding:1.25rem;">
                    <div style="display:grid;gap:.875rem;">
                        <?php foreach ([
                            ['fas fa-envelope',   'Email',          $mechanic['email']],
                            ['fas fa-phone',      'Phone',          $mechanic['phone'] ?: 'Not set'],
                            ['fas fa-store',      'Workshop',       $mechanic['workshop_name'] ?: 'Not set'],
                            ['fas fa-briefcase',  'Experience',     $mechanic['experience_years'] . ' years'],
                            ['fas fa-check-circle','Verified',      $mechanic['verified'] === 'yes' ? 'Yes ✓' : 'Pending'],
                        ] as [$ico, $label, $val]): ?>
                        <div style="display:flex;gap:.875rem;align-items:center;">
                            <div style="width:34px;height:34px;background:var(--bg3);border:1px solid var(--border);
                                        border-radius:8px;display:flex;align-items:center;justify-content:center;
                                        color:var(--accent);font-size:.85rem;flex-shrink:0;">
                                <i class="<?= $ico ?>"></i>
                            </div>
                            <div>
                                <div style="font-size:.72rem;color:var(--text3);text-transform:uppercase;
                                            letter-spacing:.5px;font-weight:600;"><?= $label ?></div>
                                <div style="font-size:.875rem;color:var(--text);"><?= htmlspecialchars($val) ?></div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Right column -->
            <div>
                <!-- Specialties card -->
                <div class="card fade-in">
                    <div class="card-header">
                        <div class="card-title"><i class="fas fa-tools"></i> Specialties</div>
                    </div>
                    <div style="padding:1.25rem;">
                        <?php if (empty($specialties)): ?>
                            <div style="text-align:center;padding:2rem 0;color:var(--text3);">
                                <i class="fas fa-tools" style="font-size:2rem;opacity:.3;margin-bottom:.75rem;display:block;"></i>
                                <div style="font-size:.875rem;">No specialties listed yet.</div>
                                <button class="btn btn-ghost btn-sm" style="margin-top:.75rem;" onclick="toggleEdit(true)">
                                    <i class="fas fa-plus"></i> Add Specialties
                                </button>
                            </div>
                        <?php else: ?>
                            <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;">
                                <?php foreach ($specialties as $s): ?>
                                <div style="display:flex;align-items:center;gap:8px;padding:10px 12px;
                                            border:2px solid var(--accent);border-radius:8px;
                                            background:rgba(var(--accent-rgb),.06);
                                            font-size:.85rem;font-weight:600;color:var(--accent);">
                                    <span style="font-size:16px;"><?= specialtyIcon($s) ?></span>
                                    <?= htmlspecialchars($s) ?>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Vehicle specialties card -->
                <div class="card fade-in" style="margin-top:1rem;">
                    <div class="card-header">
                        <div class="card-title"><i class="fas fa-car"></i> Vehicle Specialties</div>
                    </div>
                    <div style="padding:1.25rem;">
                        <?php if (empty($vehicle_specialties)): ?>
                            <div style="text-align:center;padding:2rem 0;color:var(--text3);">
                                <i class="fas fa-car" style="font-size:2rem;opacity:.3;margin-bottom:.75rem;display:block;"></i>
                                <div style="font-size:.875rem;">No vehicle types listed yet.</div>
                                <button class="btn btn-ghost btn-sm" style="margin-top:.75rem;" onclick="toggleEdit(true)">
                                    <i class="fas fa-plus"></i> Add Vehicle Types
                                </button>
                            </div>
                        <?php else: ?>
                            <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;">
                                <?php foreach ($vehicle_specialties as $v): ?>
                                <div style="display:flex;align-items:center;gap:8px;padding:10px 12px;
                                            border:2px solid var(--accent);border-radius:8px;
                                            background:rgba(var(--accent-rgb),.06);
                                            font-size:.85rem;font-weight:600;color:var(--accent);">
                                    <span style="font-size:16px;"><?= vehicleIcon($v) ?></span>
                                    <?= htmlspecialchars($v) ?>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- ══════════════ EDIT MODE ══════════════ -->
    <div id="edit-mode" <?= $start_in_edit ? '' : 'style="display:none;"' ?>>
        <div class="section-grid">

            <div class="card fade-in">
                <div class="card-header">
                    <div class="card-title"><i class="fas fa-edit"></i> Edit Profile</div>
                    <button class="btn btn-ghost btn-sm" onclick="toggleEdit(false)">
                        <i class="fas fa-times"></i> Cancel
                    </button>
                </div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">

                        <!-- Avatar preview -->
                        <div style="text-align:center;margin-bottom:1.5rem;">
                            <div class="profile-avatar" id="edit-avatar"
                                 style="width:90px;height:90px;font-size:1.8rem;margin:0 auto 1rem;">
                                <?php if ($mechanic['profile_photo']): ?>
                                    <img src="../../<?= htmlspecialchars($mechanic['profile_photo']) ?>"
                                         alt="avatar" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">
                                <?php else: ?>
                                    <?= $initials ?>
                                <?php endif; ?>
                            </div>
                            <label for="profile_photo" style="cursor:pointer;">
                                <span class="btn btn-ghost btn-sm"><i class="fas fa-camera"></i> Change Photo</span>
                            </label>
                            <input type="file" name="profile_photo" id="profile_photo" accept="image/*" style="display:none;">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="full_name" class="form-input"
                                   value="<?= htmlspecialchars($mechanic['full_name']) ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-input" value="<?= htmlspecialchars($mechanic['email']) ?>"
                                   disabled style="opacity:.5;cursor:not-allowed;">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="phone" class="form-input"
                                   value="<?= htmlspecialchars($mechanic['phone'] ?? '') ?>">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Workshop / Business Name</label>
                            <input type="text" name="workshop_name" class="form-input"
                                   value="<?= htmlspecialchars($mechanic['workshop_name'] ?? '') ?>">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Years of Experience</label>
                            <input type="number" name="experience_years" class="form-input" min="0" max="50"
                                   value="<?= (int)$mechanic['experience_years'] ?>">
                        </div>

                        <!-- Service Specialties -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-tools" style="margin-right:6px;"></i>Specialties
                            </label>
                            <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-top:6px;">
                                <?php foreach ($all_services as $service): ?>
                                <label style="display:flex;align-items:center;gap:8px;padding:10px 12px;
                                              border:2px solid var(--border);border-radius:8px;cursor:pointer;
                                              transition:all .2s;font-size:.85rem;font-weight:500;
                                              <?= in_array($service, $specialties)
                                                    ? 'border-color:var(--accent);background:rgba(var(--accent-rgb),.08);color:var(--accent);'
                                                    : 'color:var(--text2);' ?>"
                                      class="specialty-checkbox-label"
                                      onclick="toggleSpecialtyLabel(this)">
                                    <input type="checkbox" name="specialties[]"
                                           value="<?= htmlspecialchars($service) ?>"
                                           <?= in_array($service, $specialties) ? 'checked' : '' ?>
                                           style="display:none;">
                                    <span style="font-size:16px;"><?= specialtyIcon($service) ?></span>
                                    <?= htmlspecialchars($service) ?>
                                </label>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Vehicle Specialties -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-car" style="margin-right:6px;"></i>Vehicle Specialties
                            </label>
                            <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-top:6px;">
                                <?php foreach ($all_vehicle_types as $vtype): ?>
                                <label style="display:flex;align-items:center;gap:8px;padding:10px 12px;
                                              border:2px solid var(--border);border-radius:8px;cursor:pointer;
                                              transition:all .2s;font-size:.85rem;font-weight:500;
                                              <?= in_array($vtype, $vehicle_specialties)
                                                    ? 'border-color:var(--accent);background:rgba(var(--accent-rgb),.08);color:var(--accent);'
                                                    : 'color:var(--text2);' ?>"
                                      class="specialty-checkbox-label"
                                      onclick="toggleSpecialtyLabel(this)">
                                    <input type="checkbox" name="vehicle_types[]"
                                           value="<?= htmlspecialchars($vtype) ?>"
                                           <?= in_array($vtype, $vehicle_specialties) ? 'checked' : '' ?>
                                           style="display:none;">
                                    <span style="font-size:16px;"><?= vehicleIcon($vtype) ?></span>
                                    <?= htmlspecialchars($vtype) ?>
                                </label>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div style="display:flex;gap:10px;margin-top:.5rem;">
                            <button type="button" class="btn btn-ghost" style="flex:1;" onclick="toggleEdit(false)">
                                <i class="fas fa-times"></i> Cancel
                            </button>
                            <button type="submit" name="update_profile" class="btn btn-primary" style="flex:2;">
                                <i class="fas fa-save"></i> Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Right: account info (read-only, visible in edit mode too) -->
            <div>
                <div class="card fade-in">
                    <div class="card-header">
                        <div class="card-title"><i class="fas fa-id-badge"></i> Account Info</div>
                    </div>
                    <div class="card-body">
                        <div style="display:grid;gap:1rem;">
                            <?php foreach ([
                                ['fas fa-envelope',   'Email',      $mechanic['email']],
                                ['fas fa-check-circle','Verified',  $mechanic['verified'] === 'yes' ? 'Yes ✓' : 'Pending'],
                                ['fas fa-circle',     'Status',     ucfirst($mechanic['availability'])],
                            ] as [$ico, $label, $val]): ?>
                            <div style="display:flex;gap:.875rem;align-items:center;">
                                <div style="width:34px;height:34px;background:var(--bg3);border:1px solid var(--border);
                                            border-radius:8px;display:flex;align-items:center;justify-content:center;
                                            color:var(--accent);font-size:.85rem;flex-shrink:0;">
                                    <i class="<?= $ico ?>"></i>
                                </div>
                                <div>
                                    <div style="font-size:.72rem;color:var(--text3);text-transform:uppercase;
                                                letter-spacing:.5px;font-weight:600;"><?= $label ?></div>
                                    <div style="font-size:.875rem;color:var(--text);"><?= htmlspecialchars($val) ?></div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>

<script>
document.getElementById("page-title").textContent = "My Profile";
document.getElementById("page-sub").textContent = "Manage your mechanic account";

function toggleEdit(show) {
    document.getElementById('view-mode').style.display = show ? 'none'  : '';
    document.getElementById('edit-mode').style.display = show ? ''      : 'none';
}

// Preview photo before upload
document.getElementById('profile_photo').addEventListener('change', function() {
    const file = this.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
        const avatar = document.getElementById('edit-avatar');
        avatar.innerHTML = `<img src="${e.target.result}" alt="preview"
                                 style="width:100%;height:100%;object-fit:cover;border-radius:50%;">`;
    };
    reader.readAsDataURL(file);
});

// Toggle specialty checkbox style
function toggleSpecialtyLabel(label) {
    const checkbox = label.querySelector('input[type=checkbox]');
    checkbox.checked = !checkbox.checked;
    if (checkbox.checked) {
        label.style.borderColor = 'var(--accent)';
        label.style.background  = 'rgba(var(--accent-rgb), .08)';
        label.style.color       = 'var(--accent)';
    } else {
        label.style.borderColor = 'var(--border)';
        label.style.background  = '';
        label.style.color       = 'var(--text2)';
    }
}
</script>

<?php include '../includes/footer.php'; ?>

<?php
function specialtyIcon($service) {
    $icons = [
        'Oil Change'               => '🛢️',
        'Engine Repair'            => '🔧',
        'Engine Diagnostics'       => '🔍',
        'Tire Service'             => '🔄',
        'Brake Repair'             => '🛑',
        'Wheel Alignment'          => '↔️',
        'Wheel Balancing'          => '⚖️',
        'Suspension Repair'        => '🔩',
        'Clutch Repair'            => '🔗',
        'Transmission Repair'      => '⚙️',
        'Radiator Repair'          => '🌡️',
        'Coolant Flush'            => '💧',
        'Air Conditioning Repair'  => '❄️',
        'Electrical System Repair' => '⚡',
        'Lighting Repair'          => '💡',
        'Air Filter Replacement'   => '🌬️',
        'Spark Plug Replacement'   => '✨',
        'Fuel System Cleaning'     => '⛽',
        'Fuel Pump Replacement'    => '⛽',
        'Gear Oil Change'          => '🛢️',
        'Battery Replacement'      => '🔋',
        'Chain Adjustment'         => '🔗',
    ];
    return $icons[$service] ?? '⚙️';
}

function vehicleIcon($type) {
    $icons = [
        'Car'        => '🚗',
        'Motorcycle' => '🏍️',
        'Truck'      => '🚛',
        'Van'        => '🚐',
        'Bus'        => '🚌',
        'SUV'        => '🚙',
    ];
    return $icons[$type] ?? '🚘';
}
?>