<?php
 
session_start();
include "../settings/connections.php";

if (isset($_POST['submit']))
{
    // collect email and password from the login page
    $email = mysqli_real_escape_string($CON, $_POST['email']);
    $password = mysqli_real_escape_string($CON, $_POST['password']);

    // select query to collect data if the email matches the email in the database
    $select_people_sql = "SELECT * FROM people WHERE email = '$email'";
    $select_people_sql = mysqli_query($CON, $select_people_sql);

    // fetch the data from the query
    $person = mysqli_fetch_all($select_people_sql, MYSQLI_ASSOC);

    foreach( $person as $row)
    {

        $email = $row['email'];
        $hashpasswd = $row['passwd'];
        $roleid = $row['rid'];
        $userid = $row['pid'];
        // verify the password
        $isokay = password_verify($password, $hashpasswd);

        
        if($isokay){
            // set session variables
            $_SESSION['user_id'] = $userid;
            $_SESSION['role_id'] = $roleid;

            echo $_SESSION['role_id'];
            // if statement to redirect to the appropriate dashboard
            if ($_SESSION['role_id']  == 1 || $_SESSION['role_id']  == 2)
            {

                header ('Location: ../admin/admin_dashboard.php');
                exit();
            }
            else
            {
                header ('Location: ../view/user_dashboard_view.php');
                exit();
            }

        }
        else{
            // set a session varible to indicate the user was not found
            $_SESSION['user_not_found'] = "User not found";
            // direct back to the login page
            header ('Location: ../login/login_view.php');
        }
    
    }

}
else 
{
    echo mysqli_error($CON);
}




?>