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
    
    $page_permissions = [1,2,3,4]; #Allow only logged in users 
    include('page_access.php');
    
    # Page to view logged in user
    ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?=$_SESSION['user_data']['username']."@".$_SESSION['user_data']['organization_name']?></title>
        <?php include("head.php");?>
    </head>
    <body>
        <?php include('sidebar.php'); ?>
        <h1>Your Profile</h1>
        <div style="
    background: rgba(255, 255, 255, 0.85);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    box-shadow: 0 12px 30px rgba(0,0,0,0.15);
    padding: 30px 25px;
    max-width: 420px;
    margin: 40px auto;
    font-family: 'Segoe UI', sans-serif;
    color: #1e293b;
    position: relative;
">

    <!-- Top Accent Bar -->
    <div style="
        position: absolute;
        top: 0;
        left: 0;
        height: 8px;
        width: 100%;
        background-color: #1e3a8a;
        border-top-left-radius: 20px;
        border-top-right-radius: 20px;
    "></div>

    <!-- Avatar with Initial -->
    <div style="
        height: 90px;
        width: 90px;
        background: #c7d2fe;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        font-weight: bold;
        color: #1e3a8a;
        margin: 0 auto 20px auto;
    ">
        <?= strtoupper(substr($_SESSION['user_data']['user_firstname'], 0, 1)) ?>
    </div>

    <!-- Profile Info Rows -->
    <div style="display: flex; justify-content: space-between; margin: 10px 0;">
        <strong>Name:</strong>
        <span><?= $_SESSION['user_data']['user_firstname'] . " " . $_SESSION['user_data']['user_lastname'] ?></span>
    </div>

    <div style="display: flex; justify-content: space-between; margin: 10px 0;">
        <strong>Username:</strong>
        <span><?= $_SESSION['user_data']['username'] ?></span>
    </div>

    <div style="display: flex; justify-content: space-between; margin: 10px 0;">
        <strong>Email:</strong>
        <span><?= $_SESSION['user_data']['email'] ?></span>
    </div>

    <div style="display: flex; justify-content: space-between; margin: 10px 0;">
        <strong>Organization:</strong>
        <span><?= $_SESSION['user_data']['organization_name'] ?></span>
    </div>

    <?php
    $new_connection = Sql::connect();
    $role_name = (($new_connection->query("SELECT role_name FROM user_roles_table WHERE role_id = ?", "s", $_SESSION['user_data']['role_id']))->fetch_assoc())['role_name'];
    ?>
    <div style="display: flex; justify-content: space-between; margin: 10px 0;">
        <strong>Role:</strong>
        <span><?= $role_name ?></span>
    </div>
</div>

        <!-- <div id = "user_data">
            <p>Name: <?=$_SESSION['user_data']['user_firstname']." ".$_SESSION['user_data']['user_lastname']?></p>
            <p>Username: <?=$_SESSION['user_data']['username']?></p>
            <p>Email: <?=$_SESSION['user_data']['email']?></p>
            <p>Organization: <?=$_SESSION['user_data']['organization_name']?></p>
            <?php
            $new_connection = Sql::connect();
            $role_name = (($new_connection->query("SELECT role_name FROM user_roles_table WHERE role_id = ?","s",$_SESSION['user_data']['role_id']))->fetch_assoc())['role_name']?>
            <p>Role: <?=$role_name?></p>
        </div> -->
    </body>
</html>
