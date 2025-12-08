<?php
session_start();
require_once __DIR__ . '/../config.php';

// Only logged-in admins
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

// Table and actions
$table = $_GET['table'] ?? null;
$action = $_GET['action'] ?? null;
$id     = $_GET['id'] ?? null;

/* -----------------------------
   DELETE ROW
------------------------------*/
if ($action === "delete" && $table && $id) {
    $conn->query("DELETE FROM `$table` WHERE id = $id");
    header("Location: dashboard.php?table=$table");
    exit();
}

/* -----------------------------
   EDIT ROW (SAVE)
------------------------------*/
if ($action === "edit_save" && $table && $id && $_POST) {
    $updates = [];
    foreach ($_POST as $col => $val) {
        $val = $conn->real_escape_string($val);
        $updates[] = "`$col` = '$val'";
    }
    $sql = "UPDATE `$table` SET " . implode(",", $updates) . " WHERE id = $id";
    $conn->query($sql);
    header("Location: dashboard.php?table=$table");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Database Manager</title>
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 20px;
    background: #f4f6f8;
    color: #333;
}
h2 {
    color: #2c3e50;
}
a {
    text-decoration: none;
}
a:hover {
    text-decoration: underline;
}
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    background: #fff;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    border-radius: 5px;
    overflow: hidden;
}
th, td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
    text-align: left;
}
th {
    background-color: #34495e;
    color: #fff;
}
tr:hover {
    background-color: #f1f1f1;
}
button, input[type="submit"] {
    padding: 8px 16px;
    background-color: #3498db;
    color: #fff;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 14px;
    margin-top: 8px;
}
button:hover, input[type="submit"]:hover {
    background-color: #2980b9;
}
input[type="text"], input[type="number"], input[type="email"], textarea {
    width: 100%;
    padding: 8px;
    margin: 5px 0 10px 0;
    box-sizing: border-box;
    border-radius: 4px;
    border: 1px solid #ccc;
}
.action-buttons a {
    padding: 5px 10px;
    border-radius: 4px;
    color: #fff;
    margin-right: 5px;
}
.action-buttons a.edit {
    background-color: #27ae60;
}
.action-buttons a.edit:hover {
    background-color: #219653;
}
.action-buttons a.delete {
    background-color: #e74c3c;
}
.action-buttons a.delete:hover {
    background-color: #c0392b;
}
.back-link {
    display: inline-block;
    margin-bottom: 15px;
    color: #3498db;
}
.back-link:hover {
    color: #2980b9;
}
form {
    background: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}
</style>
</head>
<body>
    <!-- Logout Button Right Side -->
    <div style="text-align:right; margin-top:10px;">
        <a href="logout.php" class="logout-btn"
           style="display:inline-block; padding:10px 20px; background:#ff4d4d; color:white;
                  text-decoration:none; border-radius:6px; font-weight:bold;">
            Logout
        </a>
    </div>
<h2>Database Manager</h2>

<?php
/* -----------------------------
   1) SHOW ALL TABLES
------------------------------*/
if (!$table) {
    echo "<h3>All Tables</h3><table><tr><th>Table Name</th><th>Action</th></tr>";
    $result = $conn->query("SHOW TABLES");

    while ($row = $result->fetch_array()) {
        $t = $row[0];
        echo "<tr>
                <td>$t</td>
                <td><a href='?table=$t' class='edit'>View</a></td>
              </tr>";
    }
    echo "</table>";
    exit();
}

/* -----------------------------
   2) SHOW ROWS OF SELECTED TABLE
------------------------------*/
if ($action === null) {

    $cols = $conn->query("SHOW COLUMNS FROM `$table`");
    $rows = $conn->query("SELECT * FROM `$table`");

    echo "<h3>Table: $table</h3>";
    echo "<a href='dashboard.php' class='back-link'>⬅ Back to Tables</a>";

    echo "<table><tr>";
    $colNames = [];
    while ($c = $cols->fetch_assoc()) {
        $colNames[] = $c['Field'];
        echo "<th>{$c['Field']}</th>";
    }
    echo "<th>Action</th></tr>";

    while ($r = $rows->fetch_assoc()) {
        echo "<tr>";
        foreach ($colNames as $cn) {
            echo "<td>" . htmlspecialchars($r[$cn]) . "</td>";
        }
        echo "<td class='action-buttons'>
                <a class='edit' href='?table=$table&action=edit&id={$r['id']}'>Edit</a>
                <a class='delete' href='?table=$table&action=delete&id={$r['id']}' onclick='return confirm(\"Delete this row?\")'>Delete</a>
              </td></tr>";
    }
    echo "</table>";
    exit();
}

/* -----------------------------
   3) EDIT ROW VIEW
------------------------------*/
if ($action === "edit" && $id) {

    $row = $conn->query("SELECT * FROM `$table` WHERE id = $id")->fetch_assoc();
    $cols = $conn->query("SHOW COLUMNS FROM `$table`");

    echo "<h3>Edit Row (ID: $id)</h3>";
    echo "<a href='?table=$table' class='back-link'>⬅ Back</a>";

    echo "<form method='POST' action='?table=$table&action=edit_save&id=$id'>";
    
    foreach ($cols as $c) {
        $col = $c['Field'];
        echo "<label>$col</label>";
        echo "<input type='text' name='$col' value='".htmlspecialchars($row[$col])."'>";
    }

    echo "<input type='submit' value='Save Changes'>";
    echo "</form>";
    exit();
}
?>

</body>
</html>
