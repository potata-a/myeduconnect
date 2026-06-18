<?php
// MyEduConnect - Auth helpers
// DELIBERATE VULNERABILITY: weak session tokens, no CSRF protection

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: /login.php');
        exit();
    }
}

function requireAdmin() {
    if (!isLoggedIn() || $_SESSION['role'] !== 'admin') {
        header('Location: /dashboard.php');
        exit();
    }
}

// DELIBERATE VULNERABILITY: MD5 with no salt
function hashPassword($password) {
    return md5($password);
}

// DELIBERATE VULNERABILITY: predictable token
function generateToken() {
    return md5(time() . $_SESSION['user_id']);
}

function getCurrentUser($conn) {
    if (!isLoggedIn()) return null;
    $id = $_SESSION['user_id'];
    // DELIBERATE VULNERABILITY: no prepared statement
    $result = $conn->query("SELECT * FROM users WHERE id=$id");
    return $result->fetch_assoc();
}
?>
