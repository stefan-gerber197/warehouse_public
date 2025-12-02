<?php 
/*                               *\
 * MANDATORY PERMISSION SETTINGS *
\*                               */
$page_permissions = [1, 2]; // Allow Admins and Managers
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
    $query = "INSERT INTO item (sku, name, description, inventory_count, storage_location, length, width, height, weight, category, hold_units, tag)
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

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
        $tag
    ];

    // Execute the insert
    $stmt = $new_connection->prepare($query);
    $stmt->bind_param('sssssssssssss', ...$params);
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
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }

        .inventory-container {
            max-width: 1600px;
            margin: 0 auto;
            overflow-x: auto;
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1200px;
        }

        thead {
            background-color: #333;
            color: white;
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
            word-break: break-word;
        }

        td.number-col {
            text-align: right;
            font-family: monospace;
        }

        tbody tr:hover {
            background-color: #f1f1f1;
        }

        .no-records {
            text-align: center;
            font-size: 18px;
            color: #888;
            padding: 20px;
            font-weight: bold;
        }
        td.description-col {
            width: 340px; /* Adjust this value as needed */
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .top-controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .upload-form {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .upload-btn {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 10px 18px;
            font-size: 16px;
            border-radius: 25px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }

        .upload-btn:hover {
            background-color: #0056b3;
        }

        .search-bar {
            position: relative;
            width: 300px;
        }

        .search-bar input {
            width: 100%;
            padding: 10px 15px 10px 40px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 25px;
            outline: none;
            transition: border-color 0.3s ease;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        .search-bar input:focus {
            border-color: #888;
        }
    </style>
</head>
<body>
    <?php include('header.php'); ?>
    <?php include('sidebar.php'); ?>
    <div class="inventory-container">
        <h1 style="text-align: center; color: #333; margin: 40px 0 20px;">Item Inventory</h1>

        <div class="top-controls">
            <div class="search-bar">
                <input 
                    type="text" 
                    id="inventorySearch" 
                    placeholder="🔍 Search inventory..."
                >
            </div>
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
            </form>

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
                        <td data-item-id = "<?=$row['item_id']?>" data-item-attribute = "description" contenteditable = "true" onKeyUp = "updateItem(this);" class="description-col"><?= htmlspecialchars($row['description'] ?? '') ?></td>
                        <td data-item-id = "<?=$row['item_id']?>" data-item-attribute = "inventory_count" contenteditable = "true" onKeyUp = "updateItem(this);" class="number-col"><?= htmlspecialchars($row['inventory_count'] ?? '0') ?></td>
                        <td data-item-id = "<?=$row['item_id']?>" data-item-attribute = "hold_units" contenteditable = "true" onKeyUp = "updateItem(this);" class="number-col"><?= htmlspecialchars($row['hold_units'] ?? '0') ?></td>
                        <td><?= htmlspecialchars($row['storage_location'] ?? '') ?></td>
                        <td data-item-id = "<?=$row['item_id']?>" data-item-attribute = "length" contenteditable = "true" onKeyUp = "updateItem(this);" class="number-col"><?= number_format($row['length'] ?? 0, 2) ?></td>
                        <td data-item-id = "<?=$row['item_id']?>" data-item-attribute = "width" contenteditable = "true" onKeyUp = "updateItem(this);" class="number-col"><?= number_format($row['width'] ?? 0, 2) ?></td>
                        <td data-item-id = "<?=$row['item_id']?>" data-item-attribute = "height" contenteditable = "true" onKeyUp = "updateItem(this);" class="number-col"><?= number_format($row['height'] ?? 0, 2) ?></td>
                        <td data-item-id = "<?=$row['item_id']?>" data-item-attribute = "weight" contenteditable = "true" onKeyUp = "updateItem(this);" class="number-col"><?= number_format($row['weight'] ?? 0, 2) ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <!-- No Records Found Message -->
        <div id="noRecords" class="no-records" style="display: none;">
            No records found.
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

