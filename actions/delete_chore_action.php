<?php
    include "../actions/get_all_chores_action.php";
    include "../settings/connections.php";

    // check if there is a GET URL 
    if (isset($_SERVER['HTTP']) && $_SERVER['HTTP']==='on')
    {  
        header("Location: ../admin/chore_control_view.php");
    }   
    else
    {
        // collect the requested url
        $url_choreid = $_SERVER['REQUEST_URI'];
        // collect the last part of the url
        basename($url_choreid);
        // split the url 
        $parts = explode('=', $url_choreid);
        // collect whatever comes after the '=' in the url
        $end = end($parts);

        $delete_chore_sql = "DELETE FROM Chores WHERE cid = '$end' ";
        $delete_chore_sql = mysqli_query($CON, $delete_chore_sql);
        // $delete_chore = mysqli_fetch_all($delete_chore_sql, MYSQLI_ASSOC);
        if ($delete_chore_sql)
        {
            header("Location: ../admin/chore_control_view.php");
        }
        else
        {
            // error message
            echo mysqli_error($CON);
        }

    }
    

?>