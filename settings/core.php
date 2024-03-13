<?php
// function to start session
session_start();

// function to check if the user is logged in
function check_login()
{
   
    if (!isset($_SESSION['user_id']))
    {
        header("Location: ../login/login_view.php");
        die();
    } 
}

function checkRole()
{
    if (isset($_SESSION['role_id']))
    {
        $roleID = $_SESSION['role_id'];
        return $roleID;
    }
}


?>