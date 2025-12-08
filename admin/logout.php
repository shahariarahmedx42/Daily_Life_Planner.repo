<?php
session_start();
require_once __DIR__ . '/../config.php';

// Clear all session data
$_SESSION = array();
session_unset();
session_destroy();


header('Location: ../index.php');
exit();
?>