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
<head><title>Daily Expense</title>
<style>
    /* --- General Body and Layout --- */
body {
    font-family: 'Roboto', sans-serif;
    background-color: #f0f4f7; /* Soft light background */
    color: #333;
    line-height: 1.6;
    margin: 0;
    padding: 20px;
    display: flex;
    justify-content: center;
}

.container {
    width: 100%;
    max-width: 700px;
    background: #ffffff;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
}

h2 {
    text-align: center;
    color: #e91e63; /* Primary Pink/Red for finance theme */
    margin-bottom: 25px;
    padding-bottom: 10px;
    border-bottom: 3px solid #f48fb1;
}

h3 {
    color: #555;
    margin-top: 30px;
    margin-bottom: 15px;
}

/* --- Form Styling --- */
form {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 30px;
    padding: 20px;
    border: 1px solid #ffcdd2;
    border-radius: 8px;
    background-color: #fce4ec; /* Very light pink background for the form */
    align-items: center;
}

form input[type="text"],
form input[type="number"],
form input[type="date"] {
    flex: 1; /* Allows inputs to share space equally */
    min-width: 120px;
    padding: 12px;
    border: 1px solid #f06292;
    border-radius: 5px;
    font-size: 16px;
    box-sizing: border-box;
}

button[name="save"] {
    padding: 12px 20px;
    background-color: #4CAF50; /* Green for Add action */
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
    background-color: #e91e63;
    color: white;
    font-weight: bold;
    text-transform: uppercase;
}

table tr:nth-child(even) {
    background-color: #fcfcfc; /* Zebra-striping */
}

table tr:hover:not(.total-row) {
    background-color: #fff3f8;
}

/* Total Row Styling */
.total-row td {
    background-color: #ffccbc; /* Light Orange/Peach background */
    font-weight: bold;
    font-size: 1.1em;
    color: #d84315;
    border-top: 3px solid #e91e63;
}

/* Action Link Styling (Delete) */
table td a {
    color: #f44336;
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
$total_expense = 0; // Initialize total variable

while ($row = mysqli_fetch_assoc($res)) {
    $total_expense += $row['amount']; // Add current amount to total
    echo "<tr>
        <td>{$row['item']}</td>
        <td>{$row['amount']}</td>
        <td>{$row['date']}</td>
        <td><a href='?del={$row['id']}' onclick='return confirm(\"Are you sure you want to delete this expense?\");'>Delete</a></td>
    </tr>";
}
?>
<tr class="total-row">
    <td colspan="2"><strong>Total Expense</strong></td>
    <td><strong><?php echo number_format($total_expense, 2); ?></strong></td>
    <td></td>
</tr>
</table>

</table>
</div>
</body>
</html>
