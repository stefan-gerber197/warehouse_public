<?php 
/*                               *\
 * MANDATORY PERMISSION SETTINGS *
\*                               */
$page_permissions = [1, 2]; // Allow Admins and Managers
include('page_access.php');
include("item.php");
if (isset($_REQUEST['item_id']) && isset($_SESSION['user_data']) && in_array($_SESSION['user_data']['role_id'], $page_permissions)) {
$new_item = new Item();
$new_item->create_with_id($_REQUEST['item_id']);
switch ($_REQUEST['item_attribute']) {
    case "description":
       $new_item->set_description($_REQUEST['value']);
        break;
    case "name":
        $new_item->set_name($_REQUEST['value']);
        break;
    case "inventory_count":
        $new_item->set_inventory_count($_REQUEST['value']);
        echo "es";
        break;
    case "hold_units":
            $new_item->set_hold_units($_REQUEST['value']);
            break;
    case "length":
                echo 'Changing langth '.$_REQUEST['value'];
                $new_item->set_length($_REQUEST['value']);
                break;
    case "width":
                    $new_item->set_width($_REQUEST['value']);
                    break;
    case "height":
                        $new_item->set_height($_REQUEST['value']);
                        break;
    case "weight":
        $new_item->set_weight($_REQUEST['value']);
        break;
}
file_put_contents("item_update.log", "item_id: ".$_REQUEST['item_id']." ".$_REQUEST['item_attribute'].": ".$_REQUEST['value']." by: ".$_SESSION['user_data']['user_firstname']." ".$_SESSION['user_data']['user_lastname']." aka ".$_SESSION['user_data']['username']. " @ ".$_SESSION['user_data']['organization_name']."\n", FILE_APPEND);
}


?>
