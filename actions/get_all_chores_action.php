<?php
    // session_start();
    include ('../settings/connections.php');
    function get_chores()
    {
        $getChores = "SELECT chorename FROM Chores";
        $getChores_sql = mysqli_query($CON, $getChores);

        if($getChores_sql)
        {
            if (mysqli_num_rows($getChores_sql) > 0)
            {
                $choresInfo = mysqli_fetch_all($getChores_sql, MYSQLI_ASSOC);
                return $choresInfo;
            }
        }
    }
    

?>