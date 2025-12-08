<?php
session_start();
require_once __DIR__ . '/../config.php';

// Sanitize input
function sanitize_input($data) {
    return htmlspecialchars(stripslashes(trim($data)), ENT_QUOTES, 'UTF-8');
}

// Only process POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = sanitize_input($_POST['email']);
    $password = $_POST['password'];
    $errors = [];

    // Validation
    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    if (empty($password)) {
        $errors[] = "Password is required.";
    }

    // Authenticate admin only
    if (empty($errors)) {

        $stmt = $conn->prepare("SELECT id, name, email, password, role, is_active 
                                FROM users 
                                WHERE email = ? AND role = 'admin' LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {

            $admin = $result->fetch_assoc();

            // Check active or not
            if ($admin['is_active'] != 1) {
                $errors[] = "Your admin account is deactivated.";
            } else {

                // Verify password
                if (password_verify($password, $admin['password'])) {

                    // Login success
                    $_SESSION['admin_id'] = $admin['id'];
                    $_SESSION['admin_name'] = $admin['name'];
                    $_SESSION['admin_role'] = $admin['role'];
                    $_SESSION['admin_logged_in'] = true;
                    $_SESSION['admin_expire_time'] = time() + 3600; // 1 hour session

                    header("Location: dashboard.php");
                    exit();

                } else {
                    $errors[] = "Incorrect email or password.";
                }
            }

        } else {
            $errors[] = "Admin account not found.";
        }

        $stmt->close();
    }

    // Return errors
    $_SESSION['errors'] = $errors;
    header("Location: login.php");
    exit();
}

// If directly accessed
header("Location: login.php");
exit();
?>
