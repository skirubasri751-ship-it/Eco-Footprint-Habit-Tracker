<?php

include("includes/config.php");
include("includes/functions.php");
include("includes/auth.php");


$user_id = $_SESSION['user_id'];


// Search and Filter

$search = "";

$status_filter = "";


if(isset($_GET['search']))
{
    $search = clean_input($_GET['search']);
}


if(isset($_GET['status']))
{
    $status_filter = clean_input($_GET['status']);
}



$query = "
SELECT * FROM habits
WHERE user_id='$user_id'
";



if(!empty($search))
{
    $query .= " AND habit_name LIKE '%$search%'";
}


if(!empty($status_filter))
{
    $query .= " AND status='$status_filter'";
}



$query .= " ORDER BY habit_date DESC";


$result = mysqli_query($conn,$query);



include("includes/header.php");

?>


<div class="card">


<h2 class="text-center">
📋 My Eco Habits
</h2>



<form method="GET" class="search-box">


<input type="text"
name="search"
placeholder="Search habit..."
value="<?php echo $search; ?>">



<select name="status">


<option value="">
All Status
</option>


<option value="Completed"
<?php if($status_filter=="Completed") echo "selected"; ?>>
Completed
</option>


<option value="Pending"
<?php if($status_filter=="Pending") echo "selected"; ?>>
Pending
</option>


</select>



<button class="btn btn-primary">

Search

</button>


</form>





<table>


<tr>

<th>
Habit
</th>

<th>
Category
</th>

<th>
Date
</th>

<th>
Status
</th>

<th>
Points
</th>

<th>
Action
</th>

</tr>



<?php


if(mysqli_num_rows($result)>0)
{


while($row=mysqli_fetch_assoc($result))

{


?>

<tr>


<td>
<?php echo $row['habit_name']; ?>
</td>


<td>

<span class="badge">

<?php echo $row['category']; ?>

</span>

</td>


<td>
<?php echo $row['habit_date']; ?>
</td>


<td>


<?php

if($row['status']=="Completed")
{

echo "<span class='completed'>Completed</span>";

}

else
{

echo "<span class='pending'>Pending</span>";

}

?>


</td>



<td>
🌱 <?php echo $row['eco_points']; ?>
</td>



<td>


<a href="edit_habit.php?id=<?php echo $row['id']; ?>"
class="btn btn-warning">

Edit

</a>



<a href="delete_habit.php?id=<?php echo $row['id']; ?>"
class="btn btn-danger"
onclick="return confirm('Delete this habit?');">

Delete

</a>


</td>


</tr>


<?php

}

}

else

{

?>

<tr>

<td colspan="6" class="text-center">

No habits found.

</td>

</tr>


<?php

}

?>


</table>


</div>



<?php

include("includes/footer.php");

?>