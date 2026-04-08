<?php
function renderCustomerVehicles($user_id, $conn)
{
    // ==========================
    // Handle AJAX delete request
    // ==========================
    if (isset($_POST['delete_vehicle_id'])) {
        header('Content-Type: application/json');

        $vehicle_id = $_POST['delete_vehicle_id'];

        // Get vehicle details first (for notification message)
        $stmt = $conn->prepare("
            SELECT cv.brand, cv.model, cv.plate_number, cv.customer_id
            FROM customer_vehicles cv
            INNER JOIN customers c ON cv.customer_id = c.id
            WHERE cv.id = :vid AND c.user_id = :uid
        ");
        $stmt->execute([
            'vid' => $vehicle_id,
            'uid' => $user_id
        ]);

        $vehicle = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$vehicle) {
            echo json_encode([
                'success' => false,
                'message' => 'Vehicle not found or unauthorized.'
            ]);
            exit;
        }

        try {
            $conn->beginTransaction();

            // Delete vehicle
            $deleteStmt = $conn->prepare("
                DELETE FROM customer_vehicles
                WHERE id = :vid
            ");
            $deleteStmt->execute(['vid' => $vehicle_id]);

            if ($deleteStmt->rowCount() > 0) {

                // Insert notification
                $notif = $conn->prepare("
                    INSERT INTO notifications (user_id, message, is_read)
                    VALUES (:user_id, :message, 0)
                ");

                $message = "You removed vehicle: {$vehicle['brand']} {$vehicle['model']} ({$vehicle['plate_number']}).";

                $notif->execute([
                    'user_id' => $user_id,
                    'message' => $message
                ]);

                $conn->commit();

                echo json_encode([
                    'success' => true,
                    'message' => 'Vehicle removed successfully.'
                ]);
            } else {
                $conn->rollBack();
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to remove vehicle.'
                ]);
            }

        } catch (Exception $e) {
            $conn->rollBack();
            echo json_encode([
                'success' => false,
                'message' => 'Something went wrong.'
            ]);
        }

        exit;
    }


    // ==========================
    // Fetch customer and vehicles
    // ==========================
    $stmt = $conn->prepare("SELECT id FROM customers WHERE user_id = :uid");
    $stmt->execute(['uid' => $user_id]);
    $customer = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$customer) {
        echo "<p>No customer record found.</p>";
        return;
    }

    $stmt = $conn->prepare("
        SELECT id, vehicle_type, brand, model, year, plate_number
        FROM customer_vehicles
        WHERE customer_id = :cid
        ORDER BY created_at DESC
    ");
    $stmt->execute(['cid' => $customer['id']]);
    $vehicles = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <div class="card" id="vehicles-container">
        <div class="card-header">
            <h3 class="card-title">My Vehicles</h3>
            <a href="add_vehicle.php" class="view-all">+ Add Vehicle</a>
        </div>

        <div id="success-message" style="display:none; color:green; padding:10px; margin:10px 0; background:#d4edda; border-radius:8px; animation: slideDown 0.3s;"></div>

        <div id="vehicles-list">
            <?php if (count($vehicles) === 0): ?>
                <p id="no-vehicles-message" style="color:#64748b; padding:20px;">No vehicles added yet.</p>
            <?php endif; ?>

            <?php foreach ($vehicles as $v): ?>
                <?php
                    $icon = '🚗';
                    switch (strtolower($v['vehicle_type'])) {
                        case 'motorcycle': $icon = '🏍️'; break;
                        case 'truck': $icon = '🚚'; break;
                        case 'suv': $icon = '🚙'; break;
                    }
                ?>

                <div class="vehicle-card" id="vehicle-<?= $v['id'] ?>">
                    <div class="vehicle-header">
                        <div>
                            <div class="vehicle-name">
                                <?= $icon ?>
                                <?= htmlspecialchars($v['brand']) ?>
                                <?= htmlspecialchars($v['model']) ?>
                                <?= htmlspecialchars($v['year']) ?>
                            </div>
                            <div style="color:#64748b;font-size:0.9rem;margin-top:0.3rem;">
                                <?= htmlspecialchars($v['plate_number']) ?>
                            </div>
                        </div>

                        <!-- Remove Button -->
                        <div class="vehicle-actions">
                            <button onclick="deleteVehicle(<?= $v['id'] ?>)" style="background:none;border:none;color:#ef4444;cursor:pointer;font-size:1rem;padding:8px 12px;transition:all 0.3s;" onmouseover="this.style.color='#dc2626'" onmouseout="this.style.color='#ef4444'">
                                🗑️ Remove
                            </button>
                        </div>

                        <div class="vehicle-health">✓ Active</div>
                    </div>

                    <div class="vehicle-stats">
                        <div class="vehicle-stat">
                            <div class="vehicle-stat-value">—</div>
                            <div class="vehicle-stat-label">Mileage</div>
                        </div>
                        <div class="vehicle-stat">
                            <div class="vehicle-stat-value">—</div>
                            <div class="vehicle-stat-label">Services</div>
                        </div>
                        <div class="vehicle-stat">
                            <div class="vehicle-stat-value">—</div>
                            <div class="vehicle-stat-label">Total Spent</div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <style>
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

    @keyframes fadeOut {
        from {
            opacity: 1;
            transform: scale(1);
        }
        to {
            opacity: 0;
            transform: scale(0.95);
        }
    }

    .vehicle-card.removing {
        animation: fadeOut 0.3s ease-out forwards;
    }
    </style>

    <script>
    function deleteVehicle(vehicleId) {
        if (!confirm("Are you sure you want to remove this vehicle?")) return;

        const vehicleCard = document.getElementById("vehicle-" + vehicleId);
        const successMsg = document.getElementById("success-message");
        
        // Add removing animation
        if (vehicleCard) {
            vehicleCard.classList.add('removing');
        }

        // AJAX request
        fetch(window.location.href, {
            method: "POST",
            headers: { 
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: "delete_vehicle_id=" + vehicleId
        })
        .then(res => {
            if (!res.ok) throw new Error('Network response was not ok');
            return res.json();
        })
        .then(data => {
            if (data.success) {
                // Wait for animation to finish then remove
                setTimeout(() => {
                    if (vehicleCard) {
                        vehicleCard.remove();
                    }

                    // Check if there are any vehicles left
                    const remainingVehicles = document.querySelectorAll('.vehicle-card:not(.removing)');
                    if (remainingVehicles.length === 0) {
                        const vehiclesList = document.getElementById('vehicles-list');
                        vehiclesList.innerHTML = '<p id="no-vehicles-message" style="color:#64748b; padding:20px;">No vehicles added yet.</p>';
                    }

                    // Show success message
                    successMsg.textContent = data.message;
                    successMsg.style.display = 'block';
                    
                    // Hide message after 3 seconds
                    setTimeout(() => {
                        successMsg.style.display = 'none';
                    }, 3000);
                }, 300); // Match animation duration
            } else {
                vehicleCard.classList.remove('removing');
                alert(data.message || 'Failed to remove vehicle');
            }
        })
        .catch(err => {
            console.error('Error:', err);
            if (vehicleCard) {
                vehicleCard.classList.remove('removing');
            }
            alert("Something went wrong! Please try again.");
        });
    }
    </script>

<?php
}
?>