<?php
    include "../settings/core.php";
    include "../actions/get_a_chore_action.php";
    check_login();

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
        echo $end;
        $edit_choreid = get_a_chore($end);
        echo $edit_choreid;
        //  $delete_chore_sql = "DELETE FROM Chores WHERE cid = '$end' ";
        //  $delete_chore_sql = mysqli_query($CON, $delete_chore_sql);

    }




?>