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
require_once('page_access.php');
include('pallet.php');

    #Get Organization's team members
    $new_connection = Sql::connect();
    $result = $new_connection->query("SELECT * FROM warehouse_inventories");

    if (isset($_GET['po_id']) || isset($po_id)) {
        $result = $new_connection->query("SELECT * FROM po_item INNER JOIN item ON po_item.item_id = item.item_id WHERE po_id = ?;","i",$_GET['po_id']);
        $boxes = array();
        while($row = $result->fetch_assoc()){
            for ($i = 0; $i < $row['quantity_ordered']; $i++) {
                $new_box = new Box(round($row['length']),round($row['width']),round($row['height']),$row['weight'],$row['description']);
                array_push($boxes, $new_box);
            }
        }

        $pallets = array();
        #$pallet_2d = "";
        while (count($boxes) > 0) {
            $pallet = new Pallet(48,48,60);
            $pallet->add_boxes($boxes);
            array_push($pallets,$pallet->get_stack_data());
            $boxes = $pallet->get_unstackable_boxes();
            #$pallet_2d .= $pallet->print_stack();
        }
        $po_details = ($new_connection->query("SELECT supplier_name, order_date, status FROM purchase_order WHERE po_id = ?;","s",$_GET['po_id']))->fetch_assoc();
        $output_data = ["pallets" => $pallets, "po_details" => $po_details];
        file_put_contents("stacked_pallets/"."po_id_".$_GET['po_id'].".json", json_encode($output_data));
        #file_put_contents("stacked_pallets/"."po_id_".$_GET['po_id'].".html", $pallet_2d);

        if (!isset($po_id)){header('Location: purchase_order.php#po_id_'.$_GET['po_id']);}
    }
?>
