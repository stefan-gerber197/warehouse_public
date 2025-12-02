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

$page_permissions = ['All']; #Allow only logged out users 
include('page_access.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Warehouse | Homepage</title>
    <?php include("head.php");?>

    <style>

    </style>
</head>

<body id="index-page">
    <?php include('header.php');?>
    <?php include('sidebar.php'); ?>


 

    <div class="title-wrapper">
        <h1 class="warehouse-title">Warehouse Management</h1>
        <p class="subtitle">Manage Smarter, Warehouse faster</p>
    </div>

    <footer>
        <p>This is property of the Warehouse team</p>
    </footer>
</body>
</html>

