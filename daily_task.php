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
<head><title>Daily Task</title><link rel="stylesheet" href="style.css"></head>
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
