<?php
session_start();
require 'config.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$uid = $_SESSION['user_id'];

if (isset($_POST['upload'])) {
    $file = $_FILES['pdf']['name'];
    $path = "uploads/" . time() . "_" . $file;
    move_uploaded_file($_FILES['pdf']['tmp_name'], $path);
    
    // Generate unique token for shareable link
    $share_token = bin2hex(random_bytes(16));
    
    mysqli_query($conn, "INSERT INTO pdf_files (user_id, file_name, file_path, uploaded_on, share_token) 
    VALUES ('$uid','$file','$path',NOW(),'$share_token')");
}

if (isset($_GET['del'])) {
    $id = $_GET['del'];
    $res = mysqli_query($conn, "SELECT file_path FROM pdf_files WHERE id=$id");
    $row = mysqli_fetch_assoc($res);
    unlink($row['file_path']);
    mysqli_query($conn, "DELETE FROM pdf_files WHERE id=$id AND user_id=$uid");
}

if (isset($_GET['regenerate'])) {
    $id = $_GET['regenerate'];
    $new_token = bin2hex(random_bytes(16));
    mysqli_query($conn, "UPDATE pdf_files SET share_token='$new_token' WHERE id=$id AND user_id=$uid");
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>PDF Manager</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }
        
        body {
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
            padding: 20px;
            min-height: 100vh;
        }
        
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }
        
        h2 {
            color: #2c3e50;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #3498db;
        }
        
        h3 {
            color: #2c3e50;
            margin: 25px 0 15px 0;
        }
        
        /* Upload Form */
        form {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            border: 2px dashed #3498db;
            margin-bottom: 25px;
        }
        
        input[type="file"] {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            width: 100%;
            margin-bottom: 15px;
            background: white;
        }
        
        /* Buttons */
        button {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        button[name="upload"] {
            background: #3498db;
            color: white;
            font-size: 16px;
        }
        
        button[name="upload"]:hover {
            background: #2980b9;
        }
        
        .print-btn {
            background: #27ae60;
            color: white;
        }
        
        .print-btn:hover {
            background: #219653;
        }
        
        .share-btn {
            background: #9b59b6;
            color: white;
        }
        
        .share-btn:hover {
            background: #8e44ad;
        }
        
        .regenerate-btn, .delete-btn {
            display: inline-block;
            padding: 8px 15px;
            text-decoration: none;
            border-radius: 4px;
            margin: 3px;
            font-size: 14px;
        }
        
        .regenerate-btn {
            background: #f39c12;
            color: white;
        }
        
        .regenerate-btn:hover {
            background: #d68910;
        }
        
        .delete-btn {
            background: #e74c3c;
            color: white;
        }
        
        .delete-btn:hover {
            background: #c0392b;
        }
        
        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        
        th {
            background: #34495e;
            color: white;
            padding: 12px 15px;
            text-align: left;
            font-weight: 600;
        }
        
        td {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }
        
        tr:hover {
            background-color: #f9f9f9;
        }
        
        tr:last-child td {
            border-bottom: none;
        }
        
        .action-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
            margin-top: 5px;
        }
        
        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            z-index: 1000;
        }
        
        .modal-content {
            background-color: white;
            margin: 10% auto;
            padding: 30px;
            border-radius: 8px;
            width: 90%;
            max-width: 500px;
            position: relative;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
        }
        
        .close {
            position: absolute;
            right: 20px;
            top: 15px;
            font-size: 28px;
            cursor: pointer;
            color: #777;
        }
        
        .close:hover {
            color: #000;
        }
        
        .share-link {
            background: #f8f9fa;
            padding: 12px;
            border-radius: 4px;
            word-break: break-all;
            margin: 15px 0;
            border: 1px solid #ddd;
            font-family: monospace;
            font-size: 14px;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }
            
            th, td {
                padding: 10px;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .regenerate-btn, .delete-btn {
                display: block;
                text-align: center;
                margin: 5px 0;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Upload PDF</h2>
    
    <form method="POST" enctype="multipart/form-data">
        <input type="file" name="pdf" accept="application/pdf" required>
        <button name="upload">Upload</button>
    </form>

    <div style="margin: 20px 0; text-align: right;">
        <button onclick="window.print()" class="print-btn">Print This Page</button>
    </div>

    <h3>Your PDF Files</h3>
    <table border="1">
        <tr>
            <th>File</th>
            <th>Uploaded On</th>
            <th>Actions</th>
        </tr>
        <?php
        $res = mysqli_query($conn, "SELECT * FROM pdf_files WHERE user_id=$uid ORDER BY uploaded_on DESC");
        while ($row = mysqli_fetch_assoc($res)) {
            $shareable_link = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]" . dirname($_SERVER['PHP_SELF']) . "/share.php?token=" . $row['share_token'];
            
            echo "<tr>
                <td>
                    <a href='{$row['file_path']}' target='_blank'>{$row['file_name']}</a><br>
                    <div class='action-buttons'>
                        <button onclick=\"window.open('{$row['file_path']}', '_blank')\" class='print-btn'>View/Print</button>
                    </div>
                </td>
                <td>{$row['uploaded_on']}</td>
                <td>
                    <div class='action-buttons'>
                        <button onclick=\"showShareModal('{$shareable_link}', '{$row['file_name']}')\" class='share-btn'>Share</button>
                        <a href='?regenerate={$row['id']}' class='regenerate-btn'>Regenerate Link</a>
                        <a href='?del={$row['id']}' class='delete-btn' onclick=\"return confirm('Are you sure?')\">Delete</a>
                    </div>
                </td>
            </tr>";
        }
        ?>
    </table>
</div>

<!-- Share Modal -->
<div id="shareModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeShareModal()">&times;</span>
        <h3>Share PDF</h3>
        <p>Share this link to allow others to view the PDF:</p>
        <div id="shareLinkDisplay" class="share-link"></div>
        <div style="margin-top: 15px;">
            <button onclick="copyShareLink()" class="share-btn">Copy Link</button>
            <button onclick="shareViaEmail()" class="print-btn">Share via Email</button>
        </div>
    </div>
</div>

<script>
    // Share Modal Functions
    function showShareModal(link, filename) {
        document.getElementById('shareLinkDisplay').innerHTML = link;
        document.getElementById('shareModal').style.display = 'block';
    }
    
    function closeShareModal() {
        document.getElementById('shareModal').style.display = 'none';
    }
    
    function copyShareLink() {
        const link = document.getElementById('shareLinkDisplay').innerText;
        navigator.clipboard.writeText(link).then(() => {
            alert('Link copied to clipboard!');
        });
    }
    
    function shareViaEmail() {
        const link = document.getElementById('shareLinkDisplay').innerText;
        const subject = "Check out this PDF";
        const body = `View this PDF: ${link}`;
        window.location.href = `mailto:?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
    }
    
    // Close modal when clicking outside
    window.onclick = function(event) {
        const modal = document.getElementById('shareModal');
        if (event.target == modal) {
            closeShareModal();
        }
    }
</script>
</body>
</html>