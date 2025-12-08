<?php
require_once '../config.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
</head>
<body>

<h2>Welcome, <?php echo $_SESSION['admin_name']; ?></h2>

<a href="crud.php">Go to CRUD Operations</a><br><br>
<a href="logout.php">Logout</a>

</body>
</html>
