<?php
session_start();

// function to start session
function check_login()
{
    
    // if (session_start() == PHP_SESSION_NONE)
    // {
        // }
        
    if (!isset($_SESSION['user_id']))
    {
        header("Location: ../login/login_view.php");
        die();
    }

}



?>