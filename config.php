<?php
// Database configuration
$servername = "localhost";
$username   = "root";
$password   = "";      // <-- Fixed (no space)
$dbname     = "my_database";

// Enable MySQLi error reporting (optional but helpful)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Set charset to UTF-8
$conn->set_charset("utf8mb4");
?>
