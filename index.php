<?php
session_start();

$errors = $_SESSION['errors'] ?? [];
$success = $_SESSION['register_success'] ?? null;

unset($_SESSION['errors'], $_SESSION['register_success']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Panel</title>
    <style>
        /* --- General Body and Layout --- */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f4f8; /* Soft light background */
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            color: #333;
        }

        /* --- New: Top Right Admin Link Container --- */
        .header-bar {
            position: fixed; /* Fixed position relative to viewport */
            top: 0;
            left: 0;
            width: 100%;
            display: flex;
            justify-content: flex-end; /* Push content to the right */
            padding: 20px;
            box-sizing: border-box;
            z-index: 1000;
        }
        
        /* --- Admin Button Styling --- */
        .admin-btn {
            background: #28a745; /* Green for Admin */
            color: white;
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 5px;
            font-weight: bold;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            transition: background-color 0.3s ease;
        }

        .admin-btn:hover {
            background-color: #218838;
        }
        
        /* --- Main Login Container (Centered) --- */
        .container {
            background: #ffffff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15); 
            width: 100%;
            max-width: 400px; 
            margin-top: 50px; /* Ensure content is below the fixed header area */
        }
        
        /* --- Header/Title Styling (User Login becomes the main title) --- */
        .login-title {
            text-align: center;
            color: #3f51b5; /* Indigo Blue */
            margin-bottom: 30px; 
            font-size: 2em;
            font-weight: 700;
        }

        /* --- Form Styling (Retained and Enhanced) --- */
        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        label {
            font-weight: 600;
            color: #555;
            margin-top: 5px;
        }

        input[type="email"],
        input[type="password"] {
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
            width: 100%;
            box-sizing: border-box;
            transition: border-color 0.3s;
        }

        input[type="email"]:focus,
        input[type="password"]:focus {
            border-color: #3f51b5;
            outline: none;
            box-shadow: 0 0 5px rgba(63, 81, 181, 0.3);
        }

        button[type="submit"] {
            padding: 15px;
            background-color: #ff9800; /* Deep Orange */
            color: white; 
            border: none;
            border-radius: 5px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease;
            margin-top: 10px;
        }

        button[type="submit"]:hover {
            background-color: #fb8c00;
        }
        
        /* --- Message Styling --- */
        .success {
            background-color: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #a5d6a7;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .error-messages { margin-bottom: 20px; }
        
        .error {
            background-color: #fbecec;
            color: #d32f2f;
            border: 1px solid #ef9a9a;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 5px;
            text-align: center;
        }

        /* --- Register Link --- */
        .register-link {
            text-align: center;
            margin-top: 25px;
            font-size: 16px;
        }

        .register-link a {
            color: #3f51b5;
            text-decoration: none;
            font-weight: bold;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

    </style>
</head>
<body>
    <div class="header-bar">
        <a href="admin/login.php" class="admin-btn">Admin Login</a>
    </div>

    <div class="container">
        <h2 class="login-title">User Login</h2>

        <?php if ($success): ?>
            <p class="success"><?= htmlspecialchars($success) ?></p>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="error-messages">
                <?php foreach ($errors as $error): ?>
                    <p class="error"><?= htmlspecialchars($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="auth/login.php" method="POST">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" required>

            <label for="password">Password</label>
            <input type="password" name="password" id="password" required>

            <button type="submit">Login</button>
        </form>

        <p class="register-link">
            Don't have an account? <a href="register.php">Register here</a>.
        </p>
    </div>

</body>
</html>