<?php
    include "../settings/connections.php";
    include "../functions/chore_fxn.php";
    if (isset($_POST['submit']))
    {
        $chore = mysqli_real_escape_string($CON, $_POST['chorename']);
        $chore_sql = "INSERT INTO Chores(chorename) VALUES ($chore)";

        if (mysqli_query($CON, $chore_sql))
        {
            header('Location: ../admin/chore_control_view.php');
        } else 
        {
            // error message
            echo mysqli_error($CON);
        }
    };

?>