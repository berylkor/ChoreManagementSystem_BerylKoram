<?php
    include "../settings/connections.php";

    if(isset($_POST['register']))
    {
        // collect data from the form on the register page
        $firstName = mysqli_real_escape_string($CON, $_POST['fname']);
        $lastName = mysqli_real_escape_string($CON, $_POST['lname']);
        $email = mysqli_real_escape_string($CON, $_POST['email']);
        $birthday = mysqli_real_escape_string($CON, $_POST['birthday']);
        $pnumber = mysqli_real_escape_string($CON, $_POST['pnumber']);
        $gender = mysqli_real_escape_string($CON, $_POST['gender']);
        $role = mysqli_real_escape_string($CON, $_POST['role']);
        $password = mysqli_real_escape_string($CON, $_POST['password']);

        // encrpyt password to be stored in the database
        $hashpassword = password_hash($password, PASSWORD_DEFAULT);

        // insert data into the chores mgl database
        $fid = mysqli_real_escape_string($CON, $_POST['role']);
        $people_sql = "INSERT INTO people(rid, fid, fname, lname, gender, dob, tel, email, passwd) VALUES (3, '$fid','$firstName','$lastName', '$gender',  '$birthday', '$pnumber', '$email','$hashpassword')";
        

        if (mysqli_query($CON, $people_sql))
        {
            // redirect to the login page
            header ('Location: ../login/login_view.php');
        } else
        {
            // error message
            echo mysqli_error($CON);
        }
    };
?>