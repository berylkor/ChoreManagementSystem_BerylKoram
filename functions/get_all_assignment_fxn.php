<?php

    include "../settings/connections.php";

    // select fields from the people table
    $select_people = "SELECT pid, fname FROM people";
    $select_people_sql = mysqli_query($CON, $select_people);

    if ($select_people_sql)
    {
        // fetch the data from the people query
        $select_people_sql = mysqli_fetch_all($select_people_sql, MYSQLI_ASSOC);
    }
    else
    {
        // display error message
        echo mysqli_error($CON);
    }
   
    function createPersonDropdown()
    {
        global $select_people_sql;
        if (gettype($select_people_sql) != "NULL")
        {
            foreach ($select_people_sql as $row)
            {
                echo "<option value=".$row['pid'].">".$row['fname']."</option>";
            }
        }
    }


    // select fields from the chores table
    $select_chore = "SELECT cid, chorename FROM chores";
    $select_chore_sql = mysqli_query($CON, $select_chore);


    if ($select_chore_sql)
    {
        // fetch the data from the chore query
        $select_chore_sql = mysqli_fetch_all($select_chore_sql, MYSQLI_ASSOC);
    }
    else
    {
        // display error message
        echo mysqli_error($CON);
    }

    function createChoreDropdown()
    {
        global $select_chore_sql;
        if (gettype($select_chore_sql) != "NULL")
        {
            foreach ($select_chore_sql as $row)
            {
                echo "<option value=".$row['cid'].">".$row['chorename']."</option>";
            }
        }
    }

?>