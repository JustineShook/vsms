<?php
session_start();
require_once __DIR__ . '/../config/db.php';

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Collect and sanitize input
    $role = $_POST['role'] ?? '';
    $full_name = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($role) || empty($full_name) || empty($email) || empty($password)) {
        $error = "Please fill in all required fields.";
    } else {

        // 1️⃣ Check if email already exists
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);

        if ($check->rowCount() > 0) {
            $error = "Email already registered.";
        } else {

            // 2️⃣ Hash the password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // 3️⃣ Insert into users table
            $stmt = $conn->prepare(
                "INSERT INTO users (email, password, role, status) VALUES (?, ?, ?, 'active')"
            );
            $stmt->execute([$email, $hashedPassword, $role]);
            $user_id = $conn->lastInsertId();

            // 4️⃣ Role-specific inserts
            if ($role === 'customer') {

                $address = trim($_POST['address'] ?? '');
                $vehicle_type = trim($_POST['vehicle_type'] ?? '');
                $vehicle_model = trim($_POST['vehicle_model'] ?? '');

                // Insert customer
                $stmt = $conn->prepare(
                    "INSERT INTO customers (user_id, full_name, phone, address) VALUES (?, ?, ?, ?)"
                );
                $stmt->execute([$user_id, $full_name, $phone, $address]);
                $customer_id = $conn->lastInsertId();

                // Insert vehicle if provided
                if (!empty($vehicle_type) && !empty($vehicle_model)) {
                    $stmt = $conn->prepare(
                        "INSERT INTO customer_vehicles (customer_id, vehicle_type, model) VALUES (?, ?, ?)"
                    );
                    $stmt->execute([$customer_id, $vehicle_type, $vehicle_model]);
                }

            } elseif ($role === 'mechanic') {

                $workshop_name = trim($_POST['workshop_name'] ?? '');
                $experience_years = intval($_POST['experience_years'] ?? 0);
                $selected_specialties = $_POST['specialties'] ?? []; // Now an array from checkboxes

                // Insert mechanic
                $stmt = $conn->prepare(
                    "INSERT INTO mechanics (user_id, full_name, phone, workshop_name, experience_years) VALUES (?, ?, ?, ?, ?)"
                );
                $stmt->execute([$user_id, $full_name, $phone, $workshop_name, $experience_years]);
                $mechanic_id = $conn->lastInsertId();

                // Insert specialties as separate rows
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

                // Handle document uploads
                if (!empty($_FILES['documents']['name'][0])) {
                    $total = count($_FILES['documents']['name']);
                    $uploadDir = __DIR__ . '/../uploads/mechanic_docs/';
                    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

                    for ($i = 0; $i < $total; $i++) {
                        $tmpName = $_FILES['documents']['tmp_name'][$i];
                        $name = basename($_FILES['documents']['name'][$i]);
                        $path = $uploadDir . time() . "_" . $name;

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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Auto Repair Service</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 50%, #7e8ba3 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
        }

        .container {
            background: white;
            border-radius: 24px;
            box-shadow: 0 25px 80px rgba(0, 0, 0, 0.25);
            overflow: hidden;
            max-width: 600px;
            width: 100%;
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .header {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            padding: 45px 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: rotate 20s linear infinite;
        }

        @keyframes rotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .header-content {
            position: relative;
            z-index: 1;
        }

        .header i {
            font-size: 56px;
            margin-bottom: 18px;
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .header h2 {
            font-size: 32px;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .header p {
            font-size: 15px;
            opacity: 0.95;
            font-weight: 300;
        }

        .form-container {
            padding: 40px;
        }

        .alert {
            padding: 16px 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideDown 0.4s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-error {
            background-color: #fee;
            color: #c33;
            border-left: 4px solid #c33;
        }

        .alert-success {
            background-color: #e8f5e9;
            color: #2e7d32;
            border-left: 4px solid #2e7d32;
        }

        .alert i {
            font-size: 20px;
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-group label {
            display: block;
            margin-bottom: 10px;
            color: #2c3e50;
            font-weight: 600;
            font-size: 14px;
            letter-spacing: 0.3px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #2a5298;
            font-size: 17px;
            z-index: 1;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 16px 18px 16px 50px;
            border: 2px solid #e3e8ef;
            border-radius: 12px;
            font-size: 15px;
            transition: all 0.3s ease;
            font-family: inherit;
            background: #f8f9fb;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #2a5298;
            background: white;
            box-shadow: 0 0 0 4px rgba(42, 82, 152, 0.1);
        }

        .form-group input[type="file"] {
            padding: 14px;
            padding-left: 18px;
            cursor: pointer;
        }

        .form-group input[type="number"] {
            padding-left: 18px;
        }

        .role-cards {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-top: 12px;
        }

        .role-card {
            padding: 24px 20px;
            border: 3px solid #e3e8ef;
            border-radius: 16px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: #f8f9fb;
            position: relative;
            overflow: hidden;
        }

        .role-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(42, 82, 152, 0.05) 0%, rgba(30, 60, 114, 0.05) 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .role-card:hover {
            border-color: #2a5298;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(42, 82, 152, 0.15);
        }

        .role-card:hover::before {
            opacity: 1;
        }

        .role-card.active {
            border-color: #2a5298;
            background: linear-gradient(135deg, rgba(42, 82, 152, 0.08) 0%, rgba(30, 60, 114, 0.08) 100%);
            box-shadow: 0 8px 24px rgba(42, 82, 152, 0.2);
        }

        .role-card.active::after {
            content: '\f00c';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            position: absolute;
            top: 12px;
            right: 12px;
            width: 28px;
            height: 28px;
            background: #2a5298;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
        }

        .role-card i {
            font-size: 40px;
            color: #2a5298;
            margin-bottom: 14px;
            display: block;
            position: relative;
            z-index: 1;
        }

        .role-card input[type="radio"] {
            display: none;
        }

        .role-card .role-title {
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 6px;
            font-size: 16px;
            position: relative;
            z-index: 1;
        }

        .role-card .role-desc {
            font-size: 13px;
            color: #7f8c8d;
            position: relative;
            z-index: 1;
        }

        .conditional-fields {
            animation: fadeIn 0.4s ease-out;
            margin-top: 8px;
            padding-top: 8px;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .section-title {
            font-size: 16px;
            font-weight: 700;
            color: #2a5298;
            margin: 28px 0 20px 0;
            padding-bottom: 10px;
            border-bottom: 2px solid #e3e8ef;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title i {
            font-size: 18px;
        }

        .btn-submit {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 17px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 12px;
            letter-spacing: 0.5px;
            box-shadow: 0 6px 20px rgba(42, 82, 152, 0.3);
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(42, 82, 152, 0.4);
        }

        .btn-submit:active {
            transform: translateY(-1px);
        }

        .btn-submit i {
            margin-right: 8px;
        }

        .footer-link {
            text-align: center;
            margin-top: 30px;
            padding-top: 30px;
            border-top: 2px solid #e3e8ef;
            color: #7f8c8d;
            font-size: 15px;
        }

        .footer-link a {
            color: #2a5298;
            text-decoration: none;
            font-weight: 700;
            transition: all 0.3s;
            position: relative;
        }

        .footer-link a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: #2a5298;
            transition: width 0.3s;
        }

        .footer-link a:hover::after {
            width: 100%;
        }

        .password-strength {
            margin-top: 10px;
            font-size: 13px;
            color: #7f8c8d;
        }

        .strength-bar {
            height: 5px;
            background: #e3e8ef;
            border-radius: 10px;
            margin-top: 8px;
            overflow: hidden;
        }

        .strength-fill {
            height: 100%;
            width: 0;
            transition: all 0.4s ease;
            border-radius: 10px;
        }

        .file-upload-wrapper {
            position: relative;
            overflow: hidden;
        }

        .file-upload-info {
            margin-top: 8px;
            font-size: 12px;
            color: #7f8c8d;
        }

        .specialty-hint {
            font-size: 12px;
            color: #7f8c8d;
            margin-top: 6px;
            font-style: italic;
        }

        @media (max-width: 600px) {
            .container {
                border-radius: 0;
                margin: 0;
            }

            .header {
                padding: 35px 30px;
            }

            .form-container {
                padding: 30px 25px;
            }

            .role-cards {
                grid-template-columns: 1fr;
            }

            .header h2 {
                font-size: 26px;
            }
        }

        /* Loading overlay */
        .loading-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            z-index: 9999;
            justify-content: center;
            align-items: center;
        }

        .loading-overlay.active {
            display: flex;
        }

        .spinner {
            border: 4px solid rgba(255, 255, 255, 0.3);
            border-top: 4px solid white;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .specialty-options {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 6px;
        }

        .specialty-chip {
            display: inline-flex;
            align-items: center;
            cursor: pointer;
        }

        .specialty-chip input[type="checkbox"] {
            display: none;
        }

        .specialty-chip span {
            padding: 6px 14px;
            border: 1.5px solid #ccc;
            border-radius: 20px;
            font-size: 13px;
            color: #555;
            background: #f9f9f9;
            transition: all 0.2s ease;
            user-select: none;
        }

        .specialty-chip input:checked + span {
            background: #1a73e8;
            border-color: #1a73e8;
            color: #fff;
        }

        .specialty-chip span:hover {
            border-color: #1a73e8;
            color: #1a73e8;
        }
    </style>
</head>
<body>
    <div class="loading-overlay" id="loadingOverlay">
        <div class="spinner"></div>
    </div>

    <div class="container">
        <div class="header">
            <div class="header-content">
                <i class="fas fa-car-mechanic"></i>
                <h2>Create Account</h2>
                <p>Join our auto repair service platform today</p>
            </div>
        </div>

        <div class="form-container">
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <span><?php echo htmlspecialchars($error); ?></span>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <span><?php echo htmlspecialchars($success); ?></span>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data" id="registerForm">
                <!-- Basic Information -->
                <div class="form-group">
                    <label for="full_name">Full Name *</label>
                    <div class="input-wrapper">
                        <i class="fas fa-user"></i>
                        <input type="text" id="full_name" name="full_name" placeholder="Enter your full name" required value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <div class="input-wrapper">
                        <i class="fas fa-envelope"></i>
                        <input type="email" id="email" name="email" placeholder="your.email@example.com" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <div class="input-wrapper">
                        <i class="fas fa-phone"></i>
                        <input type="text" id="phone" name="phone" placeholder="+1 (555) 000-0000" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                    </div>
                </div>

                <!-- Role Selection -->
                <div class="form-group">
                    <label>I am a: *</label>
                    <div class="role-cards">
                        <label class="role-card" id="customerCard">
                            <input type="radio" name="role" value="customer" id="role-customer" required <?php echo (isset($_POST['role']) && $_POST['role'] === 'customer') ? 'checked' : ''; ?>>
                            <i class="fas fa-user-circle"></i>
                            <div class="role-title">Customer</div>
                            <div class="role-desc">Need repair services</div>
                        </label>
                        <label class="role-card" id="mechanicCard">
                            <input type="radio" name="role" value="mechanic" id="role-mechanic" required <?php echo (isset($_POST['role']) && $_POST['role'] === 'mechanic') ? 'checked' : ''; ?>>
                            <i class="fas fa-tools"></i>
                            <div class="role-title">Mechanic</div>
                            <div class="role-desc">Provide services</div>
                        </label>
                    </div>
                </div>

                <!-- Customer Fields -->
                <div id="customerFields" class="conditional-fields" style="display:none;">
                    <div class="section-title">
                        <i class="fas fa-car"></i>
                        <span>Vehicle Information</span>
                    </div>
                    
                    <div class="form-group">
                        <label for="address">Address</label>
                        <div class="input-wrapper">
                            <i class="fas fa-map-marker-alt"></i>
                            <input type="text" id="address" name="address" placeholder="Your address" value="<?php echo htmlspecialchars($_POST['address'] ?? ''); ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="vehicle_type">Vehicle Type</label>
                        <div class="input-wrapper">
                            <i class="fas fa-car-side"></i>
                            <input type="text" id="vehicle_type" name="vehicle_type" placeholder="e.g., Sedan, SUV, Truck" value="<?php echo htmlspecialchars($_POST['vehicle_type'] ?? ''); ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="vehicle_model">Vehicle Model</label>
                        <div class="input-wrapper">
                            <i class="fas fa-car"></i>
                            <input type="text" id="vehicle_model" name="vehicle_model" placeholder="e.g., Toyota Camry 2020" value="<?php echo htmlspecialchars($_POST['vehicle_model'] ?? ''); ?>">
                        </div>
                    </div>
                </div>

                <!-- Mechanic Fields -->
                <div id="mechanicFields" class="conditional-fields" style="display:none;">
                    <div class="section-title">
                        <i class="fas fa-wrench"></i>
                        <span>Professional Information</span>
                    </div>

                    <div class="form-group">
                        <label for="workshop_name">Workshop Name</label>
                        <div class="input-wrapper">
                            <i class="fas fa-store"></i>
                            <input type="text" id="workshop_name" name="workshop_name" placeholder="Your workshop or business name" value="<?php echo htmlspecialchars($_POST['workshop_name'] ?? ''); ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="experience_years">Years of Experience</label>
                        <div class="input-wrapper">
                            <i class="fas fa-calendar-check"></i>
                            <input type="number" id="experience_years" name="experience_years" min="0" max="50" placeholder="0" value="<?php echo htmlspecialchars($_POST['experience_years'] ?? ''); ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Specialties</label>
                        <div class="specialty-options">
                            <?php
                            $specialties = [
                                "Engine Repair",
                                "Transmission Repair",
                                "Brake System",
                                "Electrical System",
                                "Air Conditioning (A/C)",
                                "Suspension & Steering",
                                "Exhaust System",
                                "Fuel System",
                                "Cooling System",
                                "Tire & Wheel Service",
                                "Oil Change & Lubrication",
                                "Battery & Charging System",
                                "Diagnostics & Inspection",
                                "Body & Paint",
                                "Windshield & Glass",
                                "4WD / AWD Systems",
                                "Hybrid & Electric Vehicles",
                                "Welding & Fabrication",
                                "Fleet Maintenance",
                                "Motorcycle Repair",
                            ];

                            // For edit page: fetch existing specialties from DB
                            $existing = [];
                            if (isset($mechanic_id)) {
                                $stmt = $conn->prepare("SELECT specialty_name FROM mechanic_specialties WHERE mechanic_id = ?");
                                $stmt->bind_param("i", $mechanic_id);
                                $stmt->execute();
                                $result = $stmt->get_result();
                                while ($row = $result->fetch_assoc()) {
                                    $existing[] = $row['specialty_name'];
                                }
                                $stmt->close();
                            }

                            foreach ($specialties as $specialty): ?>
                                <label class="specialty-chip">
                                    <input type="checkbox"
                                        name="specialties[]"
                                        value="<?php echo htmlspecialchars($specialty); ?>"
                                        <?php echo in_array($specialty, $existing) ? 'checked' : ''; ?>>
                                    <span><?php echo htmlspecialchars($specialty); ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                        <div class="specialty-hint">Select all that apply</div>
                    </div>

                    <div class="form-group">
                        <label for="documents">Upload Documents (Certifications, Licenses)</label>
                        <div class="file-upload-wrapper">
                            <input type="file" id="documents" name="documents[]" multiple accept=".pdf,.jpg,.jpeg,.png">
                        </div>
                        <div class="file-upload-info">
                            <i class="fas fa-info-circle"></i> You can upload multiple files (PDF, JPG, PNG)
                        </div>
                    </div>
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label for="password">Password *</label>
                    <div class="input-wrapper">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="password" name="password" placeholder="Create a strong password" required>
                    </div>
                    <div class="password-strength">
                        <div class="strength-bar">
                            <div class="strength-fill" id="strengthFill"></div>
                        </div>
                        <span id="strengthText"></span>
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="fas fa-user-plus"></i> Create Account
                </button>
            </form>

            <div class="footer-link">
                Already have an account? <a href="login.php">Sign in here</a>
            </div>
        </div>
    </div>

    <script>
        // Role selection logic
        function selectRole(role) {
            // Remove active class from all cards
            document.querySelectorAll('.role-card').forEach(card => card.classList.remove('active'));
            
            // Add active class to selected card
            const selectedCard = role === 'customer' ? document.getElementById('customerCard') : document.getElementById('mechanicCard');
            selectedCard.classList.add('active');
            
            // Check the radio button
            document.getElementById('role-' + role).checked = true;

            // Show/hide conditional fields
            const customerFields = document.getElementById('customerFields');
            const mechanicFields = document.getElementById('mechanicFields');
            
            customerFields.style.display = role === 'customer' ? 'block' : 'none';
            mechanicFields.style.display = role === 'mechanic' ? 'block' : 'none';
        }

        // Handle role card clicks
        document.getElementById('customerCard').addEventListener('click', function(e) {
            e.preventDefault();
            selectRole('customer');
        });

        document.getElementById('mechanicCard').addEventListener('click', function(e) {
            e.preventDefault();
            selectRole('mechanic');
        });

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            const checkedRole = document.querySelector('input[name="role"]:checked');
            if (checkedRole) {
                selectRole(checkedRole.value);
            }
        });

        // Password strength indicator
        const passwordInput = document.getElementById('password');
        const strengthFill = document.getElementById('strengthFill');
        const strengthText = document.getElementById('strengthText');

        passwordInput.addEventListener('input', function() {
            const password = this.value;
            let strength = 0;
            
            if (password.length >= 8) strength++;
            if (password.match(/[a-z]+/)) strength++;
            if (password.match(/[A-Z]+/)) strength++;
            if (password.match(/[0-9]+/)) strength++;
            if (password.match(/[$@#&!]+/)) strength++;

            let width, color, text;
            
            if (strength === 0) {
                width = '0%';
                color = '#e3e8ef';
                text = '';
            } else if (strength <= 2) {
                width = '33%';
                color = '#e74c3c';
                text = 'Weak password';
            } else if (strength <= 3) {
                width = '66%';
                color = '#f39c12';
                text = 'Medium strength';
            } else {
                width = '100%';
                color = '#27ae60';
                text = 'Strong password';
            }

            strengthFill.style.width = width;
            strengthFill.style.backgroundColor = color;
            strengthText.textContent = text;
            strengthText.style.color = color;
        });

        // Form submission with loading overlay
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const role = document.querySelector('input[name="role"]:checked');
            if (!role) {
                e.preventDefault();
                alert('Please select your role (Customer or Mechanic)');
                return;
            }

            // Show loading overlay
            document.getElementById('loadingOverlay').classList.add('active');
        });

        // File upload feedback
        document.getElementById('documents')?.addEventListener('change', function(e) {
            const files = e.target.files;
            const info = document.querySelector('.file-upload-info');
            
            if (files.length > 0) {
                info.innerHTML = `<i class="fas fa-check-circle"></i> ${files.length} file(s) selected`;
                info.style.color = '#27ae60';
            } else {
                info.innerHTML = '<i class="fas fa-info-circle"></i> You can upload multiple files (PDF, JPG, PNG)';
                info.style.color = '#7f8c8d';
            }
        });
    </script>
</body>
</html>