<?php
    include "../settings/connections.php";
    include "../functions/chore_fxn.php";

    if (isset($_POST['submit']))
    {
        // collect data from add chores form 
        $chore = mysqli_real_escape_string($CON, $_POST['chore']);

        // sql insert statement
        $chore_sql = "INSERT INTO chores(chorename) VALUE ('$chore')";

        if (mysqli_query($CON, $chore_sql))
        {
            // redirect if query worked successfully
            header('Location: ../admin/chore_control_view.php');
        } else 
        {
            // error message
            echo mysqli_error($CON);
        }
    };

?>