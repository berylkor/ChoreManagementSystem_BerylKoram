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
                <a href="../admin/assign_chores_view.php">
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
        <div class="card_boxes">
            <h3 class="title"> Chore statistics </h3>
            <div class="cards" id="inprogress_card">
                <div class="inprogress_card">
                    <div class="in">
                        <span class="icon1">
                            <ion-icon name="timer"></ion-icon>
                        </span>
                    </div>
                    <div class="in_text">
                        In Progress
                    </div>
                    <span class="number">
                        5
                    </span>
                </div>  
            </div>

            <div class="cards" id="complete_card">
                <div class="complete_card">
                    <div class="in">
                        <span class="icon2">
                            <ion-icon name="checkmark-done-circle"></ion-icon>
                        </span>
                    </div>
                    <div class="in_text">
                        Complete
                    </div>
                    <span class="number">
                        6
                    </span>
                </div>  
            </div>

            <div class="cards" id="incomplete_card">
                <div class="incomplete_card">
                    <div class="in">
                        <span class="icon2">
                            <ion-icon name="close-circle"></ion-icon>
                        </span>
                    </div>
                    <div class="in_text">
                        In Complete
                    </div>
                    <span class="number">
                        8
                    </span>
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