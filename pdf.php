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
    <link rel="stylesheet" href="style.css">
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