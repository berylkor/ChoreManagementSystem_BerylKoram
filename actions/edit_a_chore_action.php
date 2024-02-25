<?php
    include "../settings/connections.php";

    if (isset($_POST['submit']))
    {
        //  collect the chore name from the form
        $choreName = mysqli_real_escape_string($CON, $_POST['chore']);
        // collect the chore ID from the form
        $choreID = mysqli_real_escape_string($CON, $_POST['id']);
        // SQL statement
        $chore_update = "UPDATE chores SET chorename = '$choreName' WHERE cid = '$choreID' ";

        if (mysqli_query($CON, $chore_update))
        {
            // redirect to the login page
            header ('Location: ../admin/chore_control_view.php');
        } else
        {
            // error message
            echo mysqli_error($CON);
        }
    }

?>