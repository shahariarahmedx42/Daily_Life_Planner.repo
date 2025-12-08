<?php
session_start();
require 'config.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$uid = $_SESSION['user_id'];

if (isset($_POST['save'])) {
    $goal = $_POST['goal'];
    $deadline = $_POST['deadline'];
    mysqli_query($conn, "INSERT INTO goals (user_id, goal, deadline) VALUES ('$uid','$goal','$deadline')");
}

if (isset($_GET['del'])) {
    $id = $_GET['del'];
    mysqli_query($conn, "DELETE FROM goals WHERE id=$id AND user_id=$uid");
}
?>
<!DOCTYPE html>
<html>
<head><title>Goals</title>
<style>
body {
    font-family: 'Arial', sans-serif;
    background-color: #eef1f6; /* Light, calming background */
    color: #333;
    line-height: 1.6;
    margin: 0;
    padding: 20px;
    display: flex;
    justify-content: center;
}

.container {
    width: 100%;
    max-width: 650px; /* Constrain width */
    background: #ffffff;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
}

h2 {
    text-align: center;
    color: #007bff; /* Primary blue color */
    margin-bottom: 25px;
    border-bottom: 2px solid #f0f0f0;
    padding-bottom: 10px;
}

h3 {
    color: #555;
    margin-top: 30px;
    margin-bottom: 15px;
}

/* --- Form Styling --- */
form {
    display: flex;
    flex-direction: column;
    gap: 15px;
    margin-bottom: 30px;
    padding: 20px;
    border: 1px solid #e0e0e0;
    border-radius: 5px;
    background-color: #f9f9f9;
}

textarea[name="goal"] {
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 5px;
    min-height: 80px;
    resize: vertical; /* Allow vertical resizing */
    font-size: 16px;
}

input[type="date"] {
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 16px;
    width: 100%;
    box-sizing: border-box;
}

button[name="save"] {
    padding: 10px 15px;
    background-color: #28a745; /* Green for Save */
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-weight: bold;
    transition: background-color 0.3s ease;
}

button[name="save"]:hover {
    background-color: #218838;
}

/* --- Table Styling --- */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

table th, table td {
    padding: 12px 15px;
    text-align: left;
    border: 1px solid #e0e0e0;
}

table th {
    background-color: #007bff;
    color: white;
    font-weight: bold;
}

table tr:nth-child(even) {
    background-color: #f8f8f8; /* Zebra-striping */
}

table tr:hover {
    background-color: #f1f1f1;
}

/* Action Link Styling (Delete) */
table td a {
    color: #dc3545; /* Red for Delete */
    text-decoration: none;
    font-weight: bold;
}

table td a:hover {
    text-decoration: underline;
    color: #c82333;
}
</style>
</head>
<body>
    <div class="container">
<h2>Your Goals</h2>

<form method="POST">
    <textarea name="goal" required placeholder="Write your goal"></textarea><br>
    <input type="date" name="deadline" required>
    <button name="save">Save</button>
</form>

<h3>Goal List</h3>
<table border="1">
<tr><th>Goal</th><th>Deadline</th><th>Action</th></tr>
<?php
$res = mysqli_query($conn, "SELECT * FROM goals WHERE user_id=$uid ORDER BY deadline ASC");
while ($row = mysqli_fetch_assoc($res)) {
    echo "<tr>
        <td>{$row['goal']}</td>
        <td>{$row['deadline']}</td>
        <td><a href='?del={$row['id']}'>Delete</a></td>
    </tr>";
}
?>
</table>
</div>
</body>
</html>
