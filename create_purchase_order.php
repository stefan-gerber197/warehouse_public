<?php
/*                               *\
 * MANDATORY PERMISSION SETTINGS *
\*                               */
$page_permissions = [1, 2]; // Admin and Manager
include('page_access.php');

$new_connection = Sql::connect();

// Handle Purchase Order Creation
if (isset($_POST['create_po'])) {
    $conn = $new_connection->get_connection();
    
    try {
        $conn->autocommit(false); // Start transaction

        // 1. Create Purchase Order Header
        $new_connection->query(
            "INSERT INTO purchase_order 
            (supplier_name, order_date, status, organization_id) 
            VALUES (?, ?, 'Open', ?)",
            "sii", 
            $_POST['supplier'], 
            time(),
            $_SESSION['user_data']['organization_id']
        );
        $po_id = $conn->insert_id;

        // 2. Process PO Items
        foreach ($_POST['items'] as $item_id => $quantity) {
            if ($quantity > 0) {
                // 2a. Insert PO Item
                $new_connection->query(
                    "INSERT INTO po_item 
                    (po_id, item_id, quantity_ordered) 
                    VALUES (?, ?, ?)",
                    "iii",
                    $po_id,
                    $item_id,
                    $quantity
                );

                // 2b. Update Inventory and Hold Units
                $new_connection->query(
                    "UPDATE item SET 
                        inventory_count = inventory_count - ?,
                        hold_units = hold_units + ?
                    WHERE item_id = ?
                    AND inventory_count >= ?",
                    "iiii",
                    $quantity,
                    $quantity,
                    $item_id,
                    $quantity
                );

                // 2c. Verify successful update
                if ($conn->affected_rows === 0) {
                    throw new Exception("Insufficient inventory for Item ID: $item_id");
                }
            }
        }

        $conn->commit();
        include("create_pallet.php");
        header("Location: view_purchase_order.php#po_id_".$po_id);
        exit();

    } catch (Exception $e) {
        $conn->rollback();
        $_SESSION['error'] = "PO Creation Failed: " . $e->getMessage();
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    } finally {
        $conn->autocommit(true);
    }
}

// Get items for selection
$items = $new_connection->query(
    "SELECT * 
    FROM item 
    WHERE organization_id = ?
    AND inventory_count > 0
    ORDER BY name ASC",
    "i",
    $_SESSION['user_data']['organization_id']
);

// Rendering functions
function render_items($item) {
    echo '
    <tr>
            <td>'.htmlspecialchars($item['sku']).'</td>

        <td>'.htmlspecialchars($item['description']).'</td>
                        <td>'.htmlspecialchars(round($item['length'])).' x '.htmlspecialchars(round($item['width'])).' x '.htmlspecialchars(round($item['height'])).'</td>

        <td class="'.($item['inventory_count'] <= 0 ? 'low-stock' : '').'">
            '.$item['inventory_count'].'
        </td>
        <td>
            <input type="number" name="items['.$item['item_id'].']" 
                   class="quantity-input" min="0" 
                   max="'.$item['inventory_count'].'"
                   value="0">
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
    <h1>Create Purchase Order Management</h1>

    <div class = "center">
    <div class="container">
        
       

        <!-- New PO Form -->
        <form method="post" class="po-form">
            <input id = "supplier_name" type="text" name="supplier" 
                   class="supplier-input"
                   placeholder="Enter Supplier Name"
                   required>
                   <button type="submit" name="create_po" class="btn-create">
                Create Purchase Order
            </button>
            
            <table class="po-table">
                <thead>
                    <tr>
                        <th>SKU</th>
                        <th>Item Description</th>
                        <th>Dimensions (in)</th>
                        <th>Available Stock</th>
                        <th>Order Quantity</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $new_connection->act($items, "render_items"); ?>
                </tbody>
            </table>
        </form>
        </div></div>

    
</body>
</html>
