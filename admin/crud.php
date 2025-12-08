<?php
require_once '../config.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

// Your CRUD logic will go here
?>
<!DOCTYPE html>
<html>
<head>
    <title>CRUD Operations</title>
</head>
<body>

<h2>CRUD Panel</h2>

<p>Only admin can access this page.</p>

<a href="dashboard.php">Back to Dashboard</a>

</body>
</html>
