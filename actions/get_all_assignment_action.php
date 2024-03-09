<?php
    include "../settings/connections.php";
    
    function getAllAssigns()
    {
        global $CON;
        $assigns = "SELECT * FROM assignment";
        $assigns_sql = mysqli_query($CON, $assigns);

        if ($assigns_sql)
        {
            if (mysqli_num_rows($assigns_sql) > 0)
            {
                $assigns_info = mysqli_fetch_all($assigns_sql, MYSQLI_ASSOC);
                return $assigns_info;
            }
        }
    }

    function getInProgress()
    {
        global $CON;
        $currrentDate = date('Y-m-d');   

        $inprogress = "SELECT * FROM assignment WHERE sid = 2 AND date_due > '$currrentDate'";
        $inprogress_sql = mysqli_query($CON, $inprogress);

        if($inprogress_sql)
        {
            if (mysqli_num_rows($inprogress_sql) > 0)
            {
                $inprogress_info = mysqli_fetch_all($inprogress_sql, MYSQLI_ASSOC);
                return $inprogress_info;

            }
        }
    }

    function getInComplete()
    {
        global $CON;
        $currrentDate = date('Y-m-d');   

        $incomplete = "SELECT * FROM assignment WHERE sid = 4 AND date_due > '$currrentDate'";
        $incomplete_sql = mysqli_query($CON, $incomplete);

        if($incomplete_sql)
        {
            if (mysqli_num_rows($incomplete_sql) > 0)
            {
                $incomplete_info = mysqli_fetch_all($incomplete_sql, MYSQLI_ASSOC);
                return $incomplete_info;

            }
        }
    }

    function getComplete()
    {
        global $CON;
        $currrentDate = date('Y-m-d');   

        $complete = "SELECT * FROM assignment WHERE sid = 3";
        $complete_sql = mysqli_query($CON, $complete);

        if($complete_sql)
        {
            if (mysqli_num_rows($complete_sql) > 0)
            {
                $complete_info = mysqli_fetch_all($complete_sql, MYSQLI_ASSOC);
                return $complete_info;
            }
        }
    }

    function getRecent()
    {
        global $CON;
    
        $recent = "SELECT * FROM assignment WHERE sid = 2 ORDER BY date_assign DESC LIMIT 3";
        $recent_sql = mysqli_query($CON, $recent);

        if($recent_sql)
        {
            if (mysqli_num_rows($recent_sql) > 0)
            {
                $recent_info = mysqli_fetch_all($recent_sql, MYSQLI_ASSOC);
                return $recent_info;
            }
        }
    }

?>