<?php
require_once __DIR__ . '/../config.php';

$name = "Admin";
$email = "admin@mail.com";
$country = "BD";
$password = password_hash("admin123", PASSWORD_DEFAULT);
$role = "admin";
$is_active = 1;

// Prepare query (6 columns → 6 placeholders)
$stmt = $conn->prepare("INSERT INTO users (name, email, country, password, role, is_active) 
                        VALUES (?, ?, ?, ?, ?, ?)");

$stmt->bind_param("sssssi", $name, $email, $country, $password, $role, $is_active);

if ($stmt->execute()) {
    echo "Admin created successfully!";
} else {
    echo "Error: " . $conn->error;
}
