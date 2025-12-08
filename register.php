<?php
session_start();
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old_input'] ?? [];

unset($_SESSION['errors'], $_SESSION['old_input']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account</title>
<style>
   * { margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
    background: #f8fafc;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
}

.container {
    background: white;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    padding: 40px;
    width: 100%;
    max-width: 420px;
}

h2 {
    color: #1a1a1a;
    text-align: center;
    margin-bottom: 30px;
    font-weight: 600;
    font-size: 24px;
}

.error-messages {
    background: #fff5f5;
    border-left: 4px solid #f56565;
    padding: 12px 16px;
    margin-bottom: 20px;
    border-radius: 4px;
}

.error {
    color: #c53030;
    font-size: 14px;
}

form {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

label {
    color: #4a5568;
    font-size: 14px;
    font-weight: 500;
}

input {
    padding: 12px;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    font-size: 15px;
    transition: border-color 0.2s;
}

input:focus {
    outline: none;
    border-color: #4299e1;
    box-shadow: 0 0 0 3px rgba(66, 153, 225, 0.15);
}

button {
    background: #4299e1;
    color: white;
    border: none;
    padding: 14px;
    border-radius: 6px;
    font-size: 16px;
    font-weight: 500;
    cursor: pointer;
    transition: background 0.2s;
    margin-top: 10px;
}

button:hover {
    background: #3182ce;
}

.register-link {
    text-align: center;
    margin-top: 24px;
    color: #718096;
    font-size: 14px;
}

.register-link a {
    color: #4299e1;
    text-decoration: none;
    font-weight: 500;
}

.register-link a:hover {
    text-decoration: underline;
}
</style>
</head>
<body>

<div class="container">

    <h2>Create Account</h2>

    <?php if (!empty($errors)): ?>
        <div class="error-messages">
            <?php foreach ($errors as $error): ?>
                <p class="error"><?= htmlspecialchars($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form action="auth/register.php" method="POST">
        <label>Full Name</label>
        <input type="text" name="name" value="<?= htmlspecialchars($old['name'] ?? '') ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>" required>

        <label>Country</label>
        <input type="text" name="country" value="<?= htmlspecialchars($old['country'] ?? '') ?>" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <label>Confirm Password</label>
        <input type="password" name="confirm_password" required>

        <button type="submit">Register</button>
    </form>

    <p class="register-link">
        Already have an account? <a href="index.php">Login here</a>.
    </p>

</div>

</body>
</html>
