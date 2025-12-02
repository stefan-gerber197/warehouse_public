<?php 
/*                               *\
 * MANDATORY PERMISSION SETTINGS *
 * page_permissions roles:       *
 * 1: Admin                      *
 * 2: Manager                    *
 * 3: Employee                   *
 * These 2 lines must be present *
 * at the start of every file    *
\* for now.                      */

$page_permissions = [1,2]; #Allow only logged out users 
include('page_access.php');

    #Get Organization's team members
    $new_connection = Sql::connect();


    if (isset($_POST['user_id'])) {
        //Updates Role ID
        $result = $new_connection->query("UPDATE warehouse_users SET role_id = (?) WHERE user_id = (?);","ii", $_POST['role_id'], $_POST['user_id']);
        
    }
enfore_permissions($page_permissions);
    $result = $new_connection->query("SELECT user_id, username, user_firstname, user_lastname, email, role_id FROM warehouse_users LEFT JOIN warehouse_organizations ON warehouse_users.organization_id=warehouse_organizations.organization_id WHERE warehouse_users.organization_id = (?);","i", $_SESSION['user_data']['organization_id']);



?>
<!DOCTYPE html>
<html lang="en">
<head>
<head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Manage Team</title>
        <?php include("head.php");?>
    </head>
    <style>
       

    </style>
</head>
<body>
    <?php include('sidebar.php'); ?>
    <h1>Manage Your Team</h1>
<div class = "profiles">
    <?php
// while ($row = $result->fetch_assoc()) {
//     echo '<div class = "user-profile"><p>Name: '.$row['user_lastname'].', '.$row['user_firstname'].'</p><p>Username: '.$row['username'].'</p><p>Email: '.$row['email'].'</p><form method = "post"><input type = "hidden" name = "user_id" value = "'.$row['user_id'].'"><button value = "4" name = "role_id" class = "'.($row['role_id'] == 4?'selected':'').'">Unverified</button><button value = "3" name = "role_id" class = "'.($row['role_id'] == 3?'selected':'').'">Employee</button><button value = "2" name = "role_id" class = "'.($row['role_id'] == 2?'selected':'').'">Manager</button><button value = "1" name = "role_id" class = "'.($row['role_id'] == 1?'selected':'').'">Admin</button></form></div>';
// }
//--------------------------
while ($row = $result->fetch_assoc()) {
    echo '
    <div style="
        max-width: 420px;
        margin: 30px auto;
        padding: 25px;
        border-radius: 20px;
        background: rgba(255, 255, 255, 0.75);
        backdrop-filter: blur(12px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.15);
        font-family: system-ui, sans-serif;
        color: #1e293b;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    " 
    onmouseover="this.style.transform=\'scale(1.02)\';this.style.boxShadow=\'0 12px 36px rgba(0,0,0,0.25)\'"
    onmouseout="this.style.transform=\'scale(1.0)\';this.style.boxShadow=\'0 8px 24px rgba(0,0,0,0.15)\'"
    >

        <!-- Solid Dark Blue Accent -->
        <div style="
            position: absolute;
            top: 0;
            left: 0;
            height: 8px;
            width: 100%;
            background: #1e3a8a;
            border-top-left-radius: 20px;
            border-top-right-radius: 20px;
        "></div>

        <!-- Avatar -->
        <div style="text-align: center; margin-top: 15px;">
            <div style="
                height: 80px;
                width: 80px;
                margin: auto;
                background: #c7d2fe;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 2rem;
                font-weight: bold;
                color: #1e3a8a;
            ">
                '.strtoupper(substr($row['user_firstname'], 0, 1)).'
            </div>
        </div>

        <!-- Info -->
        <h2 style="text-align: center; margin: 15px 0 5px; font-size: 1.5rem;">'.$row['user_firstname'].' '.$row['user_lastname'].'</h2>
        <p style="text-align: center; margin: 4px 0; color: #475569;"><strong>@'.$row['username'].'</strong></p>
        <p style="text-align: center; margin: 4px 0; color: #64748b;">'.$row['email'].'</p>

        <!-- Roles -->
        <form method="post" style="margin-top: 20px; display: flex; flex-wrap: wrap; gap: 10px; justify-content: center;">
            <input type="hidden" name="user_id" value="'.$row['user_id'].'">';

    $roles = [
        4 => 'Unverified',
        3 => 'Employee',
        2 => 'Manager',
        1 => 'Admin'
    ];

    foreach ($roles as $id => $label) {
        $isSelected = ($row['role_id'] == $id);
        echo '
            <button '.($row['user_id'] == $_SESSION['user_data']['user_id']?'class = "self_edit"':'').' type="submit" name="role_id" value="'.$id.'" style="
                padding: 8px 16px;
                border-radius: 999px;
                border: 2px solid '.($isSelected ? '#1e3a8a' : 'transparent').';
                background-color: '.($isSelected ? '#1e3a8a' : '#f1f5f9').';
                color: '.($isSelected ? '#fff' : '#1e293b').';
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s ease;
            ">'.$label.'</button>';
    }

    echo '
        </form>
    </div>
    ';
}
?>
</div>
<script>
    /* Warn user when editing their own permission level */
    document.querySelectorAll('.self_edit').forEach( (element) => {
        element.addEventListener("click", (event) => {
            if (!confirm("Are you sure you want to change your own access level?")) {
                event.preventDefault();
            }
        });

    });
    </script>
</body>
</html>
