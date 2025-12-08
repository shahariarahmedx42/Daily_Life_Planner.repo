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
    <style>
        /* --- General Body and Layout --- */
body {
    font-family: 'Georgia', serif; /* Classic, readable font for a diary */
    background-color: #fafafa; /* Off-white background like aged paper */
    color: #333;
    line-height: 1.6;
    margin: 0;
    padding: 30px;
    display: flex;
    justify-content: center;
}

.container {
    width: 100%;
    max-width: 800px;
    background: #ffffff;
    padding: 40px;
    border-radius: 10px;
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1); /* Soft shadow for depth */
    border: 1px solid #ddd;
}

h2 {
    text-align: center;
    color: #4a148c; /* Deep Purple for a sophisticated look */
    margin-bottom: 30px;
    border-bottom: 2px dashed #e0e0e0;
    padding-bottom: 10px;
}

h3 {
    color: #6a5acd; /* Medium Purple */
    margin-top: 40px;
    margin-bottom: 15px;
    font-style: italic;
    font-weight: normal;
}

/* --- Form Styling --- */
form {
    display: flex;
    flex-direction: column;
    gap: 15px;
    margin-bottom: 30px;
    padding: 20px;
    border: 1px solid #f3e5f5; /* Very light purple border */
    border-radius: 8px;
    background-color: #fcfcfc;
}

textarea[name="diary"] {
    padding: 15px;
    border: 1px solid #d1c4e9;
    border-radius: 5px;
    min-height: 150px;
    resize: vertical;
    font-size: 16px;
    font-family: 'Georgia', serif;
}

input[type="date"] {
    padding: 10px;
    border: 1px solid #d1c4e9;
    border-radius: 5px;
    font-size: 16px;
    width: 100%; /* Take full width */
    box-sizing: border-box;
}

.save-btn, .print-btn {
    padding: 12px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-weight: bold;
    transition: background-color 0.3s ease;
    margin-top: 10px;
}

.save-btn {
    background-color: #7b1fa2; /* Darker Purple for save action */
    color: white;
}

.save-btn:hover {
    background-color: #6a1b9a;
}

.print-btn {
    background-color: #e0e0e0; /* Gray for print action */
    color: #333;
    margin-left: 0; /* Align with other form elements if they are stacked */
}

.print-btn:hover {
    background-color: #bdbdbd;
}

/* --- Table Styling --- */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

table th, table td {
    padding: 15px;
    text-align: left;
    border-bottom: 1px solid #eee;
}

table th {
    background-color: #f5f5f5;
    color: #4a148c;
    font-weight: bold;
}

table tr:nth-child(even) {
    background-color: #fcfcfc;
}

table tr:hover {
    background-color: #f9f9f9;
}

table td:first-child {
    /* Style for the main diary note content */
    white-space: pre-wrap; /* Preserves whitespace and wraps long content */
    font-style: italic;
    color: #444;
}

/* Action Link Styling (Delete) */
.del-btn {
    color: #d32f2f; /* Red for Delete */
    text-decoration: none;
    font-weight: bold;
}

.del-btn:hover {
    text-decoration: underline;
    color: #c62828;
}

/* --- Print Media Query for Clean Printing --- */
@media print {
    body {
        background-color: white;
        padding: 0;
    }

    .container {
        box-shadow: none;
        border: none;
        padding: 0;
        margin: 0;
    }

    /* Hide form and action columns when printing */
    .no-print, 
    .no-print a,
    .no-print button,
    .print-btn {
        display: none !important;
    }

    table {
        border: 1px solid #333;
    }
    
    table th, table td {
        border: 1px solid #999;
    }
    
    h2, h3 {
        color: #333 !important;
        border-bottom: 1px solid #333 !important;
    }
}
    </style>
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
