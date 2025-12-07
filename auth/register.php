<?php
session_start();
require_once '../config.php';

function sanitize_input($data) {
    return htmlspecialchars(stripslashes(trim($data)), ENT_QUOTES, 'UTF-8');
}

// Only allow POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../register.php");
    exit();
}

// Get form data
$name = sanitize_input($_POST['name'] ?? '');
$email = sanitize_input($_POST['email'] ?? '');
$country = sanitize_input($_POST['country'] ?? '');
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

$errors = [];

// Validation
if (empty($name)) $errors[] = "Name is required";
if (empty($email)) {
    $errors[] = "Email is required";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Invalid email format";
}
if (empty($country)) $errors[] = "Country is required";

if (empty($password)) {
    $errors[] = "Password is required";
} elseif (strlen($password) < 6) {
    $errors[] = "Password must be at least 6 characters";
}
if ($password !== $confirm_password) {
    $errors[] = "Passwords do not match";
}

// Check for existing email
if (empty($errors)) {
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $errors[] = "Email already registered";
    }

    $stmt->close();
}

// Register user
if (empty($errors)) {
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (name, email, country, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $country, $hashed_password);

    if ($stmt->execute()) {

        // Redirect to login page with success message
        $_SESSION['register_success'] = "Registration successful! Please log in.";

        $stmt->close();
        $conn->close();

        header("Location: ../index.php");
        exit();
    } else {
        $errors[] = "Registration failed. Please try again.";
    }

    $stmt->close();
}

// Store and redirect back with errors
$_SESSION['errors'] = $errors;
$_SESSION['old_input'] = [
    'name' => $name,
    'email' => $email,
    'country' => $country
];

$conn->close();
header("Location: ../register.php");
exit();
