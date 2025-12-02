<?php session_start();
date_default_timezone_set('America/Los_Angeles');
if (!isset($_SERVER['SERVER_ADDR'])) { #Allow debug messages on localhost
    error_reporting(E_ALL);
    ini_set('display_errors', 'On');
}

function enfore_permissions($page_permissions) {
    update_user_data();
if (isset($page_permissions)) { #Require permissions to be set
     $_SESSION['user_data']??=[];
     $_SESSION['user_data']['role_id']??= NULL; #NULL represents the logged out permision state
     if (!in_array($_SESSION['user_data']['role_id'],$page_permissions) && !in_array('All',$page_permissions)) { 
         header("Location: index.php?invalidAccess");
     }
 } else {
     throw new Exception("This Page Has No Set Permissions. If this is intentional please set \$page_permissions = ['All']; at top of file.");
     die();
 }
}

include('sql.php'); #Allow DB connection on connected pages

function update_user_data() { #Get most updated version of user data
    $new_connection = Sql::connect();
    $result = $new_connection->query("SELECT * FROM warehouse_users LEFT JOIN warehouse_organizations ON warehouse_users.organization_id=warehouse_organizations.organization_id WHERE warehouse_users.username = (?) AND warehouse_users.organization_id = (?);","si", $_SESSION['user_data']['username'], $_SESSION['user_data']['organization_id']);
    $user_data = $result->fetch_assoc();
    unset($user_data['password']);
    $_SESSION['user_data'] = $user_data;
    return $user_data;
}

if (isset($_SESSION['user_data']) && isset($_SESSION['user_data']['username']) && isset($_SESSION['user_data']['organization_id'])) {
    update_user_data();
    enfore_permissions($page_permissions);
}

?>
