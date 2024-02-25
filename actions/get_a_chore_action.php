<?php

function get_a_chore($chore_id)
{
    include "../settings/connections.php";
    // SQL statement to select fields from the chore table based on the chore id 
    $chore = "SELECT cid, chorename FROM Chores WHERE cid = '$chore_id'";
    $chore_sql = mysqli_query($CON, $chore);

    if ($chore_sql)
    {
        // check if there is a result found
        if (mysqli_num_rows($chore_sql) > 0)
        {
            // fetch the results of the query
            $chore_info = mysqli_fetch_assoc($chore_sql);
            return $chore_info;
        }
    }
}
?>