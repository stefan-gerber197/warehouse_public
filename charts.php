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

$page_permissions = [1, 2, 3];
include('page_access.php');

$new_connection = Sql::connect();

$totalInventory = $new_connection->query("SELECT SUM(inventory_count) AS total_inventory FROM item")
    ->fetch_assoc()['total_inventory'];

$itemsStock = $new_connection->query("SELECT sku, inventory_count FROM item ORDER BY inventory_count DESC LIMIT 10")
    ->fetch_all(MYSQLI_ASSOC);

$itemsLowStock = $new_connection->query("SELECT sku, inventory_count FROM item WHERE inventory_count < 10 AND inventory_count > 0 ORDER BY inventory_count ASC LIMIT 10")
    ->fetch_all(MYSQLI_ASSOC);

$itemsZeroStock = $new_connection->query("SELECT sku, description FROM item WHERE inventory_count = 0")
    ->fetch_all(MYSQLI_ASSOC);

$stockMovement = $new_connection->query("SELECT purchase_order.order_date, SUM(po_item.received_quantity) AS quantity
    FROM purchase_order
    JOIN po_item ON purchase_order.po_id = po_item.po_id
    WHERE purchase_order.order_date > DATE_SUB(NOW(), INTERVAL 30 DAY)
    GROUP BY purchase_order.order_date
    ORDER BY purchase_order.order_date")
    ->fetch_all(MYSQLI_ASSOC);

$inventoryBySKU = $new_connection->query("SELECT sku, inventory_count FROM item")
    ->fetch_all(MYSQLI_ASSOC);

$poSkuQuantities = $new_connection->query("SELECT purchase_order.po_id, item.sku, SUM(po_item.received_quantity) AS quantity
    FROM po_item
    JOIN purchase_order ON po_item.po_id = purchase_order.po_id
    JOIN item ON po_item.item_id = item.item_id
    GROUP BY purchase_order.po_id, item.sku
    ORDER BY purchase_order.po_id DESC
    LIMIT 50")
    ->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
  <title>Inventory Charts</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include("head.php");?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <?php include('header.php'); ?>
    <?php include('sidebar.php'); ?>
    <h1>Inventory Charts</h1>

<div class="content">
  <div class="dashboard-summary">Total Inventory Count: <strong><?php echo $totalInventory; ?></strong></div>

  <div class="chart-container">
    <h3>📦 Top 10 Most Stocked Items</h3>
    <canvas id="highStockChart"></canvas>
  </div>
  <div class="chart-container">
    <h3>⚠️ Top 10 Least Stocked Items (&lt;10 and &gt;0)</h3>
    <canvas id="lowStockChart"></canvas>
    <div class="zero-stock-list">
    <h3>🚫 Out of Stock Items (0 Inventory)</h3>
    <ul>
      <?php foreach ($itemsZeroStock as $item): ?>
        <li><strong><?php echo htmlspecialchars($item['sku']); ?></strong> - <?php echo htmlspecialchars($item['description']); ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
  </div>
  <!-- <div class="chart-container">
    <h3>📈 Stock Movement (Last 30 Days)</h3>
    <canvas id="stockMovementChart"></canvas>
  </div> -->
  <div class="chart-container">
    <h3>🧩 Inventory Distribution by SKU</h3>
    <canvas id="inventoryPieChart"></canvas>
  </div>
  <div class="chart-container">
    <h3>📊 PO-wise SKU Quantities</h3>
    <canvas id="poSkuQuantityChart"></canvas>
  </div>
</div>

<script>
const itemsStockData = <?php echo json_encode($itemsStock); ?>;
const itemsLowStockData = <?php echo json_encode($itemsLowStock); ?>;
const stockMovementData = <?php echo json_encode($stockMovement); ?>;
const inventoryBySKUData = <?php echo json_encode($inventoryBySKU); ?>;
const poSkuQuantities = <?php echo json_encode($poSkuQuantities); ?>;

new Chart(document.getElementById('highStockChart'), {
  type: 'bar',
  data: {
    labels: itemsStockData.map(item => item.sku),
    datasets: [{ label: 'Inventory Count', data: itemsStockData.map(i => i.inventory_count), backgroundColor: 'rgba(46, 204, 113, 0.7)' }]
  },
  options: { responsive: true, plugins: { title: { display: true, text: 'Top 10 Most Stocked Items' } } }
});

new Chart(document.getElementById('lowStockChart'), {
  type: 'bar',
  data: {
    labels: itemsLowStockData.map(item => item.sku),
    datasets: [{ label: 'Inventory Count', data: itemsLowStockData.map(i => i.inventory_count), backgroundColor: 'rgba(231, 76, 60, 0.7)' }]
  },
  options: { responsive: true, plugins: { title: { display: true, text: 'Top 10 Least Stocked Items (<10 and >0)' } } }
});

new Chart(document.getElementById('stockMovementChart'), {
  type: 'line',
  data: {
    labels: stockMovementData.map(e => e.order_date),
    datasets: [{ label: 'Received Qty', data: stockMovementData.map(e => e.quantity), borderColor: '#2980b9', fill: false }]
  },
  options: { responsive: true }
});

new Chart(document.getElementById('inventoryPieChart'), {
  type: 'pie',
  data: {
    labels: inventoryBySKUData.map(i => i.sku),
    datasets: [{ data: inventoryBySKUData.map(i => i.inventory_count), backgroundColor: inventoryBySKUData.map(() => `hsl(${Math.random()*360}, 70%, 70%)`) }]
  },
  options: { responsive: true }
});

const poGrouped = {};
poSkuQuantities.forEach(r => { if (!poGrouped[r.po_id]) poGrouped[r.po_id] = {}; poGrouped[r.po_id][r.sku] = r.quantity; });
const skus = [...new Set(poSkuQuantities.map(r => r.sku))];
const pos = Object.keys(poGrouped);
const poDataSets = skus.map(sku => ({ label: sku, data: pos.map(id => poGrouped[id][sku] || 0), backgroundColor: `hsl(${Math.random()*360}, 60%, 60%)` }));

new Chart(document.getElementById('poSkuQuantityChart'), {
  type: 'bar',
  data: { labels: pos.map(id => 'PO-' + id), datasets: poDataSets },
  options: { responsive: true, scales: { x: { stacked: true }, y: { stacked: true } } }
});
</script>
</body>
</html>
