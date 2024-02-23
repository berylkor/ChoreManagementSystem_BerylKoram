<?php

function get_a_chore($chore_id)
{
    include "../settings/connections.php";
    $chore = "SELECT cid, chorename FROM Chores WHERE cid = '$chore_id'";
    $chore_sql = mysqli_query($CON, $chore);

    if ($chore_sql)
    {
        if (mysqli_num_rows($chore_sql) > 0)
        {
            $chore_info = mysqli_fetch_all($chore_sql, MYSQLI_ASSOC);
            return $chore_info;
        }
    }
}
?>