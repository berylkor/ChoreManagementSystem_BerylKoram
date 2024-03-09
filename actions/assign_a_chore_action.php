<?php
    session_start();
    include "../settings/connections.php";

    if(isset($_POST['assign_btn']))
    {
        $assignee = mysqli_real_escape_string($CON, $_POST['person']);
        $chore = mysqli_real_escape_string($CON, $_POST['chore']);
        $date = mysqli_real_escape_string($CON, $_POST['date']);
        $user = $_SESSION['user_id'];
        $currrentDate = date('Y-m-d');   
        
        $assign_sql = "INSERT INTO assignment(cid, sid, date_assign, date_due, who_assigned) VALUES ('$chore', 1, '$currrentDate', '$date', '$user')";

        if (mysqli_query($CON, $assign_sql))
        {
            header('Location: ../admin/assign_chore_view.php');
        }
        else
        {
            echo mysqli_error($CON);
        }
    }


?>