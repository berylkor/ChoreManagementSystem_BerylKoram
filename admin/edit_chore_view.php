<?php
    include "../settings/core.php";
    include "../actions/get_a_chore_action.php";
    check_login();
    // redirect standard users from admin page
    $getRole = checkRole();
    if ($getRole != 1 && $getRole !=2)
    {
        header('Location:../view/user_dashboard_view.php');
    }

    if (isset($_SERVER['HTTP']) && $_SERVER['HTTP']==='on')
    {  
        header("Location: ../admin/chore_control_view.php");
    }   
    else
    {
        // collect the requested url
        $url_choreid = $_SERVER['REQUEST_URI'];
        // collect the last part of the url
        basename($url_choreid);
        // split the url 
        $parts = explode('=', $url_choreid);
        // collect what comes after the '=' in the url
        $end = end($parts);
        // echo $end;
        $edit_choreid = get_a_chore($end);
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Edit Chore </title>
    <link rel="stylesheet" href="../css/edit_chore.css">
</head>
<body>
<div class="edit_form_content" id="edit_form_content">
            <div class="form_container">
                <form action="../actions/edit_a_chore_action.php" method="POST" class="add_form" id="edit_form" name="edit_form" onsubmit="return validateForm()">
                    <div class="chore_input">
                        <label> Edit Chore </label>
                        <input type="hidden" name="id" value="<?php echo $edit_choreid['cid']?>">
                        <input type="text" class="chore" id="chore" name="chore" placeholder="Enter new chore name" pattern="[a-zA-Z]+(['\- ][a-zA-Z]+)*" value="<?php echo $edit_choreid['chorename']?>" required>
                    </div>
                    <div class="chore_button">
                        <!-- submission button -->
                        <button type="submit" id="submit" name="submit" class="btn" onclick="openPopup()"> Submit </button>
                        <!-- submission popup -->
                        <div class="popup" id="popup">
                            <!--  checkmark icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="ionicon" viewBox="0 0 512 512">
                                <path d="M448 256c0-106-86-192-192-192S64 150 64 256s86 192 192 192 192-86 192-192z" fill="#300D70" stroke="white" stroke-miterlimit="10" stroke-width="32"/>
                                <path fill="#300D70" stroke="white" stroke-linecap="round" stroke-linejoin="round" stroke-width="32" d="M368 192L256.13 320l-47.95-48M191.95 320L144 272M305.71 192l-51.55 59"/>
                            </svg>
                            <h2> Thank You!</h2>
                            <p> Your chore has been edited successfully </p>
                            <button type="button" class="btn" onclick="closePopup()">Ok</button>
                        </div>
                    </div> 
                </form>
            </div>
    
</body>
<script src="../js/edit_chore.js"></script>
</html>