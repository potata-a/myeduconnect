<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' | ' . SITE_NAME : SITE_NAME; ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<nav class="navbar">
    <div class="nav-container">
        <a href="/index.php" class="nav-brand">
            <i class="fas fa-graduation-cap"></i> MyEduConnect
        </a>
        <div class="nav-links">
            <a href="/courses.php"><i class="fas fa-book"></i> Courses</a>
            <?php if (isLoggedIn()): ?>
                <a href="/dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                <?php if ($_SESSION['role'] === 'admin'): ?>
                    <a href="/admin/index.php"><i class="fas fa-cog"></i> Admin</a>
                <?php endif; ?>
                <a href="/profile.php"><i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['username']); ?></a>
                <a href="/logout.php" class="btn-nav-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
            <?php else: ?>
                <a href="/login.php" class="btn-nav-login">Login</a>
                <a href="/register.php" class="btn-nav-register">Register</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
