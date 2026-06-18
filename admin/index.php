<?php
$pageTitle = 'Admin Panel';
require_once '../includes/header.php';
if (!isLoggedIn() || $_SESSION['role'] !== 'admin') { header('Location: /dashboard.php'); exit(); }

$total_users   = $conn->query("SELECT COUNT(*) as c FROM users")->fetch_assoc()['c'];
$total_courses = $conn->query("SELECT COUNT(*) as c FROM courses")->fetch_assoc()['c'];
$total_enrols  = $conn->query("SELECT COUNT(*) as c FROM enrolments")->fetch_assoc()['c'];
$total_revenue = $conn->query("SELECT SUM(amount) as s FROM payments WHERE status='success'")->fetch_assoc()['s'];
?>
<div class="admin-layout">
<nav class="admin-sidebar">
    <a href="/admin/index.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
    <a href="/admin/users.php"><i class="fas fa-users"></i> Users</a>
    <a href="/admin/courses.php"><i class="fas fa-book"></i> Courses</a>
    <a href="/admin/upload.php"><i class="fas fa-upload"></i> File Upload</a>
    <a href="/admin/payments.php"><i class="fas fa-money-bill"></i> Payments</a>
    <a href="/index.php"><i class="fas fa-arrow-left"></i> Back to Site</a>
</nav>
<div class="admin-content">
    <h1 style="margin-bottom:24px;color:#094f4f;">Admin Dashboard</h1>
    <div class="dashboard-grid">
        <div class="stat-card"><div class="stat-icon teal"><i class="fas fa-users"></i></div><div class="stat-info"><h3><?php echo $total_users; ?></h3><p>Total Users</p></div></div>
        <div class="stat-card"><div class="stat-icon orange"><i class="fas fa-book"></i></div><div class="stat-info"><h3><?php echo $total_courses; ?></h3><p>Courses</p></div></div>
        <div class="stat-card"><div class="stat-icon green"><i class="fas fa-user-check"></i></div><div class="stat-info"><h3><?php echo $total_enrols; ?></h3><p>Enrolments</p></div></div>
        <div class="stat-card"><div class="stat-icon red"><i class="fas fa-money-bill-wave"></i></div><div class="stat-info"><h3>RM <?php echo number_format($total_revenue ?? 0, 2); ?></h3><p>Revenue</p></div></div>
    </div>
</div>
</div>
<?php require_once '../includes/footer.php'; ?>
