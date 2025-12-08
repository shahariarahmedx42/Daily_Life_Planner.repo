<?php
session_start();
require 'config.php';

// Debug mode - remove in production
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['user_id'])) { 
    header("Location: login.php"); 
    exit(); 
}

$uid = $_SESSION['user_id'];

// Handle form submission
if (isset($_POST['save'])) {
    // Debug: Check what's being posted
    echo "<pre>POST data: ";
    print_r($_POST);
    echo "</pre>";
    
    // Sanitize and validate input
    $meal = mysqli_real_escape_string($conn, $_POST['meal']);
    $cost = mysqli_real_escape_string($conn, $_POST['cost']);
    $date = mysqli_real_escape_string($conn, $_POST['date']);
    
    // Debug: Check variable values
    echo "<pre>Variables: meal=$meal, cost=$cost, date=$date</pre>";
    
    // Validate cost is numeric
    if (!is_numeric($cost)) {
        die("Error: Bazar cost must be a number.");
    }
    
    // Insert into database
    $sql = "INSERT INTO mess_meal (user_id, meal, bazar_cost, date) 
            VALUES ('$uid', '$meal', '$cost', '$date')";
    
    echo "<pre>SQL Query: $sql</pre>";
    
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Record added successfully!');</script>";
        // Redirect to clear POST data
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// Handle delete
if (isset($_GET['del'])) {
    $id = mysqli_real_escape_string($conn, $_GET['del']);
    
    // First check if record belongs to user
    $check_sql = "SELECT * FROM mess_meal WHERE id='$id' AND user_id='$uid'";
    $check_result = mysqli_query($conn, $check_sql);
    
    if (mysqli_num_rows($check_result) > 0) {
        $delete_sql = "DELETE FROM mess_meal WHERE id='$id' AND user_id='$uid'";
        if (mysqli_query($conn, $delete_sql)) {
            echo "<script>alert('Record deleted successfully!');</script>";
            header("Location: " . $_SERVER['PHP_SELF']);
            exit();
        } else {
            echo "Error deleting record: " . mysqli_error($conn);
        }
    } else {
        echo "Error: Record not found or you don't have permission to delete it.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Mess Meal</title>
    <style>body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f4f7f6; /* Light, calming background */
    color: #333;
    line-height: 1.6;
    margin: 0;
    padding: 20px;
    display: flex;
    justify-content: center;
}

.container {
    width: 100%;
    max-width: 700px; /* Constrain width for better readability */
    background: #ffffff;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); /* Soft shadow for depth */
}

h2, h3 {
    text-align: center;
    color: #007bff; /* Primary color for headings */
    margin-bottom: 25px;
}

/* --- Form Styling --- */
form {
    display: flex;
    flex-wrap: wrap; /* Allows wrapping on smaller screens */
    gap: 10px;
    justify-content: space-between;
    margin-bottom: 30px;
    padding: 15px;
    border: 1px solid #ddd;
    border-radius: 5px;
    background-color: #f9f9f9;
}

form input[type="text"],
form input[type="number"],
form input[type="date"] {
    flex-grow: 1; /* Allows inputs to take up available space */
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
    box-sizing: border-box; /* Include padding and border in the element's total width and height */
    min-width: 120px;
}

form button[type="submit"] {
    padding: 10px 15px;
    background-color: #28a745; /* Green for 'Add' action */
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

form button[type="submit"]:hover {
    background-color: #218838;
}

/* --- Table Styling --- */
table {
    width: 100%;
    border-collapse: collapse; /* Removes double borders */
    margin-top: 20px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
}

table th, table td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #e0e0e0;
}

table th {
    background-color: #007bff;
    color: white;
    font-weight: bold;
    text-transform: uppercase;
}

table tr:nth-child(even) {
    background-color: #f8f8f8; /* Zebra-striping for readability */
}

table tr:hover {
    background-color: #f1f1f1;
}

/* Total row styling */
table tr:last-child td {
    border-top: 2px solid #007bff;
    font-size: 1.1em;
    background-color: #eaf3ff;
}

/* Action Link Styling */
.delete-link {
    color: #dc3545; /* Red for 'Delete' action */
    text-decoration: none;
    font-weight: bold;
    transition: color 0.3s ease;
}

.delete-link:hover {
    color: #c82333;
    text-decoration: underline;
}

/* No records message */
p {
    text-align: center;
    padding: 20px;
    background-color: #fff3cd;
    border: 1px solid #ffeeba;
    color: #856404;
    border-radius: 5px;
}</style>
</head>
<body>
    <div class="container">
        <h2>Mess Meal Record</h2>
        
        <form method="POST">
            <input type="text" name="meal" placeholder="Meal name (e.g., Lunch, Dinner)" required>
            <input type="number" step="0.01" name="cost" placeholder="Bazar Cost" required>
            <input type="date" name="date" value="<?php echo date('Y-m-d'); ?>" required>
            <button type="submit" name="save">Add Meal</button>
        </form>

        <h3>Meal History</h3>
        <?php
        // Fetch and display records
        $sql = "SELECT * FROM mess_meal WHERE user_id='$uid' ORDER BY date DESC";
        $result = mysqli_query($conn, $sql);
        
        if (mysqli_num_rows($result) > 0) {
        ?>
        <table border="1">
            <tr>
                <th>ID</th>
                <th>Meal</th>
                <th>Bazar Cost</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
            <?php
            $total_cost = 0;
            while ($row = mysqli_fetch_assoc($result)) {
                $total_cost += $row['bazar_cost'];
                echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['meal']}</td>
                    <td>৳" . number_format($row['bazar_cost'], 2) . "</td>
                    <td>{$row['date']}</td>
                    <td>
                        <a href='?del={$row['id']}' class='delete-link' 
                           onclick='return confirm(\"Are you sure you want to delete this record?\");'>
                            Delete
                        </a>
                    </td>
                </tr>";
            }
            ?>
            <tr>
                <td colspan="2"><strong>Total</strong></td>
                <td><strong>৳<?php echo number_format($total_cost, 2); ?></strong></td>
                <td colspan="2"></td>
            </tr>
        </table>
        <?php
        } else {
            echo "<p>No meal records found. Add your first meal above!</p>";
        }
        
        // Close database connection
        mysqli_close($conn);
        ?>
    </div>
</body>
</html>