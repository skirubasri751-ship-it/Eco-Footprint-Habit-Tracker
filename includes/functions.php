<?php
// ======================================
// Eco Footprint & Habit Tracker
// Common Functions
// ======================================

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Sanitize User Input
function clean_input($data)
{
    global $conn;
    return mysqli_real_escape_string($conn, trim($data));
}

// Redirect Function
function redirect($page)
{
    header("Location: $page");
    exit();
}

// Success Message
function set_success($message)
{
    $_SESSION['success'] = $message;
}

// Error Message
function set_error($message)
{
    $_SESSION['error'] = $message;
}

// Display Success Message
function display_success()
{
    if (isset($_SESSION['success'])) {
        echo "<div class='success'>" . $_SESSION['success'] . "</div>";
        unset($_SESSION['success']);
    }
}

// Display Error Message
function display_error()
{
    if (isset($_SESSION['error'])) {
        echo "<div class='error'>" . $_SESSION['error'] . "</div>";
        unset($_SESSION['error']);
    }
}

// Eco Points Based on Category
function eco_points($category)
{
    switch ($category) {
        case "Recycling":
            return 10;

        case "Water Saving":
            return 10;

        case "Energy Saving":
            return 15;

        case "Public Transport":
            return 20;

        case "Plantation":
            return 30;

        case "Plastic Reduction":
            return 15;

        default:
            return 0;
    }
}

// Eco Level
function eco_level($score)
{
    if ($score >= 301)
        return "Eco Champion 🌍";

    elseif ($score >= 151)
        return "Green Warrior 🌳";

    elseif ($score >= 51)
        return "Eco Explorer 🍃";

    else
        return "Beginner 🌱";
}
?>