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
    
    
    if (isset($_POST['submit']) && isset($_REQUEST['username'])) {
        #Check if username exists for the organizatino
       
        $new_connection = Sql::connect();
        $result = $new_connection->query("SELECT * FROM warehouse_users WHERE username = (?) AND organization_id = (?)","si", $_POST['username'],$_POST['organization']);
 
       
    
        
        #Check if posted username exists in db && verify password hash
        $row = $result->fetch_assoc();
        if (!isset($row['username'])) {
            #Insert account details when username is unique
            $login_message = "Account Created";
            

            $result = $new_connection->query("INSERT INTO warehouse_users (username, password, email, organization_id, role_id, user_firstname, user_lastname) VALUES (?, ?, ?, ?, 4, ?, ?);","sssiss", $_POST['username'], password_hash($_POST['password'],PASSWORD_DEFAULT), $_POST['email'], $_POST['organization'], $_POST['firstname'], $_POST['lastname']);

            
            #Assigning session variable for user data

            
            $_SESSION['user_data'] = ['username' => $_REQUEST['username'],'email' => $_REQUEST['email']??'email', 'organization_id' => $_REQUEST['organization'], 'role_id' => 4, 'user_firstname' => $_REQUEST['user_firstname']??'firstname', 'user_lastname'=> $_REQUEST['user_lastname']??'lastname'];
            header("Location: user.php");
        }  else {
           $login_message = "Username Already Taken";
        }
    
    }
    if (isset($_POST['submit']) && !isset($_REQUEST['username'])) {
        $login_message = "Please Provide A Username";
    }
    
    ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login Page</title>
        <?php include("head.php");?>
    </head>
    <body class="create-account-page">
        <?php include('header.php');?>
        <?php include('sidebar.php'); ?>
        <form class="create-account-container" method = "post" action = "">
            <h2>Create Account</h2>
            <input type="text" placeholder="First Name" name = "firstname" required>
            <input type="text" placeholder="Last Name" name = "lastname" required>
            <input type="text" placeholder="Username" name = "username" required>
            <input type="password" placeholder="Password" name = "password" required>
            <input type="email" placeholder="Email" name = "email" required>
            <select name = "organization">
                <option selected>Select Your Organization</option>
                <?=get_organizations();?>
            </select>
            <button name = "submit">Create Account</button>
            <span id = "login-message" <?=(!isset($login_message))?'style="display:none;"':""?>>
                <p><?=isset($login_message)?$login_message:"";?></p>
            </span>
        </form>
    </body>
</html>
