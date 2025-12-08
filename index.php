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
    <link rel="stylesheet" href="style.css">
    <style>
        .login-options {
    display: flex;
    justify-content: space-between; /* space between two buttons */
    align-items: center;
    width: 100%;
    max-width: 400px;
    margin: 20px auto;
}

.login-options a {
    flex: 1;
    text-align: center;
    padding: 12px 15px;
    margin: 0 10px;
    background: #4CAF50;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    font-weight: bold;
    transition: 0.3s ease;
}

.login-options a.admin-btn {
    background: #1E88E5;
}

.login-options a:hover {
    opacity: 0.8;
}

    </style>
</head>
<body>

<div class="container">

    <h2 class="login-options">
    <a href="index.php" class="user-btn">User Login</a>
    <a href="admin/login.php" class="admin-btn">Admin Login</a>
    </h2>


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
        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Login</button>
    </form>

    <p class="register-link">
        Don't have an account? <a href="register.php">Register here</a>.
    </p>
</div>

</body>
</html>
