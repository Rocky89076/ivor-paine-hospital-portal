<?php
// security_check.php — Admin Access Middleware
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Forcefully redirect to login if the user is not an admin.
 * This snippet is designed to be included at the top of admin-only pages.
 */
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    // If they are a patient, they might accidentally hit an admin link
    // so we redirect them to their portal, otherwise to login.
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'patient') {
        header('Location: patient_portal.php');
    } else {
        header('Location: login.php?msg=unauthorized');
    }
    exit();
}
?>
