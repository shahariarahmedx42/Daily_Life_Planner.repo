<?php

session_start();  // Always first!
require_once 'config.php'; 

session_start();

if (!isset($_SESSION['user_id'])) { 
    header("Location: index.php"); 
    exit(); 
}

$uid = (int)$_SESSION['user_id'];  // Cast to integer

if (isset($_POST['save'])) {
    $diary = mysqli_real_escape_string($conn, $_POST['diary']);
    $date = mysqli_real_escape_string($conn, $_POST['date']);
    $query = "INSERT INTO daily_diary (user_id, diary, date) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "iss", $uid, $diary, $date);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

if (isset($_GET['del'])) {
    $id = (int)$_GET['del'];
    $query = "DELETE FROM daily_diary WHERE id=? AND user_id=?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ii", $id, $uid);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

// Efficient total count
$count_query = "SELECT COUNT(*) as total FROM daily_diary WHERE user_id=?";
$count_stmt = mysqli_prepare($conn, $count_query);
mysqli_stmt_bind_param($count_stmt, "i", $uid);
mysqli_stmt_execute($count_stmt);
$count_result = mysqli_stmt_get_result($count_stmt);
$total_entries = mysqli_fetch_assoc($count_result)['total'];
mysqli_stmt_close($count_stmt);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Daily Diary - Planner Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
    <h2>Daily Diary</h2>


    <form method="POST" class="no-print">
        <textarea name="diary" required placeholder="Write your daily diary notes..."></textarea><br>
        <input type="date" name="date" required value="<?php echo date('Y-m-d'); ?>">
        <button type="submit" name="save" class="save-btn no-print">Save Diary</button>
        <button type="button" onclick="window.print()" class="print-btn">Print Diary</button>
    </form>

    <h3>Your Diary Notes (Total: <?php echo $total_entries; ?>)</h3>
    
    <table>
        <tr><th>Note</th><th>Date</th><th>Action</th></tr>
        <?php
        $query = "SELECT * FROM daily_diary WHERE user_id=? ORDER BY date DESC";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $uid);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        
        if (mysqli_num_rows($res) > 0) {
            while ($row = mysqli_fetch_assoc($res)) {
                echo "<tr>
                    <td>" . htmlspecialchars($row['diary']) . "</td>
                    <td>" . htmlspecialchars($row['date']) . "</td>
                    <td class='no-print'><a href='?del={$row['id']}' class='del-btn' onclick='return confirm(\"Delete this entry?\")'>Delete</a></td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='3' style='text-align:center; color:#666;'>No diary entries yet. Add your first entry above!</td></tr>";
        }
        mysqli_stmt_close($stmt);
        ?>
    </table>
    </div>
</body>
</html>
