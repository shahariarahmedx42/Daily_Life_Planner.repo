<?php
session_start();
require 'config.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$uid = $_SESSION['user_id'];

if (isset($_POST['save'])) {
    $task = $_POST['task'];
    $date = $_POST['date'];
    mysqli_query($conn, "INSERT INTO daily_task (user_id, task, date) VALUES ('$uid','$task','$date')");
}

if (isset($_GET['del'])) {
    $id = $_GET['del'];
    mysqli_query($conn, "DELETE FROM daily_task WHERE id=$id AND user_id=$uid");
}
?>
<!DOCTYPE html>
<html>
<head><title>Daily Task</title>
<style>
    /* --- General Body and Layout --- */
body {
    font-family: 'Verdana', sans-serif;
    background-color: #f7f9fc; /* Very light blue-gray background */
    color: #333;
    line-height: 1.6;
    margin: 0;
    padding: 20px;
    display: flex;
    justify-content: center;
}

.container {
    width: 100%;
    max-width: 750px; /* Good size for a task list */
    background: #ffffff;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

h2 {
    text-align: center;
    color: #3f51b5; /* Deep Indigo primary color */
    margin-bottom: 25px;
    padding-bottom: 10px;
    border-bottom: 3px solid #e8eaf6;
}

h3 {
    color: #555;
    margin-top: 30px;
    margin-bottom: 15px;
}

/* --- Form Styling --- */
form {
    display: flex;
    flex-wrap: wrap; /* Allows components to wrap on small screens */
    gap: 15px;
    margin-bottom: 30px;
    padding: 20px;
    border: 1px solid #c5cae9; /* Light Indigo border */
    border-radius: 8px;
    background-color: #f0f4ff; /* Very light blue background for the form */
    align-items: center;
}

textarea[name="task"] {
    flex-grow: 1; /* Allows the text area to take up most of the space */
    padding: 12px;
    border: 1px solid #9fa8da;
    border-radius: 5px;
    min-height: 60px;
    resize: vertical;
    font-size: 16px;
    box-sizing: border-box;
}

input[type="date"] {
    padding: 12px;
    border: 1px solid #9fa8da;
    border-radius: 5px;
    font-size: 16px;
    width: 150px; /* Fixed width for date input */
    box-sizing: border-box;
}

button[name="save"] {
    padding: 12px 20px;
    background-color: #4CAF50; /* Green for Save */
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-weight: bold;
    transition: background-color 0.3s ease;
}

button[name="save"]:hover {
    background-color: #43a047;
}

/* --- Table Styling --- */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
}

table th, table td {
    padding: 15px;
    text-align: left;
    border: 1px solid #e0e0e0;
}

table th {
    background-color: #3f51b5;
    color: white;
    font-weight: bold;
    text-transform: uppercase;
    font-size: 14px;
}

table tr:nth-child(even) {
    background-color: #f8f8f8; /* Zebra-striping */
}

table tr:hover {
    background-color: #f1f1f1;
}

/* Action Link Styling (Delete) */
table td a {
    color: #f44336; /* Bright Red for Delete */
    text-decoration: none;
    font-weight: bold;
}

table td a:hover {
    text-decoration: underline;
    color: #e53935;
}
</style>
</head>
<body>
    <div class="container">
<h2>Daily Task</h2>

<form method="POST">
    <textarea name="task" required placeholder="Write task"></textarea><br>
    <input type="date" name="date" required>
    <button type="submit" name="save">Save</button>
</form>

<h3>Your Tasks</h3>
<table border="1">
<tr><th>Task</th><th>Date</th><th>Action</th></tr>
<?php
$res = mysqli_query($conn, "SELECT * FROM daily_task WHERE user_id=$uid ORDER BY date DESC");
while ($row = mysqli_fetch_assoc($res)) {
    echo "<tr>
        <td>{$row['task']}</td>
        <td>{$row['date']}</td>
        <td><a href='?del={$row['id']}'>Delete</a></td>
    </tr>";
}
?>
</table>
</div>
</body>
</html>
