<?php
// includes/header.php — Mechanic Dashboard
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'mechanic') {
    header("Location: ../../auth/login.php");
    exit;
}

if (!isset($conn)) {
    require_once __DIR__ . '/../../config/db.php';
}

$user_id = (int) $_SESSION['user_id'];

// Fetch mechanic info
$stmt = $conn->prepare("
    SELECT m.id, m.full_name, m.profile_photo, m.workshop_name,
           m.experience_years, m.availability, m.verified,
           m.phone, m.latitude, m.longitude,
           u.email
    FROM mechanics m
    JOIN users u ON u.id = m.user_id
    WHERE m.user_id = ?
");
$stmt->execute([$user_id]);
$mechanic = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$mechanic) {
    die("Mechanic profile not found.");
}

$mechanic_id = (int) $mechanic['id'];

// Unread notification count
$n = $conn->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0");
$n->execute([$user_id]);
$unread_notif = (int) $n->fetchColumn();

// Pending booking requests count
$p = $conn->prepare("SELECT COUNT(*) FROM service_bookings WHERE mechanic_id = ? AND status = 'pending'");
$p->execute([$mechanic_id]);
$pending_count = (int) $p->fetchColumn();

// Helper: initials
function mechInitials(string $name): string {
    $words = explode(' ', trim($name));
    if (count($words) >= 2) {
        return strtoupper(substr($words[0], 0, 1) . substr($words[count($words)-1], 0, 1));
    }
    return strtoupper(substr($name, 0, 2));
}

$initials   = mechInitials($mechanic['full_name']);
$isOnline   = $mechanic['availability'] === 'online';
$isVerified = $mechanic['verified'] === 'yes';

// Determine active page for nav highlighting
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mechanic Dashboard — VSMS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= str_contains($_SERVER['PHP_SELF'], '/pages/') ? '../css/dashboard.css' : 'css/dashboard.css' ?>">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
</head>
<body>
<div class="dashboard-layout">

<!-- ══════════════════════════════════════
     SIDEBAR
══════════════════════════════════════ -->
<aside class="sidebar">
    <!-- Logo -->
    <div class="sidebar-logo">
        <div class="logo-mark">
            <div class="logo-icon">🔧</div>
            <div>
                <div class="logo-text">VSMS</div>
                <div class="logo-sub">Mechanic Hub</div>
            </div>
        </div>
    </div>

    <!-- Profile -->
    <div class="sidebar-profile">
        <div class="sidebar-avatar">
            <?php if ($mechanic['profile_photo']): ?>
               <img src="/VSMS/<?= htmlspecialchars($mechanic['profile_photo']) ?>" alt="avatar">
            <?php else: ?>
                <?= $initials ?>
            <?php endif; ?>
        </div>
        <div class="sidebar-profile-info">
            <div class="name"><?= htmlspecialchars($mechanic['full_name']) ?></div>
            <div class="availability-dot <?= $isOnline ? 'online' : '' ?>">
                <?= $isOnline ? 'Online' : 'Offline' ?>
                <?php if ($isVerified): ?>
                    &nbsp;· ✓ Verified
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Nav -->
    <nav class="sidebar-nav">
        <div class="nav-label">Main</div>

        <a href="<?= str_contains($_SERVER['PHP_SELF'], '/pages/') ? '../index.php' : 'index.php' ?>"
           class="nav-link <?= $current_page === 'index.php' ? 'active' : '' ?>">
            <i class="fas fa-home"></i> Dashboard
        </a>

        <a href="<?= str_contains($_SERVER['PHP_SELF'], '/pages/') ? 'bookings.php' : 'pages/bookings.php' ?>"
           class="nav-link <?= $current_page === 'bookings.php' ? 'active' : '' ?>">
            <i class="fas fa-calendar-check"></i> Bookings
            <?php if ($pending_count > 0): ?>
                <span class="nav-badge orange"><?= $pending_count ?></span>
            <?php endif; ?>
        </a>

        <a href="<?= str_contains($_SERVER['PHP_SELF'], '/pages/') ? 'emergency.php' : 'pages/emergency.php' ?>"
           class="nav-link <?= $current_page === 'emergency.php' ? 'active' : '' ?>">
            <i class="fas fa-ambulance"></i> Emergency
        </a>

        <a href="<?= str_contains($_SERVER['PHP_SELF'], '/pages/') ? 'earnings.php' : 'pages/earnings.php' ?>"
           class="nav-link <?= $current_page === 'earnings.php' ? 'active' : '' ?>">
            <i class="fas fa-wallet"></i> Earnings
        </a>

        <div class="nav-label">Account</div>

        <a href="<?= str_contains($_SERVER['PHP_SELF'], '/pages/') ? 'profile.php' : 'pages/profile.php' ?>"
           class="nav-link <?= $current_page === 'profile.php' ? 'active' : '' ?>">
            <i class="fas fa-user-circle"></i> My Profile
        </a>

        <a href="<?= str_contains($_SERVER['PHP_SELF'], '/pages/') ? 'reviews.php' : 'pages/reviews.php' ?>"
           class="nav-link <?= $current_page === 'reviews.php' ? 'active' : '' ?>">
            <i class="fas fa-star"></i> Reviews
        </a>
    </nav>

    <div class="sidebar-bottom">
        <a href="../auth/logout.php" class="btn-logout">
            <i class="fas fa-sign-out-alt"></i> Sign Out
        </a>
    </div>
</aside>

<!-- ══════════════════════════════════════
     MAIN
══════════════════════════════════════ -->
<div class="main">

    <!-- Top bar -->
    <div class="topbar">
        <div class="topbar-left">
            <h1 id="page-title">Dashboard</h1>
            <p id="page-sub">
                <?= date('l, F j, Y') ?>
            </p>
        </div>

        <div class="topbar-right">
            <!-- Availability toggle -->
            <button class="availability-toggle" id="availToggle"
                    data-status="<?= $mechanic['availability'] ?>"
                    data-mechanic-id="<?= $mechanic_id ?>">
                <span class="toggle-dot <?= $isOnline ? 'online' : '' ?>" id="toggleDot"></span>
                <span id="toggleLabel"><?= $isOnline ? 'Online' : 'Go Online' ?></span>
            </button>

            <a href="<?= str_contains($_SERVER['PHP_SELF'], '/pages/') ? 'messages.php' : 'pages/messages.php' ?>"
                class="nav-link <?= $current_page === 'messages.php' ? 'active' : '' ?>">
                 <i class="fas fa-comments"></i> Messages
            </a>  

            <!-- Notifications -->
            <div style="position:relative;">
                <button class="notif-btn" id="notifBtn">
                    <i class="fas fa-bell"></i>
                    <?php if ($unread_notif > 0): ?>
                        <span class="notif-count" id="notifBadge"><?= $unread_notif ?></span>
                    <?php endif; ?>
                </button>

                <div class="notif-dropdown" id="notifDropdown">
                    <div class="notif-header">
                        <h4>Notifications</h4>
                        <button class="notif-mark-all" id="markAllRead">Mark all read</button>
                    </div>
                    <div class="notif-list" id="notifList">
                        <div class="notif-empty">Loading…</div>
                    </div>
                </div>
            </div>

              
        </div>
    </div>
