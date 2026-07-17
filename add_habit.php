<?php

include("includes/config.php");
include("includes/functions.php");
include("includes/auth.php");


$error = "";
$success = "";


if(isset($_POST['add_habit']))
{

    $user_id = $_SESSION['user_id'];

    $habit_name = clean_input($_POST['habit_name']);
    $category = clean_input($_POST['category']);
    $habit_date = clean_input($_POST['habit_date']);
    $status = clean_input($_POST['status']);


    // Validation

    if(empty($habit_name) || empty($category) || empty($habit_date) || empty($status))
    {
        $error = "All fields are required.";
    }

    else
    {

        // Calculate Eco Points

        $points = eco_points($category);


        $query = "
        INSERT INTO habits
        (user_id,habit_name,category,habit_date,status,eco_points)
        VALUES
        ('$user_id','$habit_name','$category','$habit_date','$status','$points')
        ";


        if(mysqli_query($conn,$query))
        {
            $success = "Habit added successfully!";
        }

        else
        {
            $error = "Failed to add habit.";
        }

    }

}


include("includes/header.php");

?>


<div class="card">


<h2 class="text-center">
🌱 Add Eco Habit
</h2>



<?php

if($success!="")
{
    echo "<div class='success'>$success</div>";
}


if($error!="")
{
    echo "<div class='error'>$error</div>";
}

?>



<form method="POST">


<div class="form-group">

<label>
Habit Name
</label>

<input type="text"
name="habit_name"
placeholder="Example: Recycled Plastic">


</div>



<div class="form-group">

<label>
Category
</label>


<select name="category">


<option value="">
Select Category
</option>


<option value="Recycling">
♻ Recycling
</option>


<option value="Water Saving">
💧 Water Saving
</option>


<option value="Energy Saving">
⚡ Energy Saving
</option>


<option value="Public Transport">
🚲 Public Transport
</option>


<option value="Plantation">
🌳 Plantation
</option>


<option value="Plastic Reduction">
🛍 Plastic Reduction
</option>


</select>


</div>




<div class="form-group">

<label>
Date
</label>


<input type="date"
name="habit_date">


</div>




<div class="form-group">

<label>
Status
</label>


<select name="status">


<option value="">
Select Status
</option>


<option value="Completed">
Completed
</option>


<option value="Pending">
Pending
</option>


</select>


</div>



<button type="submit"
name="add_habit"
class="btn btn-success">

Save Habit

</button>


<a href="view_habits.php"
class="btn btn-primary">

View Habits

</a>


</form>


</div>



<?php

include("includes/footer.php");

?>