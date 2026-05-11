<?php
// header.php — Unified Layout Header
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'Database.php';
$db = new Database();

// Helper function to set active class
function isActive($page) {
    return basename($_SERVER['PHP_SELF']) == $page ? 'active' : '';
}

$userRole = $_SESSION['role'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ivor Paine Memorial Hospital — Admin Terminal</title>
    
    <!-- Theme Script to prevent FOUC -->
    <script>
        const savedTheme = localStorage.getItem('theme') || 'light';
        document.documentElement.setAttribute('data-theme', savedTheme);
    </script>
    
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="styles.css">
</head>
<body>

    <!-- Sidebar Navigation -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <!-- ECG Heartbeat Branding Logo -->
            <div class="sidebar-logo ecg-logo">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 58" width="42" height="38" class="ecg-heart-svg">
                    <!-- Heart shape -->
                    <path class="heart-shape" d="M32 54 C32 54, 4 34, 4 18 C4 8, 12 2, 20 2 C26 2, 30 6, 32 10 C34 6, 38 2, 44 2 C52 2, 60 8, 60 18 C60 34, 32 54, 32 54Z" fill="#c0392b" />
                    <!-- ECG lifeline passing through the heart -->
                    <polyline class="ecg-line" points="0,30 16,30 20,30 23,14 26,42 29,22 32,30 36,30 39,24 41,34 43,30 48,30 64,30" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </div>
            <div class="sidebar-brand">
                Ivor Paine 
                <span>Memorial Hospital</span>
            </div>
        </div>
        
        <nav class="sidebar-nav">
            <?php if ($userRole === 'admin'): ?>
                <a href="index.php" class="nav-link <?php echo isActive('index.php'); ?>">
                    <i class="fa-solid fa-gauge-high"></i> Dashboard
                </a>
                <a href="manage_wards.php" class="nav-link <?php echo isActive('manage_wards.php') || isActive('edit_ward.php') || isActive('add_ward.php') ? 'active' : ''; ?>">
                    <i class="fa-solid fa-bed-pulse"></i> Manage Wards
                </a>
                <a href="explorer.php" class="nav-link <?php echo isActive('explorer.php'); ?>">
                    <i class="fa-solid fa-database"></i> DB Explorer
                </a>
                <a href="query1.php" class="nav-link <?php echo isActive('query1.php'); ?>">
                    <i class="fa-solid fa-file-medical"></i> Query Reports
                </a>
            <?php elseif ($userRole === 'patient'): ?>
                <a href="patient_portal.php" class="nav-link <?php echo isActive('patient_portal.php'); ?>">
                    <i class="fa-solid fa-user-shield"></i> My Health Portal
                </a>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['account_id'])): ?>
                <div style="margin-top: 2rem; padding: 0 1rem;">
                    <a href="logout.php" class="btn" style="width: 100%; background: rgba(255,255,255,0.1); color: white; justify-content: center; font-size: 0.8rem;">
                        <i class="fa-solid fa-right-from-bracket"></i> Sign Out
                    </a>
                </div>
            <?php else: ?>
                <a href="login.php" class="nav-link <?php echo isActive('login.php'); ?>">
                    <i class="fa-solid fa-right-to-bracket"></i> Login
                </a>
            <?php endif; ?>
        </nav>
        
        <div style="padding: 1.5rem; border-top: 1px solid rgba(255,255,255,0.1); font-size: 0.7rem; opacity: 0.5;">
            v2.0 Premium Admin Terminal
        </div>
        
        <!-- Theme Toggle -->
        <div style="padding: 1rem 1.5rem; border-top: 1px solid rgba(255,255,255,0.1); text-align: center;">
            <button id="themeToggle" class="btn" style="background: rgba(255,255,255,0.1); color: white; width: 100%; justify-content: center; font-size: 0.85rem;" data-tooltip="Toggle Dark/Light Mode">
                <i class="fa-solid fa-moon"></i> <span id="themeToggleText">Dark Mode</span>
            </button>
        </div>
    </aside>

    <!-- Main Content Wrapper -->
    <div class="main-wrapper page-enter">

