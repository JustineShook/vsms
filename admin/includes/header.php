<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: ../login.php');
    exit;
}
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MSS Admin Panel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<div class="layout">
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="brand-icon"><i class="fa-solid fa-wrench"></i></div>
            <div class="brand-text">
                <span class="brand-name">MSS</span>
                <span class="brand-sub">Admin Panel</span>
            </div>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-group">
                <span class="nav-label">Overview</span>
                <a href="dashboard.php" class="nav-item <?= $current_page === 'dashboard.php' ? 'active' : '' ?>">
                    <i class="fa-solid fa-gauge-high"></i>
                    <span>Dashboard</span>
                </a>
            </div>

            <div class="nav-group">
                <span class="nav-label">Management</span>
                <a href="customers.php" class="nav-item <?= $current_page === 'customers.php' ? 'active' : '' ?>">
                    <i class="fa-solid fa-users"></i>
                    <span>Customers</span>
                </a>
                <a href="mechanics.php" class="nav-item <?= $current_page === 'mechanics.php' ? 'active' : '' ?>">
                    <i class="fa-solid fa-screwdriver-wrench"></i>
                    <span>Mechanics</span>
                </a>
                <a href="bookings.php" class="nav-item <?= $current_page === 'bookings.php' ? 'active' : '' ?>">
                    <i class="fa-solid fa-calendar-check"></i>
                    <span>Bookings</span>
                </a>
                <a href="emergency.php" class="nav-item <?= $current_page === 'emergency.php' ? 'active' : '' ?>">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span>Emergency Requests</span>
                </a>
            </div>

            <div class="nav-group">
                <span class="nav-label">Reports</span>
                <a href="ratings.php" class="nav-item <?= $current_page === 'ratings.php' ? 'active' : '' ?>">
                    <i class="fa-solid fa-star"></i>
                    <span>Ratings & Reviews</span>
                </a>
                <a href="vehicles.php" class="nav-item <?= $current_page === 'vehicles.php' ? 'active' : '' ?>">
                    <i class="fa-solid fa-car"></i>
                    <span>Vehicles</span>
                </a>
                <a href="notifications.php" class="nav-item <?= $current_page === 'notifications.php' ? 'active' : '' ?>">
                    <i class="fa-solid fa-bell"></i>
                    <span>Notifications</span>
                </a>
            </div>
        </nav>

        <div class="sidebar-footer">
            <a href="logout.php" class="logout-btn">
                <i class="fa-solid fa-right-from-bracket"></i>
                <span>Logout</span>
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="main-wrapper">
        <header class="topbar">
            <button class="toggle-btn" id="toggleSidebar">
                <i class="fa-solid fa-bars"></i>
            </button>
            <div class="topbar-title"><?= ucfirst(str_replace('.php', '', $current_page)) ?></div>
            <div class="topbar-right">
                <div class="admin-badge">
                    <i class="fa-solid fa-shield-halved"></i>
                    <span>Administrator</span>
                </div>
            </div>
        </header>
        <main class="content">