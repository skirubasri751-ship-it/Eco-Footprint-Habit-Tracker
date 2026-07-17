<?php

include("includes/config.php");
include("includes/functions.php");
include("includes/auth.php");


if(isset($_GET['id']))
{

    $id = clean_input($_GET['id']);

    $user_id = $_SESSION['user_id'];



    $query = "
    DELETE FROM habits 
    WHERE id='$id' 
    AND user_id='$user_id'
    ";



    if(mysqli_query($conn,$query))
    {

        set_success("Habit deleted successfully.");

    }

    else
    {

        set_error("Delete failed.");

    }


}

else
{

    set_error("Invalid habit.");

}



header("Location: view_habits.php");

exit();


?>