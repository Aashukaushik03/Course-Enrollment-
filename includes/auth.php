<?php
// Check if user is logged in as student
function isStudentLoggedIn() {
    return isset($_SESSION['student_id']);
}

// Check if user is logged in as admin
function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']);
}

// Redirect if not logged in as student
function requireStudentLogin() {
    if (!isStudentLoggedIn()) {
        header("Location: /student/login.php");
        exit();
    }
}

// Redirect if not logged in as admin
function requireAdminLogin() {
    if (!isAdminLoggedIn()) {
        header("Location: /admin/login.php");
        exit();
    }
}

// Logout function
function logout() {
    session_destroy();
    header("Location: ../index.php");
    exit();
}
?>