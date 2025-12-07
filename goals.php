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
<head><title>Goals</title><link rel="stylesheet" href="style.css"></head>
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
