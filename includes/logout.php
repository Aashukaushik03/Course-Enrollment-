<?php
include 'config.php';
include 'auth.php';

// Destroy all session data
session_destroy();

// Redirect to home page
header("Location: ../index.php");
exit();
?>