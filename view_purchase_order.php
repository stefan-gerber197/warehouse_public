<?php
/*                               *\
 * MANDATORY PERMISSION SETTINGS *
\*                               */
$page_permissions = [1, 2, 3]; // Admin and Manager
include('page_access.php');

$new_connection = Sql::connect();

// Get existing purchase orders
$pos = $new_connection->query(
    "SELECT p.*, COUNT(i.item_id) AS unique_items ,SUM(i.quantity_ordered) AS item_count 
    FROM purchase_order p
    LEFT JOIN po_item i ON p.po_id = i.po_id
    WHERE p.organization_id = ?
    GROUP BY p.po_id
    ORDER BY p.po_id DESC",
    "i",
    $_SESSION['user_data']['organization_id']
);



function render_pos($po) {
    echo '
    <tr id="po_id_'.$po['po_id'].'">
        <td>'.$po['po_id'].'</td>
        <td>'.htmlspecialchars($po['supplier_name']).'</td>
        <td>'.date("m/d/Y g:ia", ($po['order_date'])).'</td>
        <td>'.$po['item_count'].'</td>
        <td>'.$po['unique_items'].'</td>
        <td><'.(in_array($_SESSION['user_data']['role_id'],[1,2])?'a href = "update_po_status.php?po_status='.($po['status']).'&po_id='.$po['po_id']:'span style = "cursor:default;"').'" class="status btn-visualize status-'.str_replace(" ","_",strtolower($po['status'])).'">'.$po['status'].'</span></td>
        <td>
        <a href = "3d_pallet.php?po_id='.$po['po_id'].'" class="btn-visualize" target = "_blank">Visualize</a>
            
        </td>
    </tr>';
}

?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Purchase Order Management</title>
        <?php include("head.php");?>
    </head>
    <body>
        <?php include('sidebar.php'); ?>
        <h1>Active Purchase Orders</h1>
        <div class = "center">
            <div class="container">
                <!-- Existing POs -->
                <table class="po-table">
                    <thead>
                        <tr>
                            <th>PO #</th>
                            <th>Supplier</th>
                            <th>Order Date</th>
                            <th>Total Items</th>
                            <th>Unique Items</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $new_connection->act($pos, "render_pos"); ?>
                    </tbody>
                </table>
            </div>
        </div>
    </body>
</html>
