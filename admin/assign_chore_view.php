<?php
    include "../settings/core.php";
    include "../functions/get_all_assignment_fxn.php";
    check_login();
    // redirect standard users from admin page
    $getRole = checkRole();
    if ($getRole != 1 && $getRole !=2)
    {
        header('Location:../view/user_dashboard_view.php');
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Assign Chores </title>
    <link rel="stylesheet" type="text/css" href="../css/assign_chores.css">
</head>

<body>
    <!-- Admin Side bar with menu -->
    <div class="sidebar">
        <ul class="menu">
            <li>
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

            <li class="current">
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
                <h2> Assign Chores </h2>
            </div>
            <div class="profile">
                <h4> Beryl Koram </h4>                
            </div>
        </div>

        <!-- Table displaying assigned chores -->
        <div class="assign_table">
            <h3 class="title"> Assigning Chores </h3>
            <div class="assign_table_content">
                <table>
                    <thead>
                        <tr>
                            <th> Chore name </th>
                            <th> Assigned By </th>
                            <th> Date assigned </th>
                            <th> Due date </th>
                            <th> Status </th>
                            <th> Actions </th>
                        </tr>
                    </thead>
                    <tbody>
                        
                        <?php
                            // function to display assignment table
                            createAssignTable();
                        ?>
                        
                    </tbody>
                </table>
            </div>
            <button id="assign"> Assign Chore </button>
        </div>
        
        <!-- Form for assigning chores that appears when Assign chore button is clicked -->
        <div class="assign_form_content" id="assign_form_content">
            <div class="form_container">
                <form action="../actions/assign_a_chore_action.php" method="POST" class="assign_form" id="assign_form" name="assign_form">
                    <label for="person"> Assignee </label>
                    <select id="person" name="person"> 
                        <option value="0"> Select assignee </option>
                        <?php
                            // function to display the dropdown for the assignees
                            createPersonDropdown();
                        ?> 
                    </select>
    
                    <label for="chore"> Assign chore </label>
                    <select id="chore" name="chore"> 
                        <option value="0"> Select chore </option>
                        <?php
                            // function to display the chore dropdown
                            createChoreDropdown();
                        ?>
                    </select>
    
                    <label for="date"> Date Due </label>
                    <input type="date" id="date" name="date" placeholder="DD/MM/YYYY" min="01/01/1900" max="01/02/2024" required>
    
                    <button id="submit" name="assign_btn" class="btn" type="submit" onclick="openPopup()"> Submit </button>
                    <div class="popup" id="popup">
                            <svg xmlns="http://www.w3.org/2000/svg" class="ionicon" viewBox="0 0 512 512">
                                <path d="M448 256c0-106-86-192-192-192S64 150 64 256s86 192 192 192 192-86 192-192z" fill="#300D70" stroke="white" stroke-miterlimit="10" stroke-width="32"/>
                                <path fill="#300D70" stroke="white" stroke-linecap="round" stroke-linejoin="round" stroke-width="32" d="M368 192L256.13 320l-47.95-48M191.95 320L144 272M305.71 192l-51.55 59"/>
                            </svg>

                            <h2> Thank You!</h2>
                            <p> Your chore has been added successfully </p>
                            <button type="button" onclick="closePopup()">Ok</button>
                        </div>
                </form>
            </div>
        </div>
    </div>

</body>

<!-- Connects to the ion icons -->
<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
<script src="../js/assign_chores.js">

</script>
</html>