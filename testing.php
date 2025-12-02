<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Include your Sql class
require_once 'Sql.php'; // Adjust path if needed

function getTablesSchemaAndData($sql) {
    $result = $sql->query("SHOW TABLES");
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_array()) {
            $tableName = $row[0];
            echo "<h2>📋 Table: <code>$tableName</code></h2>";

            // Show schema
            $describeResult = $sql->query("DESCRIBE `$tableName`");
            if ($describeResult->num_rows > 0) {
                echo "<h3>🧬 Schema:</h3><table border='1' cellpadding='5' cellspacing='0'>";
                echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
                while ($column = $describeResult->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($column['Field']) . "</td>";
                    echo "<td>" . htmlspecialchars($column['Type']) . "</td>";
                    echo "<td>" . htmlspecialchars($column['Null']) . "</td>";
                    echo "<td>" . htmlspecialchars($column['Key']) . "</td>";
                    echo "<td>" . ($column['Default']) . "</td>";
                    echo "</tr>";
                }
                echo "</table>";
            } else {
                echo "<p>No schema found for table <code>$tableName</code>.</p>";
            }

            // Show data
            $dataResult = $sql->query("SELECT * FROM `$tableName`");
            if ($dataResult->num_rows > 0) {
                echo "<h3>📦 Data:</h3><table border='1' cellpadding='5' cellspacing='0'>";
                $fields = $dataResult->fetch_fields();
                echo "<tr>";
                foreach ($fields as $field) {
                    echo "<th>" . htmlspecialchars($field->name) . "</th>";
                }
                echo "</tr>";
                while ($row = $dataResult->fetch_assoc()) {
                    echo "<tr>";
                    foreach ($fields as $field) {
                        echo "<td>" . ($row[$field->name]) . "</td>";
                    }
                    echo "</tr>";
                }
                echo "</table><br><br>";
            } else {
                echo "<p>No data found in <code>$tableName</code>.</p><br>";
            }
        }
    } else {
        echo "<p>No tables found in the database.</p>";
    }
}

// Connect and call the function
$new_connection = Sql::connect();
getTablesSchemaAndData($new_connection);
?>

