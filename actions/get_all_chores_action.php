"<?php
    // session_start();

function get_chores()
{
    include "../settings/connections.php";

    $getChores = "SELECT cid, chorename FROM Chores";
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