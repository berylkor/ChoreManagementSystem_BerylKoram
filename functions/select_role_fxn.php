<?php

include "../settings/connections.php";

// select fields from the family name table
$sql = "SELECT fid, fam_name FROM family_name";
$familyName = mysqli_query($CON, $sql);

if ($familyName)
{
    // fetch the data from the query
    $familyInfo = mysqli_fetch_all($familyName, MYSQLI_ASSOC);

}else{
    // display an error message
    echo "Error: ".$sql."<br>". mysqli_error($CON);
}

function createDropDown($holding)
{
    foreach ($holding as $row)
    {
        echo "<option value=".$row['fid'].">".$row['fam_name']."</option>";
    }
};

// Close connection
mysqli_close($CON);

?>