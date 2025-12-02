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
include("item.php");
function add_csv_attribute($db_column,$csv_element,$attribute_name) {
    array_push($db_column[$attribute_name], $csv_element[$_POST[$attribute_name]]);
}
$new_connection = Sql::connect();
    if (isset($_POST['temp_file'])) {
        $temp_file = file_get_contents($_POST['temp_file']);
        unlink($_POST['temp_file']);
        $column_headers = ["sku", "name", "description", "inventory_count", "length", "width", "height", "weight"];
        
        echo '<h1>Data Imported</h1>';
        //echo '<table><tr><th>Sku</th><th>Name</th><th>Description</th><th>Inventory_count</th><th>Length</th><th>Width</th><th>Height</th><th>Weight</th></tr>';

        $temp_file_text = explode("\n",$temp_file);
        unset($temp_file_text[0]);
        $temp_file_text = array_values($temp_file_text);
        foreach ($temp_file_text as $temp_file_line) {
            $line_data = explode(",",$temp_file_line);
            $db_columns = ["sku" => [], "name" => [], "description" => [], "inventory_count" => [], "length" => [], "width" => [], "height" => [], "weight" => []];
            foreach ($column_headers as $column_header) {
                if (isset($_POST[$column_header]) && $_POST[$column_header] != "blank" && count($line_data) > $_POST[$column_header]) {
                    $db_columns[$column_header] = $line_data[$_POST[$column_header]];
                } else {
                    $db_columns[$column_header] = "";

                    if ($column_header == "name") {
                        $db_columns["name"] = "Name Not Given";
                    }
                }

                
            }
            //echo '<tr><td>'.$db_columns['sku'].'</td><td>'.$db_columns['name'].'</td><td>'.$db_columns['description'].'</td><td>'.$db_columns['inventory_count'].'</td><td>'.$db_columns['length'].'</td><td>'.$db_columns['width'].'</td><td>'.$db_columns['height'].'</td><td>'.$db_columns['weight'].'</td></tr>';
            $new_connection->query("INSERT INTO item (sku, name, description, inventory_count, length, width, height, weight, organization_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)","sssidddds", $db_columns['sku'],$db_columns['name'],$db_columns['description'],$db_columns['inventory_count'],$db_columns['length'],$db_columns['width'],$db_columns['height'],$db_columns['weight'], $_SESSION['user_data']['organization_id']);
            
            
            
            
        }
            
        }
        //echo '</table>';
        header("Location: /inventory.php");
        
    

?>



