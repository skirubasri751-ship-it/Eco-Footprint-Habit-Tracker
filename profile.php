<?php

include("includes/config.php");
include("includes/functions.php");
include("includes/auth.php");


$user_id = $_SESSION['user_id'];

$error = "";
$success = "";



// Fetch User Data

$query = mysqli_query($conn,
"SELECT * FROM users WHERE id='$user_id'");


$user = mysqli_fetch_assoc($query);




// Update Profile

if(isset($_POST['update_profile']))
{


    $name = clean_input($_POST['name']);

    $email = clean_input($_POST['email']);

    $password = clean_input($_POST['password']);




    // Validation


    if(empty($name) || empty($email))
    {

        $error = "Name and Email are required.";

    }



    elseif(!preg_match("/^[a-zA-Z ]+$/",$name))
    {

        $error = "Name should contain only letters.";

    }



    elseif(!filter_var($email,FILTER_VALIDATE_EMAIL))
    {

        $error = "Enter a valid email.";

    }



    else
    {


        // Duplicate email check


        $check = mysqli_query($conn,

        "SELECT * FROM users

        WHERE email='$email'

        AND id!='$user_id'");



        if(mysqli_num_rows($check)>0)
        {

            $error = "Email already exists.";

        }


        else
        {



            if(!empty($password))
            {


                if(strlen($password)<6)
                {

                    $error =
                    "Password must contain minimum 6 characters.";

                }


                else
                {


                    $password =
                    password_hash($password,PASSWORD_DEFAULT);



                    $update = "

                    UPDATE users SET

                    name='$name',

                    email='$email',

                    password='$password'


                    WHERE id='$user_id'

                    ";

                }



            }

            else
            {



                $update = "

                UPDATE users SET

                name='$name',

                email='$email'


                WHERE id='$user_id'

                ";

            }





            if($error=="")
            {


                if(mysqli_query($conn,$update))
                {


                    $_SESSION['user_name']=$name;


                    $success =
                    "Profile updated successfully!";



                    $user['name']=$name;

                    $user['email']=$email;


                }

                else
                {


                    $error =
                    "Profile update failed.";

                }


            }


        }


    }


}



include("includes/header.php");

include("includes/sidebar.php");


?>



<div class="dashboard-content">



<div class="card profile-card">


<h2>
👤 My Profile
</h2>




<?php

if($success!="")
{

echo "

<div class='success'>

$success

</div>";

}



if($error!="")
{

echo "

<div class='error'>

$error

</div>";

}


?>





<form method="POST">



<div class="form-group">


<label>
Name
</label>


<input type="text"

name="name"

value="<?php echo $user['name']; ?>"

required>


</div>






<div class="form-group">


<label>
Email
</label>


<input type="email"

name="email"

value="<?php echo $user['email']; ?>"

required>


</div>






<div class="form-group">


<label>
New Password
</label>


<input type="password"

name="password"

placeholder="Leave empty to keep old password">


</div>






<button type="submit"

name="update_profile"

class="btn btn-success">


Update Profile


</button>




</form>



</div>



</div>




<?php

include("includes/footer.php");

?>