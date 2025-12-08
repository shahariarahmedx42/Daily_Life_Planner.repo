<?php
session_start();
require_once __DIR__ . '/../config.php';

$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['errors']);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <style>
        body { font-family: Arial; background: #f2f2f2; }
        .box {
            width: 350px; margin: 80px auto; padding: 25px;
            background: #fff; border-radius: 8px;
            box-shadow: 0 0 8px #ccc;
        }
        input,button {
            width: 100%; padding: 12px; margin-top: 10px;
        }
        button {
            background: #007bff; color: white; border: none;
            cursor:pointer; border-radius: 5px;
        }
        button:hover { background:#0056b3; }
        .error { color:red; margin-top:10px; }
    </style>
</head>
<body>

<div class="box">
    <h2>Admin Login</h2>

    <?php foreach ($errors as $e): ?>
        <p class="error"><?= $e ?></p>
    <?php endforeach; ?>

    <form action="auth.php" method="POST">
        <input type="email" name="email" placeholder="Admin Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button>Login</button>
    </form>
</div>

</body>
</html>
