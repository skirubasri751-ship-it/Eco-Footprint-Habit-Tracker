<?php
// ======================================
// Eco Footprint & Habit Tracker
// Authentication Check
// ======================================

// Start Session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check Login
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = "Please login to continue.";
    header("Location: login.php");
    exit();
}
?>