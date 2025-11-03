<?php
// Sanitize input data - FIXED VERSION
function sanitize($data) {
    if (is_array($data)) {
        return array_map('sanitize', $data);
    }
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

// Display success/error messages
function displayMessage($type, $message) {
    $safeMessage = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
    if ($type === 'success') {
        return '<div class="alert alert-success">' . $safeMessage . '</div>';
    } else {
        return '<div class="alert alert-danger">' . $safeMessage . '</div>';
    }
}

// Check if email already exists
function emailExists($pdo, $email, $table = 'students') {
    // Sanitize table name to prevent SQL injection
    $allowed_tables = ['students', 'instructors'];
    if (!in_array($table, $allowed_tables)) {
        return false;
    }
    
    $stmt = $pdo->prepare("SELECT * FROM $table WHERE email = ?");
    $stmt->execute([$email]);
    return $stmt->fetch() !== false;
}

// Validate email format
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// Sanitize for database (prevents SQL injection when used with prepared statements)
function sanitizeForDB($data) {
    return trim($data);
}

// Sanitize for HTML output
function sanitizeForHTML($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}
?>