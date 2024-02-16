<?php

// set variables
$SERVER = "localhost";
$USERNAME = "root";
$PASSWORD = "";
$DATABASE = "chore_mgt";

// use the variable to start a connection to the database
$CON = mysqli_connect($SERVER,$USERNAME, $PASSWORD, $DATABASE, 4406);

// check if the connection worked
if (mysqli_connect_errno())
{
    // error message if it did not succeed
    die ("Connection error: " . mysqli_connect_errno());
};


?>