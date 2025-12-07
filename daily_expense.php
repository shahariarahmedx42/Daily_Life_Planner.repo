<?php
session_start();
require 'config.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$uid = $_SESSION['user_id'];

if (isset($_POST['save'])) {
    $item = $_POST['item'];
    $amount = $_POST['amount'];
    $date = $_POST['date'];
    mysqli_query($conn, "INSERT INTO daily_expense (user_id, item, amount, date) VALUES ('$uid','$item','$amount','$date')");
}

if (isset($_GET['del'])) {
    $id = $_GET['del'];
    mysqli_query($conn, "DELETE FROM daily_expense WHERE id=$id AND user_id=$uid");
}
?>
<!DOCTYPE html>
<html>
<head><title>Daily Expense</title><link rel="stylesheet" href="style.css"></head>
<body>
<div class="container">
<h2>Daily Expense Tracker</h2>

<form method="POST">
    <input type="text" name="item" placeholder="Item" required>
    <input type="number" step="0.01" name="amount" placeholder="Amount" required>
    <input type="date" name="date" required>
    <button name="save">Add</button>
</form>

<h3>Your Expenses</h3>
<table border="1">
<tr><th>Item</th><th>Amount</th><th>Date</th><th>Action</th></tr>
<?php
$res = mysqli_query($conn, "SELECT * FROM daily_expense WHERE user_id=$uid ORDER BY date DESC");
while ($row = mysqli_fetch_assoc($res)) {
    echo "<tr>
        <td>{$row['item']}</td>
        <td>{$row['amount']}</td>
        <td>{$row['date']}</td>
        <td><a href='?del={$row['id']}'>Delete</a></td>
    </tr>";
}
?>
</table>
</div>
</body>
</html>
