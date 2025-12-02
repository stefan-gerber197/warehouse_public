<?php
/*                               *\
 * MANDATORY PERMISSION SETTINGS *
\*                               */
$page_permissions = [1, 2]; // Admin and Manager and Employee
include('page_access.php');

if (!isset($_REQUEST['po_id']) || !isset($_REQUEST['po_status'])) {
  header("Location: view_purchase_order.php");
}
$new_connection = Sql::connect();
$statuses = ['Open', 'In Progress', 'Waiting for Confirmation', 'Shipped', 'Completed'];
$new_status = $statuses[(array_search($_REQUEST['po_status'], $statuses)+1)%count($statuses)];


$new_connection->query("UPDATE purchase_order SET status = ? WHERE po_id = ?;","ss",$new_status, $_REQUEST['po_id']);
header("Location: view_purchase_order.php#po_id_".$_REQUEST['po_id'])
?>
