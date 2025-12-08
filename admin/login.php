<?php
require_once __DIR__ . '/../config.php';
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

    // Authenticate admin
    if (empty($errors)) {
        // Query for admin with admin role/privileges
        $stmt = $conn->prepare("SELECT id, name, email, password, role, is_active FROM users WHERE email = ? AND role = 'admin'");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        // Admin email exists?
        if ($result->num_rows === 1) {
            $admin = $result->fetch_assoc();

            // Check if admin is active
            if ($admin['is_active'] != 1) {
                $errors[] = "Admin account is deactivated";
            } else {
                // Check password
                if (password_verify($password, $admin['password'])) {

                    // Admin login success
                    $_SESSION['admin_id'] = $admin['id'];
                    $_SESSION['admin_name'] = $admin['name'];
                    $_SESSION['admin_email'] = $admin['email'];
                    $_SESSION['admin_role'] = $admin['role'];
                    $_SESSION['admin_logged_in'] = true;
                    $_SESSION['admin_expire_time'] = time() + 3600; // expires in 1 hour

                    header("Location: ../admin/dashboard.php");
                    exit();

                } else {
                    // Wrong password
                    $errors[] = "Email and password do not match";
                }
            }

        } else {
            // Admin email not found
            $errors[] = "Invalid admin credentials";
        }

        $stmt->close();
    }

    // Redirect back with errors
    $_SESSION['errors'] = $errors;
    header("Location: ../admin/login.php");
    exit();
}

// Direct access → redirect to admin login
header("Location: ..//login.php");
exit();

$conn->close();