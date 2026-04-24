    <?php
    // includes/header.php
    if (session_status() === PHP_SESSION_NONE) session_start();

    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
        header("Location: ../../auth/login.php");
        exit;
    }

    if (!isset($conn)) require_once __DIR__ . '/../../config/db.php';

    $user_id = (int) $_SESSION['user_id'];

    // Fetch customer
    $stmt = $conn->prepare("
        SELECT c.id, c.full_name, c.profile_photo, c.phone, c.address, u.email
        FROM customers c JOIN users u ON u.id = c.user_id
        WHERE c.user_id = ?
    ");
    $stmt->execute([$user_id]);
    $customer = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$customer) die("Customer record not found.");

    $customer_id = (int) $customer['id'];

    // Profile photo URL helper
    function custPhotoUrl(?string $path): ?string {
        if (!$path) return null;
        $path   = ltrim(str_replace('\\', '/', $path), '/');
        $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']);
        if (preg_match('#^(/.*?/customer)/#', $script, $m)) {
            $base = preg_replace('#/customer$#', '', $m[1]);
        } else {
            $base = '/VSMS';
        }
        return $base . '/' . $path;
    }

    $photo_url = custPhotoUrl($customer['profile_photo']);

    // Initials
    function custInitials(string $name): string {
        $w = explode(' ', trim($name));
        return count($w) >= 2
            ? strtoupper(substr($w[0],0,1).substr($w[count($w)-1],0,1))
            : strtoupper(substr($name,0,2));
    }

    $initials = custInitials($customer['full_name']);

    // Unread notifications
    $n = $conn->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0");
    $n->execute([$user_id]);
    $unread = (int) $n->fetchColumn();

    // Active bookings count
    $ab = $conn->prepare("SELECT COUNT(*) FROM service_bookings WHERE customer_id = ? AND status IN ('pending','accepted','on_the_way','arrived','in_progress')");
    $ab->execute([$customer_id]);
    $active_count = (int) $ab->fetchColumn();

    $current = basename($_SERVER['PHP_SELF']);
    $in_pages = str_contains($_SERVER['PHP_SELF'], '/pages/');
    $base     = $in_pages ? '../' : '';
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>My Dashboard — VSMS</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <link rel="stylesheet" href="<?= $base ?>css/dashboard.css">
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    </head>
    <body>
    <div class="layout">

    <!-- ══ SIDEBAR ══════════════════════════════ -->
    <aside class="sidebar">
            <a href="<?= $base ?>pages/profile.php" class="sidebar-avatar" style="margin-top:.5rem;">
                <?php if ($photo_url): ?>
                    <img src="<?= htmlspecialchars($photo_url) ?>" alt="avatar">
                <?php else: ?>
                    <?= $initials ?>
                <?php endif; ?>
            </a>

        <nav class="sidebar-nav">
            <a href="<?= $base ?>index.php"
            class="nav-icon <?= $current === 'index.php' ? 'active' : '' ?>">
                <i class="fas fa-home"></i>
                <span class="nav-tooltip">Dashboard</span>
            </a>

            <!-- Nearby Shops -->
            <button class="icon-btn" id="nearbyShopsBtn" onclick="openNearbyShops(event)" title="Nearby Shops">
                <i class="fas fa-store" id="nearbyShopsIcon"></i>
            </button>

            <a href="<?= $base ?>pages/bookings.php"
            class="nav-icon <?= $current === 'bookings.php' ? 'active' : '' ?>">
                <i class="fas fa-calendar-check"></i>
                <?php if ($active_count > 0): ?><span class="nav-dot"></span><?php endif; ?>
                <span class="nav-tooltip">My Bookings</span>
            </a>

            <a href="<?= $base ?>pages/vehicles.php"
            class="nav-icon <?= $current === 'vehicles.php' ? 'active' : '' ?>">
                <i class="fas fa-car"></i>
                <span class="nav-tooltip">My Vehicles</span>
            </a>

            <a href="<?= $base ?>pages/history.php"
            class="nav-icon <?= $current === 'history.php' ? 'active' : '' ?>">
                <i class="fas fa-history"></i>
                <span class="nav-tooltip">Service History</span>
            </a>

            <a href="<?= $base ?>pages/mechanics.php"
            class="nav-icon <?= $current === 'mechanics.php' ? 'active' : '' ?>">
                <i class="fas fa-tools"></i>
                <span class="nav-tooltip">Find Mechanics</span>
            </a>

                    


        </nav>

        <div class="sidebar-bottom">
            <a href="<?= $base ?>pages/profile.php"
            class="nav-icon <?= $current === 'profile.php' ? 'active' : '' ?>"
            style="margin-bottom:.5rem;">
                <i class="fas fa-cog"></i>
                <span class="nav-tooltip">Settings</span>
            </a>

            <a href="../auth/logout.php" class="nav-icon" title="Sign out">
                <i class="fas fa-sign-out-alt"></i>
                <span class="nav-tooltip">Sign Out</span>
            </a>

            
        </div>
    </aside>

    <!-- ══ TOPBAR ════════════════════════════════ -->
    <header class="topbar">
        <div>
            <div class="topbar-greeting">
                <span><?= htmlspecialchars(explode(' ', $customer['full_name'])[0]) ?></span> 
            </div>
            <div class="topbar-date"><?= date('l, F j, Y') ?></div>
        </div>

        <div class="topbar-right">
            <!-- Book Service button -->
            <button class="btn btn-teal btn-sm" id="openBookServiceBtn">
                <i class="fas fa-plus-circle"></i> Book Service
            </button>

            <!-- Emergency button -->
            <button class="btn btn-red btn-sm" id="openEmergencyBtn">
                <i class="fas fa-ambulance"></i> Emergency
            </button>
            
            <a href="<?= str_contains($_SERVER['PHP_SELF'], '/pages/') ? 'messages.php' : 'pages/messages.php' ?>"
                class="nav-link <?= $current_page === 'messages.php' ? 'active' : '' ?>">
                 <i class="fas fa-comments"></i> Messages
            </a>


            <!-- Notifications -->
            <div class="notif-wrap">
                <button class="icon-btn" id="notifBtn">
                    <i class="fas fa-bell"></i>
                    <?php if ($unread > 0): ?>
                        <span class="badge-dot" id="notifBadge"><?= $unread ?></span>
                    <?php endif; ?>
                </button>

                <div class="notif-panel" id="notifPanel">
                    <div class="notif-panel-head">
                        <h4>Notifications</h4>
                        <button class="notif-mark" id="markAllRead">Mark all read</button>
                    </div>
                    <div class="notif-scroll" id="notifList">
                        <div class="notif-empty">Loading…</div>
                    </div>
                </div>
            </div>
        </div>
    </header>