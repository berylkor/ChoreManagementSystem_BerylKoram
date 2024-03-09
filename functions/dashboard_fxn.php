<?php
include "../actions/get_all_assignment_action.php";
include "../settings/connections.php";

$all_statistics = getAllAssigns();
$inprogress_statistics = getInProgress();
$complete_statistics = getComplete();
$incomplete_statistics = getInComplete();
$recent_statistics = getRecent();

function displayAll()
{
    global $all_statistics;
    $countAll = 0;
    if (gettype($all_statistics) != "NULL")
    {
        foreach ($all_statistics as $row)
        {
            global $countAll;
            $countAll++;
        }
        echo "<span class='chore_count'>".$countAll."</span>";
    }
}

function displayInprogress()
{
    global $inprogress_statistics;
    $countInprogress = 0;
    if (gettype($inprogress_statistics) !="NULL")
    {
        foreach ($inprogress_statistics as $row)
        {
            global $countInprogress;
            $countInprogress++;
        }
        echo "<span class='chore_count'>".$countInprogress."</span>";
    } 
    else 
    {
        echo  "<span class='chore_count'> 0 </span>"; 
    }
}

function displayIncomplete()
{
    global $incomplete_statistics;
    $countIncomplete = 0;
    if (gettype($incomplete_statistics) !="NULL")
    {
        foreach ($incomplete_statistics as $row)
        {
            global $countIncomplete;
            $countIncomplete++;
        }
        echo "<span class='chore_count'>".$countIncomplete."</span>";

    } else 
    {
        echo  "<span class='chore_count'> 0 </span>"; 
    }
}

function displayComplete()
{
    global $complete_statistics;
    $countComplete = 0;
    if (gettype($complete_statistics) !="NULL")
    {
        foreach ($complete_statistics as $row)
        {
            global $countComplete;
            $countComplete++;
        }
        echo "<span class='chore_count'>".$countComplete."</span>";

    } else 
    {
        echo  "<span class='chore_count'> 0 </span>"; 
    }
}

function displayRecent()
{
    global $CON, $recent_statistics;
    if (gettype($recent_statistics) !="NULL")
    {
        foreach ($recent_statistics as $row)
        {
            $chore = $row['cid'];
            $assigner = $row['who_assigned'];

            $chorevalue_sql = "SELECT chorename FROM chores WHERE cid = '$chore'";
            $assignervalue_sql = "SELECT fname, lname FROM people WHERE pid = '$assigner'";

            $select_chorevalue = mysqli_query($CON, $chorevalue_sql);
            $select_assignervalue = mysqli_query($CON, $assignervalue_sql);

            $chorename = mysqli_fetch_assoc($select_chorevalue)["chorename"];
            $assignernames = mysqli_fetch_assoc($select_assignervalue);
            $fname = $assignernames["fname"];
            $lname = $assignernames["lname"];

            echo "<div class='inner_list'> <h2>".$chorename."</h2> 
                 <div class='list_content'> <div class='assigner_info'> <ion-icon name='person'></ion-icon> <h3>".
                 $fname. " ". $lname. "</h3> </div> <span> <ion-icon name='today-outline'></ion-icon> <p> Date Assigned:".
                 $row["date_assign"]."</p> </span> <span> <ion-icon name='calendar-outline'></ion-icon> <p> Date Due:". 
                 $row["date_due"]. "</p> </span> <div> <a href='#'> Chore details </a> </div> </div> </div>";
        }
        

    }

}

?>