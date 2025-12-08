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
    <style>
        body {
    margin: 0;
    padding: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; /* Updated font for modern look */
    background: #eef1f6; /* Very light, professional background (Soft Blue/Gray) */
    color: #333; /* Dark gray for better readability */
}

.container {
    width: 90%;
    max-width: 1200px; /* Added max-width for large screens */
    margin: auto;
    padding-top: 40px;
    padding-bottom: 40px;
}

/* --- Dashboard Cards (Cards) --- */
.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); /* Responsive grid change */
    gap: 20px;
}

.card {
    /* Primary Accent Color (Deep Teal/Ocean Blue) */
    background: #00796B; 
    color: white; /* Text color inside the card */
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}

.card:hover {
    transform: translateY(-3px); /* Subtle lift effect on hover */
    box-shadow: 0 6px 15px rgba(0,0,0,0.15);
}

.card a {
    text-decoration: none;
    font-weight: bold;
    color: #B2DFDB; /* Light contrast color for link inside the card */
}

/* --- Logout Button --- */
.logout-btn {
    /* Action/Alert Color (Medium Crimson Red) */
    background: #D32F2F;
    padding: 12px 25px;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    font-weight: bold;
    display: inline-block; /* Essential for padding/margin on anchor tags */
    transition: background 0.3s ease;
}

.logout-btn:hover {
    background: #C62828;
}

/* --- Login Box (Forms) --- */
.login-box {
    width: 380px; /* Slightly wider for better spacing */
    margin: 100px auto;
    background: white;
    padding: 40px;
    border-radius: 10px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.15); /* More prominent shadow for focus */
}

input, button {
    width: 100%;
    padding: 12px;
    margin: 8px 0; /* Increased margin */
    border-radius: 5px;
    box-sizing: border-box; /* Ensures padding doesn't affect total width */
    border: 1px solid #ccc;
    font-size: 16px;
}

/* Specific styling for the submit button */
button {
    /* Secondary Action Color (Warm Orange/Amber) */
    background: #FFB300; 
    color: #333;
    border: none;
    font-weight: bold;
    cursor: pointer;
    margin-top: 15px;
    transition: background 0.3s ease;
}

button:hover {
    background: #FFA000;
}

/* --- Error Messages --- */
.error {
    /* Use a softer, official error red */
    color: #E53935;
    background: #FFEBEE; /* Very light red background for visibility */
    padding: 10px;
    border-radius: 5px;
    margin-bottom: 15px;
    border: 1px solid #E53935;
    text-align: center;
}
    </style>
</head>

<body>

<div class="container">

    <!-- Logout Button Right Side -->
    <div style="text-align:right; margin-top:10px;">
        <a href="logout.php" class="logout-btn"
           style="display:inline-block; padding:10px 20px; background:#ff4d4d; color:white;
                  text-decoration:none; border-radius:6px; font-weight:bold;">
            Logout
        </a>
    </div>

    <h2>Welcome <?php echo htmlspecialchars($username); ?> </h2>
    <p><b>Enjoy your daily activity.</p><br>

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

</div>

</body>
</html>
