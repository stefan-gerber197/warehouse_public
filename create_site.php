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

$page_permissions = [1, 2, 3]; // Allow only logged-in users
include('page_access.php');
$sql = Sql::connect();

function getOptions($sql, $table, $idField, $nameField, $filterField = null, $filterValue = null) {
    $options = "";
    $query = "SELECT $idField, $nameField FROM $table";
    if ($filterField && $filterValue) {
        $query .= " WHERE $filterField = $filterValue";
    }
    $rows = $sql->query($query);
    while ($row = $rows->fetch_assoc()) {
        $options .= "<option value='{$row[$idField]}'>{$row[$nameField]}</option>";
    }
    return $options;
}

$warehouses = $sql->query("SELECT * FROM warehouse");
$units = $sql->query("SELECT * FROM unit");
$rows = $sql->query("SELECT * FROM row");
$columns = $sql->query("SELECT * FROM `column`");

$unitMap = [];
while ($u = $units->fetch_assoc()) {
    $unitMap[$u['warehouse_id']][] = $u;
}
$rowMap = [];
while ($r = $rows->fetch_assoc()) {
    $rowMap[$r['unit_id']][] = $r;
}
$colMap = [];
while ($c = $columns->fetch_assoc()) {
    $colMap[$c['row_id']][] = $c;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_warehouse'])) {
        $exists = $sql->query("SELECT * FROM warehouse WHERE name = ? AND tag = ?", "ss", $_POST['warehouse_name'], $_POST['warehouse_tag']);
        if ($exists->num_rows === 0) {
            $sql->query("INSERT INTO warehouse (name, address, location, tag) VALUES (?, ?, ?, ?)", "ssss",
                $_POST['warehouse_name'], $_POST['warehouse_address'], $_POST['warehouse_location'], $_POST['warehouse_tag']);
        } else {
            echo "<script>alert('❌ Warehouse already exists.');</script>";
        }

    } elseif (isset($_POST['add_unit'])) {
        $exists = $sql->query("SELECT * FROM unit WHERE warehouse_id = ? AND unit_name = ? AND tag = ?", "iss",
            $_POST['warehouse_id'], $_POST['unit_name'], $_POST['unit_tag']);
        if ($exists->num_rows === 0) {
            $sql->query("INSERT INTO unit (warehouse_id, unit_name, tag) VALUES (?, ?, ?)", "iss",
                $_POST['warehouse_id'], $_POST['unit_name'], $_POST['unit_tag']);
        } else {
            echo "<script>alert('❌ Unit already exists.');</script>";
        }

    } elseif (isset($_POST['add_row'])) {
        $exists = $sql->query("SELECT * FROM row WHERE unit_id = ? AND row_name = ?", "is",
            $_POST['unit_id'], $_POST['row_name']);
        if ($exists->num_rows === 0) {
            $sql->query("INSERT INTO row (unit_id, row_name) VALUES (?, ?)", "is",
                $_POST['unit_id'], $_POST['row_name']);
        } else {
            echo "<script>alert('❌ Row already exists.');</script>";
        }

    } elseif (isset($_POST['add_column'])) {
        $exists = $sql->query("SELECT * FROM `column` WHERE row_id = ? AND column_name = ?", "ii",
            $_POST['row_id'], $_POST['column_name']);
        if ($exists->num_rows === 0) {
            $sql->query("INSERT INTO `column` (row_id, column_name) VALUES (?, ?)", "ii",
                $_POST['row_id'], $_POST['column_name']);
        } else {
            echo "<script>alert('❌ Column already exists.');</script>";
        }

    } elseif (isset($_POST['delete_entity'])) {
        $type = $_POST['entity_type'];
        $id = intval($_POST['entity_id']);
        switch ($type) {
            case 'warehouse':
                $sql->query("DELETE FROM warehouse WHERE warehouse_id = ?", "i", $id);
                break;
            case 'unit':
                $sql->query("DELETE FROM unit WHERE unit_id = ?", "i", $id);
                break;
            case 'row':
                $sql->query("DELETE FROM row WHERE row_id = ?", "i", $id);
                break;
            case 'column':
                $sql->query("DELETE FROM `column` WHERE column_id = ?", "i", $id);
                break;
        }
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    
    <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Warehouse Hierarchy</title>
        <?php include("head.php");?>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.toggle-btn').forEach(button => {
                button.addEventListener('click', () => {
                    const container = button.parentElement.querySelector('.children');
                    if (!container) return;

                    container.style.display = container.style.display === 'none' ? 'block' : 'none';
                    button.textContent = container.style.display === 'block' ? '▼' : '▶';
                });
            });

            document.querySelectorAll('.delete-form').forEach(form => {
                form.addEventListener('submit', e => {
                    if (!confirm("Are you sure you want to delete this?")) {
                        e.preventDefault();
                    }
                });
            });
        });
    </script>
</head>
<body>
    <?php include("sidebar.php");?>
    <h1>📦 Warehouse Structure Builder</h1>
<div class = "center">
    <div id = "create_site_content">


<h2>Add a New Warehouse</h2>
<form method="post" class="form-inline">
    <input type="text" name="warehouse_name" placeholder="Warehouse Name" required>
    <input type="text" name="warehouse_address" placeholder="Address" required>
    <input type="text" name="warehouse_location" placeholder="Location">
    <input type="text" name="warehouse_tag" placeholder="Tag" required>
    <button type="submit" name="add_warehouse">➕ Add Warehouse</button>
</form>

<h2>📋 Warehouse Tree View</h2>

<?php foreach ($warehouses as $w): ?>
    <div class="tree-node">
        <span class="toggle-btn">▼</span>
        <div style="display: inline-flex; align-items: center;" class="tree-label">
            <span class="node-icon">🏠</span>Warehouse: <?= htmlspecialchars($w['name']) ?> (<?= $w['tag'] ?>)
            <form method="post" class="delete-form">
                <input type="hidden" name="entity_type" value="warehouse">
                <input type="hidden" name="entity_id" value="<?= $w['warehouse_id'] ?>">
                <button type="submit" name="delete_entity" class="delete-btn">🗑️</button>
            </form>
        </div>
        <form method="post" class="form-inline">
            <input type="hidden" name="warehouse_id" value="<?= $w['warehouse_id'] ?>">
            <input type="text" name="unit_name" placeholder="Unit Name" required>
            <input type="text" name="unit_tag" placeholder="Tag" required>
            <button type="submit" name="add_unit">➕ Add Unit</button>
        </form>
        <div class="children">
            <?php foreach ($unitMap[$w['warehouse_id']] ?? [] as $u): ?>
                <div class="tree-node">
                    <span class="toggle-btn">▼</span>
                    <div style="display: inline-flex; align-items: center;" class="tree-label">
                        <span class="node-icon">📦</span>Unit: <?= htmlspecialchars($u['unit_name']) ?> (<?= $u['tag'] ?>)
                        <form method="post" class="delete-form">
                            <input type="hidden" name="entity_type" value="unit">
                            <input type="hidden" name="entity_id" value="<?= $u['unit_id'] ?>">
                            <button type="submit" name="delete_entity" class="delete-btn">🗑️</button>
                        </form>
                    </div>
                    <form method="post" class="form-inline">
                        <input type="hidden" name="unit_id" value="<?= $u['unit_id'] ?>">
                        <input type="text" name="row_name" placeholder="Row Name" required>
                        <button type="submit" name="add_row">➕ Add Row</button>
                    </form>
                    <div class="children">
                        <?php foreach ($rowMap[$u['unit_id']] ?? [] as $r): ?>
                            <div class="tree-node">
                                <span class="toggle-btn">▼</span>
                                <div style="display: inline-flex; align-items: center;" class="tree-label">
                                    <span class="node-icon">🧱</span>Row: <?= htmlspecialchars($r['row_name']) ?>
                                    <form method="post" class="delete-form">
                                        <input type="hidden" name="entity_type" value="row">
                                        <input type="hidden" name="entity_id" value="<?= $r['row_id'] ?>">
                                        <button type="submit" name="delete_entity" class="delete-btn">🗑️</button>
                                    </form>
                                </div>
                                <form method="post" class="form-inline">
                                    <input type="hidden" name="row_id" value="<?= $r['row_id'] ?>">
                                    <input type="number" name="column_name" placeholder="Column Number" required>
                                    <button type="submit" name="add_column">➕ Add Column</button>
                                </form>
                                <div class="children">
                                    <?php foreach ($colMap[$r['row_id']] ?? [] as $c): ?>
                                        <div class="tree-node">
                                            <span class="tree-label">
                                                <span class="node-icon">📍</span>Column: <?= htmlspecialchars($c['column_name']) ?>
                                                <form method="post" class="delete-form" style="display:inline;">
                                                    <input type="hidden" name="entity_type" value="column">
                                                    <input type="hidden" name="entity_id" value="<?= $c['column_id'] ?>">
                                                    <button type="submit" name="delete_entity" class="delete-btn">🗑️</button>
                                                </form>
                                            </span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endforeach; ?>
                                    </div></div>

</body>
</html>

