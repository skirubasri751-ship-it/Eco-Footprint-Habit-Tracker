<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Eco Footprint & Habit Tracker</title>

    <link rel="stylesheet" href="css/style.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

</head>

<body>

<header>

    <div class="logo">
        🌿 Eco Tracker
    </div>

    <nav>

        <ul>

            <li><a href="index.php">Home</a></li>

            <?php if(isset($_SESSION['user_id'])) { ?>

                <li><a href="dashboard.php">Dashboard</a></li>

                <li><a href="add_habit.php">Add Habit</a></li>

                <li><a href="view_habits.php">View Habits</a></li>

                <li><a href="profile.php">Profile</a></li>

                <li><a href="logout.php">Logout</a></li>

            <?php } else { ?>

                <li><a href="register.php">Register</a></li>

                <li><a href="login.php">Login</a></li>

            <?php } ?>

        </ul>

    </nav>

</header>

<div class="container">