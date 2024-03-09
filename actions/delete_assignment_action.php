<?php
    include "../settings/connections.php";

    if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS']==='on')
    {  
        header("Location: ../admin/assign_chore_view.php");
    }   
    else
    {
        // collect the requested url
        $url_assignmentid = $_SERVER['REQUEST_URI'];
        // collect the last part of the url
        basename($url_assignmentid);
        // split the url 
        $parts = explode('=', $url_assignmentid);
        // collect whatever comes after the '=' in the url
        $end = end($parts);
        echo $end;

        $delete_assign_sql = "DELETE FROM assignment WHERE assignmentid='$end'";
        $delete_assign_sql = mysqli_query($CON, $delete_assign_sql);

        if ($delete_assign_sql)
        {
           header("Location:../admin/assign_chore_view.php");
        }
        else
        {
            mysqli_error($CON);
        }
    }

?>