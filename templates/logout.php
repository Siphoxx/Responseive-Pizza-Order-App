<?php
session_start();

// Clear all session variables
$_SESSION = array();

// Destroy the session
session_destroy();

// Redirect to home page (go up one directory)
header('Location: ../index.php');
exit();
?>