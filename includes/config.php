<?php
// ======================================
// Eco Footprint & Habit Tracker
// Database Connection
// ======================================

$host = "localhost";
$username = "root";
$password = "";
$database = "eco_tracker_db";

// Create Connection
$conn = mysqli_connect($host, $username, $password, $database);

// Check Connection
if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

// Set Character Encoding
mysqli_set_charset($conn, "utf8");
?>