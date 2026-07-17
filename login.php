<?php

include("includes/config.php");
include("includes/functions.php");

$error = "";


if(isset($_POST['login']))
{

    $email = clean_input($_POST['email']);
    $password = clean_input($_POST['password']);


    // Validation

    if(empty($email) || empty($password))
    {
        $error = "Email and Password are required.";
    }

    else
    {

        // Check User

        $query = "
        SELECT * FROM users 
        WHERE email='$email'
        ";


        $result = mysqli_query($conn,$query);


        if(mysqli_num_rows($result) == 1)
        {

            $user = mysqli_fetch_assoc($result);


            // Verify Password

            if(password_verify($password,$user['password']))
            {

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];


                set_success("Login successful! Welcome ".$user['name']);


                redirect("dashboard.php");

            }

            else
            {
                $error = "Invalid password.";
            }

        }

        else
        {
            $error = "Account not found.";
        }

    }

}


include("includes/header.php");

?>


<div class="card">


<h2 class="text-center">
🔐 Login to Eco Tracker
</h2>


<?php

if($error!="")
{
    echo "<div class='error'>$error</div>";
}

?>


<form method="POST">


<div class="form-group">

<label>Email</label>

<input type="email"
name="email"
placeholder="Enter your email">

</div>



<div class="form-group">

<label>Password</label>

<input type="password"
name="password"
placeholder="Enter password">

</div>



<button type="submit"
name="login"
class="btn btn-primary">

Login

</button>



<a href="register.php"
class="btn btn-success">

Create Account

</a>


</form>


</div>


<?php

include("includes/footer.php");

?>