<?php
session_start();
require 'config.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$uid = $_SESSION['user_id'];

// -------- ADD ROUTINE --------
if (isset($_POST['save'])) {
    $day = $_POST['day'];
    $subject = trim($_POST['subject']);
    $time = trim($_POST['time']);

    $stmt = $conn->prepare("INSERT INTO routine (user_id, day, subject, time) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $uid, $day, $subject, $time);
    $stmt->execute();

    header("Location: routine.php"); // Refresh
    exit();
}

// -------- DELETE ROUTINE --------
if (isset($_GET['del'])) {
    $id = intval($_GET['del']);

    $stmt = $conn->prepare("DELETE FROM routine WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $id, $uid);
    $stmt->execute();

    header("Location: routine.php"); // Refresh
    exit();
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>My Routine</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
        }

        .container {
            width: 700px;
            margin: 40px auto;
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px #ccc;
        }

        h2, h3 {
            text-align: center;
            margin-bottom: 20px;
        }

        form {
            display: flex;
            gap: 10px;
            margin-bottom: 25px;
        }

        input, select, button {
            padding: 10px;
            font-size: 14px;
        }

        button {
            background: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }

        button:hover {
            background: #0056b3;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        table th {
            background: #007bff;
            color: white;
            padding: 10px;
        }

        table td {
            padding: 10px;
            border: 1px solid #ddd;
        }

        .delete-btn {
            color: red;
            text-decoration: none;
        }

        .delete-btn:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="container">

        <h2>My Routine</h2>

        <!-- Add Form -->
        <form method="POST">
            <select name="day" required>
                <option value="">Select Day</option>
                <?php
                $days = ["Saturday","Sunday","Monday","Tuesday","Wednesday","Thursday","Friday"];
                foreach ($days as $d) {
                    echo "<option>$d</option>";
                }
                ?>
            </select>

            <input type="text" name="subject" placeholder="Subject" required>
            <input type="text" name="time" placeholder="Time (e.g. 10:00 AM)" required>

            <button name="save">Add</button>
        </form>
<h3>Your Routine</h3>

<?php
$days = ["Saturday","Sunday","Monday","Tuesday","Wednesday","Thursday","Friday"];

$stmt = $conn->prepare("SELECT id, day, subject, time FROM routine WHERE user_id = ? ORDER BY day, time");
$stmt->bind_param("i", $uid);
$stmt->execute();
$result = $stmt->get_result();

// Convert to array grouped by day
$routine = [];
while ($row = $result->fetch_assoc()) {
    $routine[$row['day']][] = $row;
}

// Display grouped routine
foreach ($days as $day) {
    echo "<h3 style='margin-top:20px; color:#007bff;'>$day</h3>";

    echo "<table>
            <tr>
                <th>Subject</th>
                <th>Time</th>
                <th>Action</th>
            </tr>";

    if (isset($routine[$day])) {
        foreach ($routine[$day] as $row) {
            echo "<tr>
                    <td>{$row['subject']}</td>
                    <td>{$row['time']}</td>
                    <td><a class='delete-btn' href='?del={$row['id']}'>Delete</a></td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='3' style='text-align:center;'>No class</td></tr>";
    }

    echo "</table>";
}
?>


    </div>
</body>
</html>
