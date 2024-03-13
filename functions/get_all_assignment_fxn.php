<?php

    include "../settings/connections.php";
    // include "../settings/core.php";
    include "../actions/get_all_assignment_action.php";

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
                echo "<option value=".$row['pid'].">".$row['fname']. "</option>";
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

    $assignment = getAllAssigns();
    $getUser = checkRole();

    function createAssignTable() 
    {
        global $CON, $assignment, $getUser;
        
        if (!is_null($assignment)) 
        {
            foreach ($assignment as $row) 
            {
                $chore = $row['cid'];
                $assigner = $row['who_assigned'];
                $status = $row['sid'];

                // Write sql statements
                $chorevalue_sql = "SELECT chorename FROM chores WHERE cid = '$chore'";
                $assignervalue_sql = "SELECT fname, lname FROM people WHERE pid = '$assigner'";
                $statusvalue_sql = "SELECT sname FROM status WHERE sid = '$status'";

                // Execute sql queries for retrieving values
                $select_chorevalue = mysqli_query($CON, $chorevalue_sql);
                $select_assignervalue = mysqli_query($CON, $assignervalue_sql);
                $select_statusvalue = mysqli_query($CON, $statusvalue_sql);
                
                // Fetch results of sql queries
                $chorename = mysqli_fetch_assoc($select_chorevalue)["chorename"];
                $assignernames = mysqli_fetch_assoc($select_assignervalue);
                $fname = $assignernames["fname"];
                $lname = $assignernames["lname"];
                $statusvalue = mysqli_fetch_assoc($select_statusvalue)["sname"];
                
                echo "<tr> <td>".$chorename. "</td> <td>". $fname. " ".$lname. "</td> <td>".$row["date_assign"]."</td> <td>".$row["date_due"]."</td> <td>".$statusvalue."</td> <td>"; 
                if ($getUser != 2)
                {
                    
                    echo "<a id='trash_icon' href='../actions/delete_assignment_action.php?key=".$row["assignmentid"]."'>
                        <svg xmlns='http://www.w3.org/2000/svg' class='ionicon' viewBox='0 0 512 512' width='20' height='20'>
                            <path d='M296 64h-80a7.91 7.91 0 00-8 8v24h96V72a7.91 7.91 0 00-8-8z' fill='none'/>
                            <path d='M432 96h-96V72a40 40 0 00-40-40h-80a40 40 0 00-40 40v24H80a16 16 0 000 32h17l19 304.92c1.42 26.85 22 47.08 48 47.08h184c26.13 0 46.3-19.78 48-47l19-305h17a16 16 0 000-32zM192.57 416H192a16 16 0 01-16-15.43l-8-224a16 16 0 1132-1.14l8 224A16 16 0 01192.57 416zM272 400a16 16 0 01-32 0V176a16 16 0 0132 0zm32-304h-96V72a7.91 7.91 0 018-8h80a7.91 7.91 0 018 8zm32 304.57A16 16 0 01320 416h-.58A16 16 0 01304 399.43l8-224a16 16 0 1132 1.14z' fill='red' stroke='white'/>
                        </svg>
                    </a> /";
                }
                echo
                    "<span id='check_icon'>
                        <svg xmlns='http://www.w3.org/2000/svg' class='ionicon' viewBox='0 0 512 512' width='20' height='20'>
                            <path d='M112.91 128A191.85 191.85 0 0064 254c-1.18 106.35 85.65 193.8 192 194 106.2.2 192-85.83 192-192 0-104.54-83.55-189.61-187.5-192a4.36 4.36 0 00-4.5 4.37V152' fill='none' stroke='red' stroke-linecap='round' stroke-linejoin='round' stroke-width='32'/>
                            <path d='M233.38 278.63l-79-113a8.13 8.13 0 0111.32-11.32l113 79a32.5 32.5 0 01-37.25 53.26 33.21 33.21 0 01-8.07-7.94z' fill='red' stroke='red'/>
                        </svg>
                    </span> /
                    <span id='close_icon'>
                        <svg xmlns='http://www.w3.org/2000/svg' class='ionicon' viewBox='0 0 512 512' width='20' height='20'>
                            <path fill='none' stroke='green' stroke-linecap='round' stroke-linejoin='round' stroke-width='32' d='M416 128L192 384l-96-96'/>
                        </svg>
                    </span> </td> </tr>";
            }
        }

    }
?>