<?php 
/*                               *\
 * MANDATORY PERMISSION SETTINGS *
\*                               */
$page_permissions = [1, 2, 3]; // Allow Admins and Managers
include('page_access.php');

// Database connection
$new_connection = Sql::connect();

// Function to insert data into the 'item' table
function insertItem($data) {
    global $new_connection;
    // Extract fields from CSV data
    $sku = $data['sku'];
    $description = $data['description'];
    $name = implode(' ', array_slice(explode(' ', $description), 0, 3)); // First 3 words of description
    $inventory_count = isset($data['inventory_count']) ? (int)$data['inventory_count'] : 0;
    $storage_location = $data['storage_location'] ?? null;
    $length = isset($data['length']) ? (float)$data['length'] : 0;
    $width = isset($data['width']) ? (float)$data['width'] : 0;
    $height = isset($data['height']) ? (float)$data['height'] : 0;
    $weight = isset($data['weight']) ? (float)$data['weight'] : 0;
    $category = null; // You can adjust this if there's data for category
    $hold_units = 0; // Default to 0, adjust if needed
    $tag = substr(uniqid(), -8); // short unique tag

    // SQL query
    $query = "INSERT INTO item (sku, name, description, inventory_count, storage_location, length, width, height, weight, category, hold_units, tag, organization_id)
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    // Parameters array
    $params = [
        $sku,
        $name,
        $description,
        $inventory_count,
        $storage_location,
        $length,
        $width,
        $height,
        $weight,
        $category,
        $hold_units,
        $tag,
        $_SESSION['user_data']['organization_id']
    ];

    // Execute the insert
    $stmt = $new_connection->prepare($query);
    $stmt->bind_param('ssssssssssssss', ...$params);
    $stmt->execute();
}

// Function to read CSV and insert data
function insertCsvData($filename) {
    // Open the CSV file
    if (($handle = fopen($filename, "r")) !== FALSE) {
        // Read the first row (headers)
        $headers = fgetcsv($handle);
        
        // Loop through each row in the CSV file
        while (($data = fgetcsv($handle)) !== FALSE) {
            // Combine headers with row data into an associative array
            $rowData = array_combine($headers, $data);

            // Insert row into the database
            insertItem($rowData);
        }

        // Close the file after reading
        fclose($handle);
    } else {
        echo "Error opening the file.";
    }
}

// Handle CSV upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['csv_file'])) {
    $file = $_FILES['csv_file'];

    // Check for file upload errors
    if ($file['error'] === UPLOAD_ERR_OK) {
        $csvFilePath = $file['tmp_name'];
        insertCsvData($csvFilePath); // Insert data from CSV file
        echo "Data imported successfully!";
    } else {
        echo "Error uploading the file.";
    }
}

$result = $new_connection->query("SELECT * FROM item");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory View</title>
    <?php include("head.php");?>
</head>
<body>
    <?php include('sidebar.php'); ?>
    <h1>Item Inventory</h1>
<div class = "center">
    <div class="inventory-container">

        <div class="top-controls">
            <div class="search-bar">
                <input 
                    type="text" 
                    id="inventorySearch" 
                    placeholder="🔍 Search inventory..."
                >
            </div>
            <?=(in_array($_SESSION['user_data']['role_id'],[1,2]))?'
            <a class="upload-btn" href = "data.csv">Temp Data</a>

            <a class="upload-btn" href = "item_update.log">Change Log</a>
            <form action="choose_columns.php" method="post" enctype="multipart/form-data" class="upload-form">
                <label for="csvUpload" class="upload-btn">+ Import CSV</label>
                
                <input 
                    type="file" 
                    name="file_upload" 
                    id="csvUpload" 
                    accept=".csv" 
                    required 
                    style="display: none;" 
                    onchange="this.form.submit()"
                >
            </form>':'';?>

        </div>

        <table>
            <thead>
                <tr>
                    <th>SKU</th>
                    <th>Description</th>
                    <th>Inventory Count</th>
                    <th>Hold Units</th>
                    <th>Location</th>
                    <th>Length (in)</th>
                    <th>Width (in)</th>
                    <th>Height (in)</th>
                    <th>Weight (lb)</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['sku'] ?? '') ?></td>
                        <td data-item-id = "<?=$row['item_id']?>" data-item-attribute = "description" <?=(in_array($_SESSION['user_data']['role_id'],[1,2]))?'contenteditable = "true" onKeyUp = "updateItem(this);"':''?> class="description-col"><?= htmlspecialchars($row['description'] ?? '') ?></td>
                        <td data-item-id = "<?=$row['item_id']?>" data-item-attribute = "inventory_count" <?=(in_array($_SESSION['user_data']['role_id'],[1,2]))?'contenteditable = "true" onKeyUp = "updateItem(this);"':''?> class="number-col"><?= htmlspecialchars($row['inventory_count'] ?? '0') ?></td>
                        <td data-item-id = "<?=$row['item_id']?>" data-item-attribute = "hold_units" <?=(in_array($_SESSION['user_data']['role_id'],[1,2]))?'contenteditable = "true" onKeyUp = "updateItem(this);"':''?> class="number-col"><?= htmlspecialchars($row['hold_units'] ?? '0') ?></td>
                        <td><?= htmlspecialchars($row['storage_location'] ?? '') ?></td>
                        <td data-item-id = "<?=$row['item_id']?>" data-item-attribute = "length" <?=(in_array($_SESSION['user_data']['role_id'],[1,2]))?'contenteditable = "true" onKeyUp = "updateItem(this);"':''?> class="number-col"><?= number_format($row['length'] ?? 0, 2) ?></td>
                        <td data-item-id = "<?=$row['item_id']?>" data-item-attribute = "width" <?=(in_array($_SESSION['user_data']['role_id'],[1,2]))?'contenteditable = "true" onKeyUp = "updateItem(this);"':''?> class="number-col"><?= number_format($row['width'] ?? 0, 2) ?></td>
                        <td data-item-id = "<?=$row['item_id']?>" data-item-attribute = "height" <?=(in_array($_SESSION['user_data']['role_id'],[1,2]))?'contenteditable = "true" onKeyUp = "updateItem(this);"':''?> class="number-col"><?= number_format($row['height'] ?? 0, 2) ?></td>
                        <td data-item-id = "<?=$row['item_id']?>" data-item-attribute = "weight" <?=(in_array($_SESSION['user_data']['role_id'],[1,2]))?'contenteditable = "true" onKeyUp = "updateItem(this);"':''?> class="number-col"><?= number_format($row['weight'] ?? 0, 2) ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <!-- No Records Found Message -->
        <div id="noRecords" class="no-records" style="display: none;">
            No records found.
        </div>
    </div>
                </div>
    <script>

        function updateItem(element) {
    const xmlhttp = new XMLHttpRequest();
    
  xmlhttp.open("GET", "update_item.php?item_id="+element.dataset.itemId+"&item_attribute="+element.dataset.itemAttribute+"&value="+element.innerHTML);
  xmlhttp.send();
        }



        window.onload = function() {
            const inventorySearch = document.getElementById('inventorySearch');
            const rows = document.querySelectorAll('tbody tr');
            const noRecordsMessage = document.getElementById('noRecords');

            inventorySearch.addEventListener('input', function() {
                const filter = this.value.toLowerCase();
                let visibleRows = 0;

                rows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    if (text.includes(filter)) {
                        row.style.display = '';
                        visibleRows++;
                    } else {
                        row.style.display = 'none';
                    }
                });

                if (visibleRows === 0) {
                    noRecordsMessage.style.display = 'block';
                } else {
                    noRecordsMessage.style.display = 'none';
                }
            });
        };
    </script>
</body>
</html>

