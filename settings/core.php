<?php

// function to start session
function startSession($session_variable_name)
{
    
    if (session_start() == PHP_SESSION_NONE)
    {
        session_start();
    }

    if (!isset($_SESSION[$session_variable_name]))
    {
        header("Location: ../login/login.php");
        die();
    }

}

startSession('user-id');



?>