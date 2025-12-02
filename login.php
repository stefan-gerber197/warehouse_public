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

$page_permissions = [NULL]; #Allow only logged out users 
include('page_access.php');


function get_organizations() {
    # Function to get a list of organizations as html form options
    $new_connection = Sql::connect();
    $result = $new_connection->query("SELECT * FROM warehouse_organizations");
    $buffer = "";
    while ($row = $result->fetch_assoc()) {
        $buffer .= '<option value = "'.$row['organization_id'].'">'.$row['organization_name'].'</option>';
    }
    return $buffer;
}


if (isset($_POST['submit'])) {
    #Get supplied username's data    
    $new_connection = Sql::connect();
    $result = $new_connection->query("SELECT * FROM warehouse_users LEFT JOIN warehouse_organizations ON warehouse_users.organization_id=warehouse_organizations.organization_id WHERE warehouse_users.username = ? AND warehouse_users.organization_id = ?;","si", $_POST['username'],$_POST['organization']);
    #check if posted username exists in db && verify password hash
    $row = $result->fetch_assoc();
    if ($row && password_verify($_POST['password'],$row['password'])) {
        $login_message = "Login Validated";
        unset($row['password']);
        $_SESSION['user_data'] = $row;
        header("Location: user.php");

    }  else {
        $login_message = "Login Failed";
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <?php include("head.php");?>

    <style>
        
    </style>
</head>
<body>
    <?php include('header.php'); ?>
    <?php include('sidebar.php'); ?>

    <div id="login-page">
        <form class="login-container" method="post" action="">
            <h2>Login</h2>
            <input type="text" placeholder="Username" name="username" required>
            <input type="password" placeholder="Password" name="password" required>
            <select name="organization">
                <option selected>Select Your Organization</option>
                <?= get_organizations(); ?>
            </select>
            <button name="submit">Login</button>
            <span id="login-message"><p><?= isset($login_message) ? $login_message : ""; ?></p></span>
        </form>
    </div>
</body>

</html>

