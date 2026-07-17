<?php

include("includes/config.php");
include("includes/functions.php");
include("includes/auth.php");


$error = "";
$success = "";


if(!isset($_GET['id']))
{
    redirect("view_habits.php");
}


$id = clean_input($_GET['id']);

$user_id = $_SESSION['user_id'];



// Fetch Habit Details

$query = "
SELECT * FROM habits
WHERE id='$id' AND user_id='$user_id'
";


$result = mysqli_query($conn,$query);


if(mysqli_num_rows($result)==0)
{
    $error = "Habit not found.";
}

else
{
    $habit = mysqli_fetch_assoc($result);
}



// Update Habit

if(isset($_POST['update_habit']))
{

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

        $points = eco_points($category);



        $update = "
        UPDATE habits SET

        habit_name='$habit_name',
        category='$category',
        habit_date='$habit_date',
        status='$status',
        eco_points='$points'

        WHERE id='$id'
        AND user_id='$user_id'
        ";



        if(mysqli_query($conn,$update))
        {

            $success = "Habit updated successfully!";


            // Refresh data

            $habit['habit_name']=$habit_name;
            $habit['category']=$category;
            $habit['habit_date']=$habit_date;
            $habit['status']=$status;

        }

        else
        {

            $error = "Update failed.";

        }

    }

}


include("includes/header.php");

?>


<div class="card">


<h2 class="text-center">
✏️ Edit Eco Habit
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
value="<?php echo $habit['habit_name'] ?? ''; ?>">

</div>




<div class="form-group">

<label>
Category
</label>


<select name="category">


<option value="Recycling"
<?php if(($habit['category']??'')=="Recycling") echo "selected"; ?>>
♻ Recycling
</option>


<option value="Water Saving"
<?php if(($habit['category']??'')=="Water Saving") echo "selected"; ?>>
💧 Water Saving
</option>


<option value="Energy Saving"
<?php if(($habit['category']??'')=="Energy Saving") echo "selected"; ?>>
⚡ Energy Saving
</option>


<option value="Public Transport"
<?php if(($habit['category']??'')=="Public Transport") echo "selected"; ?>>
🚲 Public Transport
</option>


<option value="Plantation"
<?php if(($habit['category']??'')=="Plantation") echo "selected"; ?>>
🌳 Plantation
</option>


<option value="Plastic Reduction"
<?php if(($habit['category']??'')=="Plastic Reduction") echo "selected"; ?>>
🛍 Plastic Reduction
</option>


</select>

</div>




<div class="form-group">

<label>
Date
</label>


<input type="date"
name="habit_date"
value="<?php echo $habit['habit_date'] ?? ''; ?>">

</div>




<div class="form-group">

<label>
Status
</label>


<select name="status">


<option value="Completed"
<?php if(($habit['status']??'')=="Completed") echo "selected"; ?>>
Completed
</option>


<option value="Pending"
<?php if(($habit['status']??'')=="Pending") echo "selected"; ?>>
Pending
</option>


</select>


</div>




<button type="submit"
name="update_habit"
class="btn btn-success">

Update Habit

</button>



<a href="view_habits.php"
class="btn btn-primary">

Back

</a>


</form>


</div>



<?php

include("includes/footer.php");

?>