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

$page_permissions = [1,2,3]; #Allow only manager and admin
include('page_access.php');

function uuidv4()
{
  $data = random_bytes(16);

  $data[6] = chr(ord($data[6]) & 0x0f | 0x40); // set version to 0100
  $data[8] = chr(ord($data[8]) & 0x3f | 0x80); // set bits 6-7 to 10
    
  return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
}

    #Get Organization's team members
    $new_connection = Sql::connect();
    if (isset($_FILES['file_upload'])) {
        $temp_file = file_get_contents($_FILES['file_upload']['tmp_name']);
        $file_name = ".temp/".uuidv4().".csv";
        file_put_contents($file_name, $temp_file);
        $file_array = explode("\n",$temp_file);
        $column_headers = explode(",",$file_array[0]);

    } else {
        header("Location: /inventory.php");
    }
    

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Choose CSV Upload Columns</title>
    <?php include("head.php");?>
</head>
<body>
    <?php include('header.php');?>
    <?php include('sidebar.php'); ?>
    <h1>Select Columns</h1>
    <div class = "center">
    <?php
$select_options = "<option value = 'blank'>Blank Option</option>";
for ($i = 0; $i < count($column_headers); $i++) {
    
    
    $select_options .= "<option value = '".$i."'>".$column_headers[$i]."</option>";
}

$db_columns = ["sku", "name", "description", "inventory_count", "length", "width", "height", "weight"];

echo '<form id = "selector" method = "post" action = "choose_columns_logic.php">';
foreach ($db_columns as $db_column) {
    echo '<select '.($db_column == "name"?'style = "display:none;" value = ""':"").' name = '.$db_column.'><option selected disabled>Choose '.$db_column.'</option>'.$select_options.'</select>';
}
echo '<button>Submit</button><input type = "hidden" name = "temp_file" value = "'.$file_name.'"></form>';
?>

</div>

</body>
</html>

