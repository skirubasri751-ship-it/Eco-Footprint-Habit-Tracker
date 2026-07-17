<?php

session_start();

include("includes/config.php");
include("includes/functions.php");

include("includes/header.php");

?>


<section class="hero">

    <h1>
        🌱 Eco Footprint & Habit Tracker
    </h1>


    <p>
        Track your daily eco-friendly habits,
        calculate your environmental impact,
        and build a sustainable lifestyle.
    </p>



    <?php

    if(isset($_SESSION['user_id']))
    {

    ?>

        <a href="dashboard.php" class="btn btn-success">
            Go To Dashboard
        </a>


    <?php

    }

    else

    {

    ?>


        <a href="register.php" class="btn btn-success">
            Start Your Green Journey
        </a>


        <a href="login.php" class="btn btn-primary">
            Login
        </a>


    <?php

    }

    ?>


</section>




<div class="card">


<h2 class="text-center">
🌍 Why Choose Eco Tracker?
</h2>



<div class="dashboard">


<div class="stat-card green">

<h2>
♻
</h2>

<p>
Track Your Habits
</p>

</div>



<div class="stat-card blue">

<h2>
📊
</h2>

<p>
Monitor Eco Score
</p>

</div>



<div class="stat-card purple">

<h2>
🏆
</h2>

<p>
Earn Green Levels
</p>

</div>



<div class="stat-card orange">

<h2>
🌱
</h2>

<p>
Create Sustainable Life
</p>

</div>


</div>


</div>





<div class="tip-card">


<h3>
💡 Daily Eco Tips
</h3>


<p>

🌿 Switch off unused lights and fans.

<br>

♻ Reuse and recycle materials.

<br>

💧 Save water during daily activities.

<br>

🌳 Plant trees for a greener planet.

</p>


</div>





<div class="card">


<h2>
About Eco Footprint Tracker
</h2>


<p>

Eco Footprint & Habit Tracker is a smart web application
that helps users record their environmental activities,
track eco-friendly habits, calculate eco points,
and improve their contribution towards a sustainable future.

</p>


</div>





<div class="card text-center">


<h2>
🚀 Start Your Green Journey Today!
</h2>


<p>
Small habits create a big impact.
</p>



<?php

if(!isset($_SESSION['user_id']))

{

?>

<a href="register.php" class="btn btn-success">
Create Account
</a>


<?php

}

?>


</div>




<?php

include("includes/footer.php");

?>