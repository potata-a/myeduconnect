<?php
$pageTitle = 'Manage Users';
require_once '../includes/header.php';
if (!isLoggedIn() || $_SESSION['role'] !== 'admin') { header('Location: /dashboard.php'); exit(); }
$users = $conn->query("SELECT * FROM users ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);
?>
<div class="admin-layout">
<nav class="admin-sidebar">
    <a href="/admin/index.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
    <a href="/admin/users.php" class="active"><i class="fas fa-users"></i> Users</a>
    <a href="/admin/courses.php"><i class="fas fa-book"></i> Courses</a>
    <a href="/admin/upload.php"><i class="fas fa-upload"></i> File Upload</a>
    <a href="/admin/payments.php"><i class="fas fa-money-bill"></i> Payments</a>
    <a href="/index.php"><i class="fas fa-arrow-left"></i> Back to Site</a>
</nav>
<div class="admin-content">
    <h1 style="margin-bottom:24px;color:#094f4f;">Manage Users</h1>
    <div class="table-container card"><div class="card-body" style="padding:0;">
    <table>
        <tr><th>ID</th><th>Username</th><th>Email</th><th>Full Name</th><th>Role</th><th>Password Hash</th><th>Joined</th></tr>
        <?php foreach ($users as $u): ?>
        <tr>
            <td><?php echo $u['id']; ?></td>
            <td><?php echo htmlspecialchars($u['username']); ?></td>
            <td><?php echo htmlspecialchars($u['email']); ?></td>
            <td><?php echo htmlspecialchars($u['full_name']); ?></td>
            <td><span class="badge badge-<?php echo $u['role']; ?>"><?php echo $u['role']; ?></span></td>
            <!-- DELIBERATE VULNERABILITY: exposes password hashes to admin -->
            <td style="font-family:monospace;font-size:0.8rem;"><?php echo $u['password']; ?></td>
            <td><?php echo date('d M Y', strtotime($u['created_at'])); ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
    </div></div>
</div>
</div>
<?php require_once '../includes/footer.php'; ?>
