<?php
require_once '../config.php';

session_start();

// Sanitize input function
function sanitize_input($data) {
    return htmlspecialchars(stripslashes(trim($data)), ENT_QUOTES, 'UTF-8');
}

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = sanitize_input($_POST['email']);
    $password = $_POST['password'];

    $errors = [];

    // Validate email
    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }

    // Validate password
    if (empty($password)) {
        $errors[] = "Password is required";
    }

    // Authenticate user
    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT id, name, email, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        // Email exists?
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            // Check password
            if (password_verify($password, $user['password'])) {

                // Login success
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['logged_in'] = true;
                $_SESSION['expire_time'] = time() + 3600; // expires in 1 hour

                header("Location: ../dashboard.php");
                exit();

            } else {
                // Wrong password
                $errors[] = "Email and password do not match";
            }

        } else {
            // Email not found
            $errors[] = "Email and password not found";
        }

        $stmt->close();
    }

    // Redirect back with errors
    $_SESSION['errors'] = $errors;
    header("Location: ../index.php");
    exit();
}

// Direct access → redirect to login
header("Location: ../index.php");
exit();

$conn->close();
