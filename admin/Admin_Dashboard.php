<?php
 include "../settings/core.php";
 include "../functions/dashboard_fxn.php";
 check_login();
// redirect standard users from admin page
 $getRole = checkRole();
    if ($getRole != 1 && $getRole != 2)
    {
        header('Location:../view/user_dashboard_view.php');
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Admin Dashboard </title>
    <link rel="stylesheet" type="text/css" href="../css/admin_dashboard.css">
</head>
<body>
    <!-- Admin sidebar with menu -->
    <div class="sidebar">
        <ul class="menu">
            <li class="current">
                <a href="../admin/admin_dashboard.php">
                    <ion-icon name="home"></ion-icon>
                    <span> Dashboard </span>
                </a>                    
            </li>

            <li>
                <a href="../admin/manage_chores.php">
                    <ion-icon name="calendar"></ion-icon>
                    <span> Manage Chores </span>
                </a>                    
            </li>

            <li>
                <a href="../admin/chore_control_view.php">
                    <ion-icon name="duplicate"></ion-icon>
                    <span> Add Chores </span>
                </a>                    
            </li>

            <li>
                <a href="../admin/assign_chore_view.php">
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

        <!-- Chore Statistics cards (in progress, complete, incomplete) -->
        <div class="main_container">

            <div class="main_title">
                <h1> Chore Statistics </h1>
            </div>

            <div class="main_cards">
                <div class="chores_card">
                    <div class="card_inner">
                        <p class="main_text" id="all_chores_card"> All Chores </p>
                        <a href="../view/user_manage_chores_view.php" class="icons">
                            <box-icon name='spreadsheet' color='#246dec'></box-icon>
                        </a>
                    </div>
                    <!-- <span class="chore_count"> 6 </span> -->
                    <?php
                        displayAll();
                    ?>
                </div>

                <div class="chores_card">
                    <div class="card_inner">
                        <p class="main_text" id="progress_chores_card"> In progress </p>
                        <a href="../view/user_manage_chores_view.php" class="icons">
                            <box-icon name='user-minus' color='#f8a71a'></box-icon>
                        </a>
                    </div>
                    <!-- <span class="chore_count"> 6 </span> -->
                    <?php
                        displayInprogress();
                    ?>
                </div>

                <div class="chores_card">
                    <div class="card_inner">
                        <p class="main_text" id="incomplete_chores_card"> Incomplete </p>
                        <a href="../view/user_manage_chores_view.php" class="icons">
                            <box-icon name='user-x' color='#cc3c43'></box-icon>
                        </a>
                    </div>
                    <!-- <span class="chore_count"> 6 </span> -->
                    <?php
                        displayIncomplete();
                    ?>
                </div>

                <div class="chores_card">
                    <div class="card_inner">
                        <p class="main_text" id="complete_chores_card"> Complete </p>
                        <a href="../view/user_manage_chores_view.php" class="icons">
                            <box-icon name='user-check' color='#367952'></box-icon>
                        </a>
                    </div>
                    <!-- <span class="chore_count"> 6 </span> -->
                    <?php
                        displayComplete();
                    ?>
                </div>
            </div>
        </div>

        <div class="list_container">
            <div class="list_title">
                <h2> Recently Assigned Chores </h2>
                <a href="#"> View Assigned Chores </a>
            </div>
            <div class="main_list">
                <div class="list_item">
                        <?php
                            displayRecent();
                        ?>
                </div>
            </div>
        </div>

    </div>
    
</body>
<!-- connect to ion icons -->
<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
<!-- connect to the javascript -->
<script src="../js/Admin_Dashboard.js">
   
</script>
</html>