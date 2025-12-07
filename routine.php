<?php
session_start();
require 'config.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$uid = $_SESSION['user_id'];

if (isset($_POST['save'])) {
    $day = $_POST['day'];
    $subject = $_POST['subject'];
    $time = $_POST['time'];
    mysqli_query($conn, "INSERT INTO routine (user_id, day, subject, time) VALUES ('$uid','$day','$subject','$time')");
}

if (isset($_GET['del'])) {
    $id = $_GET['del'];
    mysqli_query($conn, "DELETE FROM routine WHERE id=$id AND user_id=$uid");
}
?>
<!DOCTYPE html>
<html>
<head><title>Routine</title><link rel="stylesheet" href="style.css"></head>
<body>
    <div class="container">
<h2>Routine</h2>

<form method="POST">
    <select name="day">
        <option>Saturday</option>
        <option>Sunday</option>
        <option>Monday</option>
        <option>Tuesday</option>
        <option>Wednesday</option>
        <option>Thursday</option>
        <option>Friday</option>
    </select>

    <input type="text" name="subject" placeholder="Subject" required>
    <input type="text" name="time" placeholder="Time (e.g. 10:00 AM)" required>
    <button name="save">Add</button>
</form>

<h3>Your Routine</h3>
<table border="1">
<tr><th>Day</th><th>Subject</th><th>Time</th><th>Action</th></tr>
<?php
$res = mysqli_query($conn, "SELECT * FROM routine WHERE user_id=$uid ORDER BY id DESC");
while ($row = mysqli_fetch_assoc($res)) {
    echo "<tr>
        <td>{$row['day']}</td>
        <td>{$row['subject']}</td>
        <td>{$row['time']}</td>
        <td><a href='?del={$row['id']}'>Delete</a></td>
    </tr>";
}
?>
</table>
</div>
</body>
</html>
