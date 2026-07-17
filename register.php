<?php

include("includes/config.php");
include("includes/functions.php");

$message = "";
$error = "";

if(isset($_POST['register']))
{

    $name = clean_input($_POST['name']);
    $email = clean_input($_POST['email']);
    $password = clean_input($_POST['password']);
    $confirm_password = clean_input($_POST['confirm_password']);


    // Validation

    if(empty($name) || empty($email) || empty($password) || empty($confirm_password))
    {
        $error = "All fields are required.";
    }

    elseif(!filter_var($email, FILTER_VALIDATE_EMAIL))
    {
        $error = "Enter a valid email address.";
    }

    elseif(strlen($password) < 6)
    {
        $error = "Password must contain minimum 6 characters.";
    }

    elseif($password != $confirm_password)
    {
        $error = "Password and confirm password do not match.";
    }

    else
    {

        // Check Email Exists

        $check = mysqli_query($conn,
        "SELECT * FROM users WHERE email='$email'");


        if(mysqli_num_rows($check) > 0)
        {
            $error = "Email already registered.";
        }

        else
        {

            // Password Encryption

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);


            // Insert User

            $query = "
            INSERT INTO users
            (name,email,password)
            VALUES
            ('$name','$email','$hashed_password')
            ";


            if(mysqli_query($conn,$query))
            {
                $message = "Registration successful. Please login.";

            }
            else
            {
                $error = "Registration failed. Try again.";
            }

        }

    }

}

include("includes/header.php");

?>


<div class="card">

<h2 class="text-center">
🌱 Create Eco Tracker Account
</h2>


<?php

if($message!="")
{
    echo "<div class='success'>$message</div>";
}


if($error!="")
{
    echo "<div class='error'>$error</div>";
}

?>


<form method="POST">


<div class="form-group">

<label>Name</label>

<input type="text" 
name="name"
placeholder="Enter your name">

</div>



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
placeholder="Create password">

</div>



<div class="form-group">

<label>Confirm Password</label>

<input type="password"
name="confirm_password"
placeholder="Confirm password">

</div>



<button type="submit"
name="register"
class="btn btn-success">

Register

</button>


<a href="login.php"
class="btn btn-primary">

Login

</a>


</form>


</div>


<?php

include("includes/footer.php");

?>