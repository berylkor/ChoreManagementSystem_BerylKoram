<?php
// start session
session_start();
if (isset($_SESSION['user_not_found'] ))
{
    // error message if the user data does much what is in the database
    echo '<script> alert("User not found") </script>';

}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link rel="stylesheet" type="text/css" href="../css/login.css"> 
</head>
<body>
    <section>
        <!-- Website Name -->
        <div class="info">
            <div>
                <h1> Chore Master </h1>
            </div>
        </div>

        <!-- Login Form -->
        <div class="login-container">
            <form action="../actions/login_user_action.php" method="POST" onsubmit="return validateForm()" id="login">
                <h2> Login </h2>
                <div class="inputs">
                    <span class="icons">
                        <ion-icon name="mail-outline"></ion-icon>
                    </span>
                    <input type="text" id="email" name="email" placeholder="Enter your email" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$" required>
                </div>

                <div class="inputs">
                    <span class="icons">
                        <ion-icon name="lock-closed-outline"></ion-icon>
                    </span>
                    <input type="password" id="password" name="password" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" placeholder="Enter your password" required>
                </div>

                <div class="remember">
                    <label for="check"> <input type="checkbox" id="check"> Remember me </label>
                    <a href="#"> Forgot password? </a>
                </div>
                
                <input type="submit" value="Login" id="submit" name="submit">

                <!-- link to Sign up page -->
                <div class="register">
                    <p> 
                        Don't have an account?
                        <a href="../login/register_view.php"> Register now </a>
                    </p>
                </div>
            </form>
        </div>
    </section>
</body>

<!-- Script for connecting ion icons -->
<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
 
<script src="../js/login_view.js">
</script>

</html>
