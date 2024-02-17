<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Admin Chores Management </title>
    <link rel="stylesheet" type="text/css" href="../css/Admin_Chores.css">
</head>
<body>
    <div class="sidebar">
        <!-- Admin Side bar with menu -->
        <ul class="menu">
            <li>
                <a href="../admin/Admin_Dashboard.php">
                    <ion-icon name="home"></ion-icon>
                    <span> Dashboard </span>
                </a>                    
            </li>

            <li class="current">
                <a href="../admin/Admin_Chores.php">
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
                <a href="../admin/Admin_Assign_Chores.php">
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
                <h2> Manage Chores </h2>
            </div>
            <div class="profile">
                <h4> Beryl Koram </h4>                
            </div>
        </div>

        <!-- In progress chores table -->
        <div class="progress_chore_table">
            <h3 class="title"> In Progress Chore List </h3>
            <div class="progress_chore_content">
                <table>
                    <thead>
                        <tr>
                            <th> Chore Name </th>
                            <th> Assigned by </th>
                            <th> Date Assigned </th>
                            <th> Status </th>
                            <th> Actions </th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td> Chore 1</td>
                            <td> Mother(admin) </td>
                            <td> 11-04-2024 </td>
                            <td> In Progress </td>
                            <td> <ion-icon name="checkmark"></ion-icon> </td>
                        </tr>
                        <tr>
                            <td> Chore 2</td>
                            <td> Mother(admin) </td>
                            <td> 12-04-2024 </td>
                            <td> In Progress </td>
                            <td> <ion-icon name="checkmark"></ion-icon> </td>
                        </tr>

                        <tr>
                            <td> Chore 3</td>
                            <td> Mother(admin) </td>
                            <td> 13-04-2024 </td>
                            <td> In Progress </td>
                            <td> <ion-icon name="checkmark"></ion-icon> </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Completed chores table -->
        <div class="complete_chore_table">
            <h3 class="title"> Completed Chore List </h3>
            <div class="complete_chore_content">
                <table>
                    <thead>
                        <tr>
                            <th> Chore Name </th>
                            <th> Assigned by </th>
                            <th> Date Assigned </th>
                            <th> Status </th>
                            <th> Actions </th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td> Chore 1</td>
                            <td> Father(admin) </td>
                            <td> 11-04-2024 </td>
                            <td> Completed </td>
                            <td> <ion-icon name="checkmark"></ion-icon> </td>
                        </tr>

                        <tr>
                            <td> Chore 2</td>
                            <td> Father(admin) </td>
                            <td> 12-04-2024 </td>
                            <td> Completed </td>
                            <td> <ion-icon name="checkmark"></ion-icon> </td>
                        </tr>

                        <tr>
                            <td> Chore 3</td>
                            <td> Father(admin) </td>
                            <td> 13-04-2024 </td>
                            <td> Completed </td>
                            <td> <ion-icon name="checkmark"></ion-icon> </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
</body>
<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</html>