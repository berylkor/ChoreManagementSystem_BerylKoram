<?php
    include "../settings/core.php";
    include "../functions/get_all_assignment_fxn.php";
    check_login();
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
                <a href="../admin/Admin_Dashboard.php">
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
                            <th> Assigned person </th>
                            <th> Date assigned </th>
                            <th> Due date </th>
                            <th> Status </th>
                            <th> Actions </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th> Chore 7 </th>
                            <th> Ama </th>
                            <th> 19-01-2024 </th> 
                            <th> 20-02-2024 </th>
                            <th> In progress </th>
                            <th> 
                                <span id="pencil_icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="ionicon" viewBox="0 0 512 512" width="20" height="20">
                                        <path d="M459.94 53.25a16.06 16.06 0 00-23.22-.56L424.35 65a8 8 0 000 11.31l11.34 11.32a8 8 0 0011.34 0l12.06-12c6.1-6.09 6.67-16.01.85-22.38zM399.34 90L218.82 270.2a9 9 0 00-2.31 3.93L208.16 299a3.91 3.91 0 004.86 4.86l24.85-8.35a9 9 0 003.93-2.31L422 112.66a9 9 0 000-12.66l-9.95-10a9 9 0 00-12.71 0z" fill="#262655" stroke="white"/>
                                        <path d="M386.34 193.66L264.45 315.79A41.08 41.08 0 01247.58 326l-25.9 8.67a35.92 35.92 0 01-44.33-44.33l8.67-25.9a41.08 41.08 0 0110.19-16.87l122.13-121.91a8 8 0 00-5.65-13.66H104a56 56 0 00-56 56v240a56 56 0 0056 56h240a56 56 0 0056-56V199.31a8 8 0 00-13.66-5.65z" fill="#262655"/>
                                    </svg>
                                </span> / 
                                <span id="check_icon">
                                <svg xmlns="http://www.w3.org/2000/svg" class="ionicon" viewBox="0 0 512 512" width="20" height="20">
                                    <path d="M112.91 128A191.85 191.85 0 0064 254c-1.18 106.35 85.65 193.8 192 194 106.2.2 192-85.83 192-192 0-104.54-83.55-189.61-187.5-192a4.36 4.36 0 00-4.5 4.37V152" fill="none" stroke="red" stroke-linecap="round" stroke-linejoin="round" stroke-width="32"/>
                                    <path d="M233.38 278.63l-79-113a8.13 8.13 0 0111.32-11.32l113 79a32.5 32.5 0 01-37.25 53.26 33.21 33.21 0 01-8.07-7.94z" fill="red" stroke="red"/>
                                </svg>
                                </span> /
                                <span id="close_icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="ionicon" viewBox="0 0 512 512" width="20" height="20">
                                        <path fill="none" stroke="green" stroke-linecap="round" stroke-linejoin="round" stroke-width="32" d="M416 128L192 384l-96-96"/>
                                    </svg>

                                </span>                                                                 
                            </th>
                        </tr>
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
                        <!-- <option value="1"> Father </option>
                        <option value="2"> Mother </option>
                        <option value="3"> Son </option>
                        <option value="4"> Daughter </option> -->
                        <?php
                            // function to display the dropdown for the assignees
                            createPersonDropdown();
                        ?> 
                    </select>
    
                    <label for="chore"> Assign chore </label>
                    <select id="person" name="person"> 
                        <option value="0"> Select chore </option>
                        <!-- <option value="1"> Chore 1 </option>
                        <option value="2"> Chore 2 </option>
                        <option value="3"> Chore 3 </option> -->
                        <?php
                            // function to display the chore dropdown
                            createChoreDropdown();
                        ?>
                    </select>
    
                    <label for="date"> Date Due </label>
                    <input type="date" id="date" name="date" placeholder="DD/MM/YYYY" min="01/01/1900" max="01/02/2024" required>
    
                    <button id="submit" name="submit" class="btn" type="submit" onclick="openPopup()"> Submit </button>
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