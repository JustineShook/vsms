<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') { header("Location: ../../auth/login.php"); exit; }
require_once __DIR__ . '/../../config/db.php';
include '../includes/header.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type  = $_POST['vehicle_type'] ?? 'CAR';
    $brand = trim($_POST['brand'] ?? '');
    $model = trim($_POST['model'] ?? '');
    $year  = $_POST['year'] ?: null;
    $plate = trim($_POST['plate_number'] ?? '');

    if (!$brand || !$model) {
        $error = 'Brand and model are required.';
    } else {
        try {
            $conn->beginTransaction();
            $conn->prepare("INSERT INTO customer_vehicles (customer_id,vehicle_type,brand,model,year,plate_number) VALUES (?,?,?,?,?,?)")
                 ->execute([$customer_id,$type,$brand,$model,$year,$plate]);
            $conn->prepare("INSERT INTO notifications (user_id,message,is_read) VALUES (?,?,0)")
                 ->execute([$_SESSION['user_id'], "You added a new vehicle: $brand $model ($plate)."]);
            $conn->commit();
            header("Location: vehicles.php?added=1"); exit;
        } catch(Exception $e) {
            $conn->rollBack();
            $error = 'Something went wrong, please try again.';
        }
    }
}
?>
<div class="main">
    <div class="card fade-up" style="max-width:520px;margin:0 auto;">
        <div class="card-head">
            <div class="card-title"><i class="fas fa-plus-circle"></i> Add New Vehicle</div>
            <a href="vehicles.php" class="btn btn-ghost btn-sm"><i class="fas fa-arrow-left"></i> Back</a>
        </div>
        <div style="padding:1.5rem;">
            <?php if ($error): ?>
            <div style="background:var(--red-pale);border:1px solid #fca5a5;color:var(--red);
                        border-radius:var(--radius-sm);padding:.75rem 1rem;margin-bottom:1.25rem;font-size:.84rem;">
                <?= htmlspecialchars($error) ?>
            </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label class="form-label">Vehicle Type</label>
                    <select name="vehicle_type" class="form-select" required>
                        <?php foreach (['CAR','SUV','TRUCK','MOTORCYCLE'] as $t): ?>
                        <option value="<?= $t ?>"><?= $t ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Brand *</label>
                    <input type="text" name="brand" class="form-input" placeholder="e.g. Toyota" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Model *</label>
                    <input type="text" name="model" class="form-input" placeholder="e.g. Vios" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Year</label>
                    <input type="number" name="year" class="form-input" min="1980" max="<?= date('Y') ?>" placeholder="<?= date('Y') ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Plate Number</label>
                    <input type="text" name="plate_number" class="form-input" placeholder="e.g. ABC 1234">
                </div>
                <button type="submit" class="btn btn-teal" style="width:100%;">
                    <i class="fas fa-save"></i> Save Vehicle
                </button>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
