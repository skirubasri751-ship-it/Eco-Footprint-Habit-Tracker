<?php

// Start session if not already started

if(session_status() == PHP_SESSION_NONE)
{
    session_start();
}

?>


<aside class="sidebar">


    <!-- Logo Section -->

    <div class="brand">


        <div class="logo-circle">
            🌱
        </div>


        <h2>
            EcoTrack
        </h2>


        <p>
            Green Lifestyle
        </p>


    </div>




    <!-- User Profile Mini Card -->


    <div class="profile-mini">


        <div class="avatar">

            <?php

            echo strtoupper(
                substr(
                    $_SESSION['user_name'] ?? "U",
                    0,
                    1
                )
            );

            ?>

        </div>



        <div class="profile-text">


            <h4>

            <?php

            echo $_SESSION['user_name'] ?? "User";

            ?>

            </h4>


            <span>
                🌍 Eco Explorer
            </span>


        </div>


    </div>





    <!-- Sidebar Menu -->


    <ul class="side-menu">


        <li>

            <a href="dashboard.php">

                <span>
                    🏠
                </span>

                <span>
                    Dashboard
                </span>

            </a>

        </li>




        <li>

            <a href="add_habit.php">

                <span>
                    ➕
                </span>

                <span>
                    Add Habit
                </span>

            </a>

        </li>





        <li>

            <a href="view_habits.php">

                <span>
                    🌿
                </span>

                <span>
                    My Habits
                </span>

            </a>

        </li>





        <li>

            <a href="profile.php">

                <span>
                    👤
                </span>

                <span>
                    Profile
                </span>

            </a>

        </li>





        <li>

            <a href="logout.php">

                <span>
                    🚪
                </span>

                <span>
                    Logout
                </span>

            </a>

        </li>



    </ul>


    <div class="eco-card">


        <h3>
            🌎 Green Tip
        </h3>


        <p>
            Small habits create a big impact.
        </p>


    </div>



</aside>