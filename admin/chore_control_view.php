<?php
    include "../settings/core.php";
    include "../functions/chore_fxn.php";
    check_login(); 
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Add Chores Page </title>
    <link rel="stylesheet" type="text/css" href="../css/chores_control.css">
</head>
<body>
    <!-- Admin Siderbar with menu -->
    <div class="sidebar">
        <ul class="menu">
            <li>
                <a href="../admin/Admin_Dashboard.php">
                    <ion-icon name="home"></ion-icon>
                    <span> Dashboard </span>
                </a>                    
            </li>

            <li>
                <a href="../admin/Admin_Chores.php">
                    <ion-icon name="calendar"></ion-icon>
                    <span> Manage Chores </span>
                </a>                    
            </li>

            <li class="current">
                <a href="../admin/chore_control_view.php">
                    <ion-icon name="duplicate"></ion-icon>
                    <span> Add Chores </span>
                </a>                    
            </li>

            <li>
                <a href="../admin/Achore_control_view.php">
                    <ion-icon name="document-text"></ion-icon>
                    <span> Assign Chores </span>
                </a>                    
            </li>

            <li class="setting">
                <a href="#">
                    <ion-icon name="settings-outline"></ion-icon>
                    <span> Settings </span>
                </a>                    
            </li>

            <li class="logout">
                <a href="../login/logout_view.php">
                    <ion-icon name="log-out-outline"></ion-icon>
                    <span> Log out </span>
                </a>                    
            </li>
        </ul>
    </div>

    <div class="content">
        <!-- Page header -->
        <div class="header">
            <div class="header_title">
                <span> Chore Master </span>
                <h2> Admin Dashboard</h2>
            </div>
            <div class="profile">
                <h4> Beryl Koram </h4>                
            </div>
        </div>

        <!-- Tables that displays chores after they have been added -->
        <div class="chore_table">
            <h3 class="title"> Chores Created </h3>
            <div class="chore_content">
                <table>
                    <thead>
                        <tr>
                            <!-- <th> Chore ID </th> -->
                            <th> Chore Name </th>
                            <th> Actions </th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- <tr>
                            <td> 123 </td>
                            <td> Chore 4 </td>
                            <td> <ion-icon name="create"></ion-icon> / <ion-icon name="trash"></ion-icon> </td>
                        </tr>
                        <tr>
                            <td> 124 </td>
                            <td> Chore 5 </td>
                            <td> <ion-icon name="create"></ion-icon> / <ion-icon name="trash"></ion-icon> </td>
                        </tr> -->
                        <?php
                            createAddTable($getChores);
                        ?>

                    </tbody>
                </table>
            </div>

            <button id="add"> Add Chore </button>

        </div>

        <!-- Form for adding chores -->
        <div class="add_form_content" id="add_form_content">
            <div class="form_container">
                <form action="../actions/add_chore_action.php" method="POST" class="add_form" id="add_form" name="add_form" onsubmit="return validateForm()">
                    <div class="chore_input">
                        <label> Add New Chore </label>
                        <input type="text" class="chore" id="chore" name="chore" placeholder="Enter new chore" pattern="[a-zA-Z]+(['\- ][a-zA-Z]+)*" required>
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
                            <p> Your chore has been added successfully </p>
                            <button type="button" class="btn" onclick="closePopup()">Ok</button>
                        </div>
                    </div> 
                </form>
            </div>
            
        </div>
    </div>
    
</body>

<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
<script src="../js/Add_Chores.js">
    
</script>
</html>