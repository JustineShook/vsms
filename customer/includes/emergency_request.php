<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($conn)) require_once __DIR__ . "/../../config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$customer_id = $_SESSION['user_id'];

// Fetch customer’s vehicles
$vehicles_stmt = $conn->prepare("
    SELECT id, vehicle_type, brand, model, year, plate_number
    FROM customer_vehicles
    WHERE customer_id = ?
");
$vehicles_stmt->execute([$customer_id]);
$vehicles = $vehicles_stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['emergency_submit'])) {
    $latitude = $_POST['latitude'] ?? null;
    $longitude = $_POST['longitude'] ?? null;
    $issue_description = trim($_POST['issue_description'] ?? '');
    $vehicle_id = $_POST['vehicle_id'] ?? null;

    if ($latitude && $longitude && $issue_description && $vehicle_id) {
        $stmt = $conn->prepare("
            INSERT INTO customer_emergency_requests
            (customer_id, assigned_mechanic_id, latitude, longitude, issue_description, status)
            VALUES (?, NULL, ?, ?, ?, 'pending')
        ");
        $stmt->execute([$customer_id, $latitude, $longitude, $issue_description]);

        $success_msg = "✓ Emergency request sent successfully!";
    } else {
        $error_msg = "✗ Please select a vehicle, location, and describe the issue.";
    }
}
?>

<!-- Emergency Section -->
<div style="padding: 0 2rem;">
    <div class="emergency-section">
        <div class="emergency-content">
            <h2>🚨 Car Breakdown?</h2>
            <p>Get immediate help from nearby mechanics</p>
        </div>
        <button class="emergency-btn" id="openEmergencyModal">🚑 Emergency Assist</button>
    </div>
</div>

<!-- Modal Overlay -->
<div class="modal-overlay" id="emergencyModalOverlay">
    <div class="emergency-modal">
        <div class="modal-header">
            <button class="close-modal-btn" id="closeEmergencyModal">×</button>
            <h2>🚨 Emergency Request</h2>
            <p>Click on the map to set your exact location</p>
        </div>

        <div class="modal-body">
            <?php if (!empty($success_msg)): ?>
                <p class="success-msg"><?= htmlspecialchars($success_msg) ?></p>
            <?php elseif (!empty($error_msg)): ?>
                <p class="error-msg"><?= htmlspecialchars($error_msg) ?></p>
            <?php endif; ?>

            <div class="map-instructions">
                <strong>📍 How to set your location:</strong>
                Click anywhere on the map to place a marker at your exact location, or we'll auto-detect your position.
            </div>

            <form method="POST">
                <div id="map" style="height: 350px; margin-bottom: 15px; border-radius: 12px; border: 2px solid #e0e0e0;"></div>

                <input type="hidden" name="latitude" id="latitude">
                <input type="hidden" name="longitude" id="longitude">

                <!-- Vehicle Select -->
                <div class="form-group">
                    <label for="vehicleSelect">Select Vehicle <span style="color: #f5576c;">*</span></label>
                    <select name="vehicle_id" id="vehicleSelect" required>
                        <option value="">-- Choose Your Vehicle --</option>
                        <?php foreach ($vehicles as $vehicle): ?>
                            <?php
                                // Build the label including vehicle_type
                                $label = trim(
                                    $vehicle['year'] . " " . 
                                    $vehicle['vehicle_type'] . " " . 
                                    $vehicle['brand'] . " " . 
                                    $vehicle['model']
                                );
                                if (!empty($vehicle['plate_number'])) {
                                    $label .= " (" . $vehicle['plate_number'] . ")";
                                }
                            ?>
                            <option value="<?= htmlspecialchars($vehicle['id']) ?>">
                                <?= htmlspecialchars($label) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Issue Description -->
                <div class="form-group">
                    <label for="issueDescription">Issue Description <span style="color: #f5576c;">*</span></label>
                    <textarea name="issue_description" id="issueDescription" placeholder="Describe your emergency in detail..." required></textarea>
                </div>

                <button type="submit" name="emergency_submit" class="emergency-btn submit-btn">🚑 Send Emergency Request</button>
            </form>
        </div>
    </div>
</div>

<!-- Leaflet CSS & JS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<style>
/* Modal Overlay Styles */
.modal-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.75);
    backdrop-filter: blur(5px);
    z-index: 9999;
    align-items: center;
    justify-content: center;
    padding: 20px;
    animation: fadeIn 0.3s ease;
}

/* Style for vehicle select dropdown only */
#vehicleSelect {
    width: 100%;
    padding: 0.6rem 1rem;
    font-size: 0.95rem;
    border: 1.5px solid #cbd5e1; /* light gray border */
    border-radius: 8px;
    background-color: #fff;
    color: #1e293b;
    cursor: pointer;
    transition: all 0.2s ease;
    appearance: none; /* remove default arrow */
    -webkit-appearance: none;
    -moz-appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg fill='none' stroke='%236b7280' viewBox='0 0 24 24' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 0.75rem center;
    background-size: 1rem;
}

/* Hover effect */
#vehicleSelect:hover {
    border-color: #3b82f6; /* blue border on hover */
}

/* Focus effect */
#vehicleSelect:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
}


.modal-overlay.active {
    display: flex;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes slideIn {
    from {
        transform: translateY(-50px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}
       


.emergency-modal {
    background: white;
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
    max-width: 700px;
    width: 100%;
    max-height: 90vh;
    overflow-y: auto;
    animation: slideIn 0.3s ease;
    position: relative;
}

.modal-header {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    color: white;
    padding: 25px 30px;
    border-radius: 20px 20px 0 0;
    position: sticky;
    top: 0;
    z-index: 10;
}

.modal-header h2 {
    font-size: 26px;
    margin-bottom: 5px;
}

.modal-header p {
    font-size: 14px;
    opacity: 0.95;
}

.close-modal-btn {
    position: absolute;
    top: 20px;
    right: 25px;
    background: rgba(255, 255, 255, 0.2);
    border: none;
    color: white;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    font-size: 28px;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    line-height: 1;
}

.close-modal-btn:hover {
    background: rgba(255, 255, 255, 0.3);
    transform: rotate(90deg);
}

.modal-body {
    padding: 30px;
}

.alert-box {
    background: #fff3cd;
    border: 1px solid #ffeaa7;
    border-radius: 10px;
    padding: 15px;
    margin-bottom: 20px;
    display: flex;
    align-items: start;
    gap: 12px;
}

.alert-text {
    font-size: 14px;
    color: #856404;
    line-height: 1.5;
}

.map-instructions {
    background: #e8f4fd;
    border: 1px solid #b3d9f2;
    border-radius: 8px;
    padding: 12px;
    margin-bottom: 20px;
    font-size: 14px;
    color: #0c5460;
}

.map-instructions strong {
    display: block;
    margin-bottom: 5px;
}

.location-display {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
    margin-bottom: 20px;
}

.location-display input {
    padding: 10px 15px;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    font-size: 14px;
    background: #f8f9fa;
    color: #666;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    font-weight: 600;
    margin-bottom: 8px;
    color: #333;
    font-size: 15px;
}

.form-group textarea {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e0e0e0;
    border-radius: 10px;
    font-size: 15px;
    transition: all 0.3s ease;
    font-family: inherit;
    resize: vertical;
    min-height: 120px;
}

.form-group textarea:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.submit-btn {
    width: 100%;
    margin-top: 10px;
}

.success-msg {
    background: #d4edda;
    border: 1px solid #c3e6cb;
    color: #155724;
    padding: 15px;
    border-radius: 10px;
    margin-bottom: 20px;
}

.error-msg {
    background: #f8d7da;
    border: 1px solid #f5c6cb;
    color: #721c24;
    padding: 15px;
    border-radius: 10px;
    margin-bottom: 20px;
}

@media (max-width: 768px) {
    .location-display {
        grid-template-columns: 1fr;
    }
    
    #map {
        height: 250px !important;
    }
}
</style>

<script>
(function() {
    const openBtn = document.getElementById('openEmergencyModal');
    const closeBtn = document.getElementById('closeEmergencyModal');
    const modalOverlay = document.getElementById('emergencyModalOverlay');
    
    let map;
    let marker;

    // Open Modal
    openBtn.addEventListener('click', function() {
        modalOverlay.classList.add('active');
        document.body.style.overflow = 'hidden';
        setTimeout(initEmergencyMap, 100);
    });

    // Close Modal
    function closeModal() {
        modalOverlay.classList.remove('active');
        document.body.style.overflow = '';
    }

    closeBtn.addEventListener('click', closeModal);

    // Close when clicking outside
    modalOverlay.addEventListener('click', function(e) {
        if (e.target === modalOverlay) {
            closeModal();
        }
    });

    // Close with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modalOverlay.classList.contains('active')) {
            closeModal();
        }
    });

    // Initialize Emergency Map
    function initEmergencyMap() {
        if (map) return;

        map = L.map('map').setView([14.5995, 120.9842], 13); // Manila default
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© OpenStreetMap'
        }).addTo(map);

        // Click on map to set location
        map.on('click', function(e) {
            var lat = e.latlng.lat;
            var lng = e.latlng.lng;

            if (marker) {
                marker.setLatLng([lat, lng]);
            } else {
                marker = L.marker([lat, lng]).addTo(map);
            }

            updateLocation(lat, lng);
        });

        // Auto-detect user location
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                var lat = position.coords.latitude;
                var lng = position.coords.longitude;
                
                map.setView([lat, lng], 16);
                marker = L.marker([lat, lng]).addTo(map);
                updateLocation(lat, lng);
            });
        }
    }

    // Update location values
    function updateLocation(lat, lng) {
        document.getElementById('latitude').value = lat.toFixed(6);
        document.getElementById('longitude').value = lng.toFixed(6);
        document.getElementById('latDisplay').value = lat.toFixed(6);
        document.getElementById('lngDisplay').value = lng.toFixed(6);
    }
})();
</script>