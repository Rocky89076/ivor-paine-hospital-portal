<?php
// logout.php — Terminate Session
session_start();
session_unset();
session_destroy();
// Destroy the remember_me cookie if it exists
if (isset($_COOKIE['remember_me'])) {
    setcookie('remember_me', '', time() - 3600, '/');
}


header('Location: login.php');
exit();
?>
