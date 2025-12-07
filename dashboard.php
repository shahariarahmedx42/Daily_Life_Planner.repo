<?php
require_once 'config.php';
session_start();

// Check Login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h2>Welcome <?php echo htmlspecialchars($username); ?> </h2>
    <p><center><b>Enjoy your daily activity.</b></center></p>

    <div class="cards">

        <div class="card">
            <h3>Daily Task</h3>
            <p>Manage your everyday tasks</p>
            <a href="daily_task.php">Open →</a>
        </div>

        <div class="card">
            <h3>Daily Diary</h3>
            <p>Write thoughts, feelings & notes</p>
            <a href="daily_diary.php">Open →</a>
        </div>

        <div class="card">
            <h3>Daily Expense</h3>
            <p>Track your daily spending</p>
            <a href="daily_expense.php">Open →</a>
        </div>

        <div class="card">
            <h3>Goals</h3>
            <p>Track your short & long-term goals</p>
            <a href="goals.php">Open →</a>
        </div>

        <div class="card">
            <h3>Mess Meal</h3>
            <p>Record meals & bills</p>
            <a href="mess_meal.php">Open →</a>
        </div>

        <div class="card">
            <h3>PDF Manager</h3>
            <p>Upload & manage important PDFs</p>
            <a href="pdf.php">Open →</a>
        </div>

        <div class="card">
            <h3>Routine</h3>
            <p>Your weekly class/work routine</p>
            <a href="routine.php">Open →</a>
        </div>

    </div>

    <!-- Logout Button Right Side -->
    <div style="text-align:right; margin-top:30px;">
        <a href="logout.php" class="logout-btn"
           style="display:inline-block; padding:10px 20px; background:#ff4d4d; color:white;
                  text-decoration:none; border-radius:6px; font-weight:bold;">
            Logout
        </a>
    </div>

</div>

</body>
</html>
