<?php

include("includes/config.php");
include("includes/functions.php");
include("includes/auth.php");


$user_id = $_SESSION['user_id'];


// Total Habits

$total_query = mysqli_query($conn,
"SELECT COUNT(*) AS total 
FROM habits 
WHERE user_id='$user_id'");

$total_data = mysqli_fetch_assoc($total_query);

$total_habits = $total_data['total'];



// Completed Habits

$completed_query = mysqli_query($conn,
"SELECT COUNT(*) AS completed 
FROM habits 
WHERE user_id='$user_id' 
AND status='Completed'");


$completed_data = mysqli_fetch_assoc($completed_query);

$completed = $completed_data['completed'];




// Pending Habits

$pending_query = mysqli_query($conn,
"SELECT COUNT(*) AS pending 
FROM habits 
WHERE user_id='$user_id' 
AND status='Pending'");


$pending_data = mysqli_fetch_assoc($pending_query);

$pending = $pending_data['pending'];




// Eco Score

$score_query = mysqli_query($conn,
"SELECT SUM(eco_points) AS score 
FROM habits 
WHERE user_id='$user_id' 
AND status='Completed'");


$score_data = mysqli_fetch_assoc($score_query);

$score = $score_data['score'] ?? 0;



// Eco Level

$level = eco_level($score);



// Progress

if($total_habits > 0)
{
    $progress = ($completed/$total_habits)*100;
}
else
{
    $progress = 0;
}




// Tips

$tips = [

"Save electricity by switching off unused devices.",

"Carry reusable bags to reduce plastic waste.",

"Plant more trees for a greener planet.",

"Save water during daily activities.",

"Use public transport whenever possible."

];


$random_tip = $tips[array_rand($tips)];



include("includes/header.php");

include("includes/sidebar.php");


?>


<div class="dashboard-content">



<h1 class="text-center">

🌱 Welcome 
<?php echo $_SESSION['user_name']; ?>

</h1>



<p class="text-center">

Track your green journey and improve your eco habits.

</p>





<!-- Dashboard Cards -->


<div class="dashboard">



<div class="stat-card green">

<h2>
🌍 <?php echo $score; ?>
</h2>

<p>
Eco Score
</p>

</div>





<div class="stat-card blue">

<h2>
📋 <?php echo $total_habits; ?>
</h2>

<p>
Total Habits
</p>

</div>





<div class="stat-card purple">

<h2>
✅ <?php echo $completed; ?>
</h2>

<p>
Completed
</p>

</div>





<div class="stat-card orange">

<h2>
⏳ <?php echo $pending; ?>
</h2>

<p>
Pending
</p>

</div>



</div>







<!-- Level Card -->


<div class="card text-center">


<h2>
🏆 Eco Level
</h2>


<div class="level champion">

<?php echo $level; ?>

</div>


</div>







<!-- Progress -->


<div class="card">


<h2>
📈 Habit Progress
</h2>


<div class="progress">


<div class="progress-bar"

style="width:<?php echo $progress; ?>%">


<?php echo round($progress); ?>%


</div>


</div>


</div>








<!-- Tip -->


<div class="tip-card">


<h3>
💡 Today's Green Tip
</h3>


<p>

<?php echo $random_tip; ?>

</p>


</div>









<!-- Actions -->


<h2 class="text-center mt-30">

Quick Actions

</h2>




<div class="action-grid">



<a href="add_habit.php" class="action-card">

<h2>
➕
</h2>

<h3>
Add Habit
</h3>

</a>





<a href="view_habits.php" class="action-card">

<h2>
🌿
</h2>

<h3>
My Habits
</h3>

</a>





<a href="profile.php" class="action-card">

<h2>
👤
</h2>

<h3>
Profile
</h3>

</a>





<a href="logout.php" class="action-card">

<h2>
🚪
</h2>

<h3>
Logout
</h3>

</a>



</div>




</div>



<?php

include("includes/footer.php");

?>