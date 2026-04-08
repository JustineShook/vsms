<?php
function renderServiceHistory($user_id, $conn)
{
    // Get customer ID
    $stmt = $conn->prepare("
        SELECT id 
        FROM customers 
        WHERE user_id = :user_id
    ");
    $stmt->execute(['user_id' => $user_id]);
    $customer = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$customer) {
        return;
    }

    $customer_id = $customer['id'];

    // Get service history - now includes 'awaiting_rating' and 'rated' statuses
    $stmt = $conn->prepare("
        SELECT 
            sb.id,
            sb.service_type,
            sb.service_date,
            sb.status,
            m.full_name AS mechanic_name,
            cv.brand,
            cv.model,
            cv.year,
            rr.rating,
            rr.review_text,
            me.amount
        FROM service_bookings sb
        LEFT JOIN mechanics m ON sb.mechanic_id = m.id
        LEFT JOIN customer_vehicles cv ON sb.vehicle_id = cv.id
        LEFT JOIN ratings_reviews rr ON rr.booking_id = sb.id
        LEFT JOIN mechanic_earnings me ON me.booking_id = sb.id
        WHERE sb.customer_id = :cid
        AND sb.status IN ('completed', 'awaiting_rating', 'rated')
        ORDER BY sb.service_date DESC
        LIMIT 5
    ");
    $stmt->execute(['cid' => $customer_id]);
    $history = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Helper function to get status display
    function getHistoryStatusDisplay($status, $has_rating) {
        switch($status) {
            case 'awaiting_rating':
                return [
                    'icon' => '⭐',
                    'text' => 'Rate Service',
                    'color' => '#f59e0b',
                    'bg' => '#fef3c7',
                    'class' => 'awaiting-rating'
                ];
            case 'rated':
                return [
                    'icon' => '✓',
                    'text' => 'Completed',
                    'color' => '#10b981',
                    'bg' => '#d1fae5',
                    'class' => 'completed'
                ];
            case 'completed':
                // Legacy completed status
                return [
                    'icon' => '✓',
                    'text' => $has_rating ? 'Completed' : 'Rate Service',
                    'color' => $has_rating ? '#10b981' : '#f59e0b',
                    'bg' => $has_rating ? '#d1fae5' : '#fef3c7',
                    'class' => $has_rating ? 'completed' : 'awaiting-rating'
                ];
            default:
                return [
                    'icon' => '•',
                    'text' => ucfirst($status),
                    'color' => '#64748b',
                    'bg' => '#f1f5f9',
                    'class' => 'default'
                ];
        }
    }
    ?>

    <div class="card full-width">
        <div class="card-header">
            <h3 class="card-title">Service History</h3>
            <a href="history.php" class="view-all">View All →</a>
        </div>

        <?php if (count($history) === 0): ?>
            <div style="text-align:center;padding:3rem 1rem;color:#7f8c8d;">
                <div style="width:80px;height:80px;background:#f1f5f9;border-radius:50%;
                    display:flex;align-items:center;justify-content:center;
                    margin:0 auto 1.5rem;">
                    <i class="fas fa-history" style="font-size:2rem;color:#94a3b8;"></i>
                </div>
                <h4 style="font-size:1.1rem;margin-bottom:0.5rem;color:#2c3e50;font-weight:600;">
                    No Service History
                </h4>
                <p style="font-size:0.9rem;color:#64748b;margin:0;">
                    Your completed services will appear here.
                </p>
            </div>
        <?php else: ?>
            <?php foreach ($history as $h): ?>
                <?php 
                    $statusDisplay = getHistoryStatusDisplay($h['status'], !empty($h['rating']));
                    $vehicle_info = trim(($h['brand'] ?? '') . ' ' . ($h['model'] ?? '') . ' ' . ($h['year'] ?? ''));
                ?>
                <div class="history-item">
                    <div class="history-icon" style="background:<?= $statusDisplay['bg'] ?>;color:<?= $statusDisplay['color'] ?>;">
                        <?= $statusDisplay['icon'] ?>
                    </div>

                    <div class="history-info">
                        <div class="history-service">
                            <?= htmlspecialchars($h['service_type']) ?>
                        </div>

                        <div class="history-mechanic">
                            by <?= htmlspecialchars($h['mechanic_name'] ?? 'Unknown') ?>
                            <?php if ($h['rating']): ?>
                                • ⭐ You rated <?= number_format($h['rating'], 1) ?>/5
                            <?php endif; ?>
                        </div>

                        <div class="history-date">
                            <?= date("M d, Y", strtotime($h['service_date'])) ?>
                            <?php if ($vehicle_info): ?>
                                • <?= htmlspecialchars($vehicle_info) ?>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="history-price">
                        <?php if ($h['amount']): ?>
                            <div class="history-amount">
                                $<?= number_format($h['amount'], 2) ?>
                            </div>
                        <?php endif; ?>
                        
                        <div class="history-status <?= $statusDisplay['class'] ?>">
                            <?= $statusDisplay['text'] ?>
                        </div>
                        
                        <?php if ($h['status'] === 'awaiting_rating' || ($h['status'] === 'completed' && empty($h['rating']))): ?>
                            <button class="btn-rate-small" onclick="openRatingModalForBooking(<?= $h['id'] ?>)" 
                                    style="margin-top:8px;padding:6px 12px;font-size:12px;
                                           background:#f59e0b;color:white;border:none;border-radius:6px;
                                           cursor:pointer;font-weight:600;transition:all 0.3s ease;">
                                <i class="fas fa-star"></i> Rate Now
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <style>
    .history-item {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1.25rem;
        border-bottom: 1px solid #e5e7eb;
        transition: all 0.3s ease;
    }

    .history-item:last-child {
        border-bottom: none;
    }

    .history-item:hover {
        background: #f9fafb;
    }

    .history-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        font-weight: 700;
        flex-shrink: 0;
    }

    .history-info {
        flex: 1;
        min-width: 0;
    }

    .history-service {
        font-size: 1rem;
        font-weight: 600;
        color: #1f2937;
        margin-bottom: 0.25rem;
    }

    .history-mechanic {
        font-size: 0.875rem;
        color: #6b7280;
        margin-bottom: 0.25rem;
    }

    .history-date {
        font-size: 0.8125rem;
        color: #9ca3af;
    }

    .history-price {
        text-align: right;
        flex-shrink: 0;
    }

    .history-amount {
        font-size: 1.125rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 0.25rem;
    }

    .history-status {
        font-size: 0.8125rem;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 12px;
        display: inline-block;
    }

    .history-status.completed {
        background: #d1fae5;
        color: #065f46;
    }

    .history-status.awaiting-rating {
        background: #fef3c7;
        color: #92400e;
    }

    .history-status.default {
        background: #f1f5f9;
        color: #64748b;
    }

    .btn-rate-small:hover {
        background: #d97706;
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(217, 119, 6, 0.3);
    }

    .btn-rate-small:active {
        transform: translateY(0);
    }

    @media (max-width: 768px) {
        .history-item {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.75rem;
        }

        .history-price {
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .btn-rate-small {
            margin-top: 0 !important;
        }
    }
    </style>

    <script>
    // Function to open rating modal for a specific booking
    function openRatingModalForBooking(bookingId) {
        // This will need to fetch the booking details and open the rating modal
        // You may need to implement this based on your existing rating modal setup
        
        // Option 1: If you have the rating modal on the same page
        if (typeof openRatingModal === 'function') {
            // Fetch booking details via AJAX and populate modal
            fetch(`get_booking_details.php?booking_id=${bookingId}`)
                .then(res => res.json())
                .then(data => {
                    // Populate hidden inputs
                    document.getElementById('completedBookingId').value = data.booking_id;
                    document.getElementById('completedMechanicId').value = data.mechanic_id;
                    document.getElementById('completedMechanicName').value = data.mechanic_name;
                    document.getElementById('completedMechanicRating').value = data.mechanic_rating;
                    document.getElementById('completedServiceType').value = data.service_type;
                    document.getElementById('completedVehicleInfo').value = data.vehicle_info;
                    document.getElementById('completedServiceDate').value = data.service_date;
                    document.getElementById('completedSpecialties').value = data.specialties;
                    
                    // Open modal
                    openRatingModal();
                })
                .catch(err => {
                    console.error('Error fetching booking details:', err);
                    alert('Error loading service details. Please try again.');
                });
        } else {
            // Option 2: Redirect to history page or dedicated rating page
            window.location.href = `rate_service.php?booking_id=${bookingId}`;
        }
    }
    </script>

<?php
}
?>