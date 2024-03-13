<?php
    include ('../functions/select_role_fxn.php');  
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Sign up Page </title>
    <link rel="stylesheet" href="../css/register.css"> 
</head>

<body>
    <!-- Website Name -->
    <header class="header">
        <h1> Chore Master </h1>   
    </header>

    <!-- Sign up Form -->
    <section class="content">    
        <h2> Register </h2>  
        <!-- <form action="../actions/register_user_action.php" method="POST" onsubmit="return validateForm()" id="Register"> -->
        <form onclick="return validateForm()" id="Register"> 
        <!-- First Name Entry -->
            <div class="inputs">
                <label for="fname"> First Name </label>
                <input type="text" id="fname" name="fname" placeholder="Enter your First Name" pattern="[a-zA-Z]+([ '-][a-zA-Z]+)*" required>
            </div>
            
            <!-- Last Name Entry -->
            <div class="inputs">
                <label for="lname"> Last Name </label>
                <input type="text" id="lname" name="lname" placeholder="Enter your Last Name" pattern="[a-zA-Z]+([ '-][a-zA-Z]+)*" required>
            </div>

            <!-- Email Entry -->
            <div class="inputs">
                <label for="email"> Email Address </label>
                <input type="email" id="email" name="email" placeholder="Enter your email address" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$" required>
            </div>

            
            <div class="columns">
                <!-- Date of Birth entry -->
                <div class="inputs">
                    <label for="birthday"> Date of Birth </label>
                    <input type="date" id="birthday" name="birthday" placeholder="DD/MM/YYYY" min="01/01/1900" max="01/02/2024" required>
                </div>
                <!-- Phone Number entry -->
                <div class="inputs">
                    <label for="pnumber"> Phone Number </label>
                    <input type="tel" id="pnumber" name="pnumber" placeholder="Enter your phone number" pattern="[0-9]{10}">
                </div>
            </div>

            <div class="second_columns">
                <!-- Gender Entry -->
                <div class="genders">
                    <h4> Gender </h4>
                    <div class="radio_options">
                        <div class="gender">
                            <input type="radio" id="mgender" name="gender" value="0" checked>
                            <label for="mgender"> Male </label>                        
                        </div>
                        <div class="gender">
                            <input type="radio" id="ggender" name="gender" value="1">
                            <label for="mgender"> Female </label>                        
                        </div>
                    </div>
                </div>

                <!-- Family Role entry -->
                <div class="fam_role">
                    <label for="role"> Family Role </label>
                    <select id="role" name="role"> 
                        <option value="0"> Select role </option>
                        <?php
                            // function to dynamically create the dropdown
                            createDropDown($familyInfo);  
                        ?>
                    </select>
                </div>
            </div>
            
            <div class="inputs">
                <label for="password"> Create password </label>
                <input type="password" id="password" name="password" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" placeholder="Enter your password">
            </div>

            <div class="inputs">
                <label for="spassword"> Confirm password </label>
                <input type="password" id="spassword" name="spassword" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" placeholder="Re-enter your password">
            </div>

            <div class="inputs exclude">
                <input type="button" id="register" name="register" value="Sign Up">
            </div>
            <!-- Link to Login page -->
            <div class="login">
                <p> 
                    Already have an account?
                    <a href="../login/login_view.php"> Login now </a>
                </p>
            </div>   
        </form>
    </section>
    
</body>

<script src="../js/register.js"></script>

</html>