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

$page_permissions = [1,2,3]; #Allow only logged out users 
include('page_access.php');

    #Get Organization's team members
    $new_connection = Sql::connect();
   

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Page</title>
    <style>
        html, body {
            border:0;
            margin:0;
        }
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: start;
            align-items: center;
            flex-direction:column;
            height: 100vh;
            background-color: #f4f4f4;
        }
        .user-profile {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction:column;
            width:250px;
            gap:20px;
            width:270px;
            height:270px;
            position:relative;
            margin:10px;
        }
        input {
            display: block;
            padding: 10px;
            border: 1px solid #ccc;
            box-sizing: border-box;
            border-radius: 5px;
            width:220px;
        }
        .user-profile button {
            transition:.75s;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            height:50px;
            width:100px;
        }
        .user-profile .selected {
            background-color:rgb(33, 55, 136);

        }
        .user-profile .selected:hover {
            background-color:rgb(40, 123, 167);
        }
        button:hover {
            transition:.75s;
            background-color: #218838;
        }
        #login-message {
            position:absolute;
            width:100%;
            bottom:-60px;
            height:50px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            background: white;
            display: <?=isset($login_message)?"flex":"none";?>;
            justify-content: center;
            align-items: center;
            flex-direction:column;

        }
        .user-profile form {
            margin:0;
            padding:0;
            width:100%;
            display:flex;
            align-items:center;
            justify-content:center;
            flex-wrap:wrap;
        }
        
        form {
            background:rgba(30,30,30,.8);
            display:flex;
            align-items:center;
            justify-content:center;
            flex-direction:column;
            color:white;
            gap:40px;
           
        }
        
    </style>
</head>
<body>
    <?php include('header.php');?>
    <?php include('sidebar.php'); ?>
    <h1>Upload Inventory CSV</h1>
    <form action="choose_columns.php" method="post" enctype="multipart/form-data">
    Select image to upload:
    <input type="file" name="file_upload" id="file_upload">
    <input type="submit" value="Upload Image">
</form>



</body>
</html>

