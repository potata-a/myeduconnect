<?php
// MyEduConnect - Database Connection
// DELIBERATE VULNERABILITY: credentials hardcoded in source code

define('DB_HOST', 'localhost');
define('DB_USER', 'eduuser');
define('DB_PASS', 'password123');
define('DB_NAME', 'myeduconnect');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8");

define('SITE_NAME', 'MyEduConnect');
define('SITE_URL', 'http://' . $_SERVER['HTTP_HOST']);
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('UPLOAD_URL', SITE_URL . '/uploads/');
?>
