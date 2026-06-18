<?php
$pageTitle = 'Manage Courses';
require_once '../includes/header.php';
if (!isLoggedIn() || $_SESSION['role'] !== 'admin') { header('Location: /dashboard.php'); exit(); }
$courses = $conn->query("SELECT c.*, u.full_name as teacher FROM courses c LEFT JOIN users u ON c.teacher_id=u.id")->fetch_all(MYSQLI_ASSOC);
?>
<div class="admin-layout">
<nav class="admin-sidebar">
    <a href="/admin/index.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
    <a href="/admin/users.php"><i class="fas fa-users"></i> Users</a>
    <a href="/admin/courses.php" class="active"><i class="fas fa-book"></i> Courses</a>
    <a href="/admin/upload.php"><i class="fas fa-upload"></i> File Upload</a>
    <a href="/admin/payments.php"><i class="fas fa-money-bill"></i> Payments</a>
    <a href="/index.php"><i class="fas fa-arrow-left"></i> Back to Site</a>
</nav>
<div class="admin-content">
    <h1 style="margin-bottom:24px;color:#094f4f;">Manage Courses</h1>
    <div class="table-container card"><div class="card-body" style="padding:0;">
    <table>
        <tr><th>ID</th><th>Title</th><th>Category</th><th>Teacher</th><th>Price</th><th>Status</th></tr>
        <?php foreach ($courses as $c): ?>
        <tr>
            <td><?php echo $c['id']; ?></td>
            <td><a href="/course_view.php?id=<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['title']); ?></a></td>
            <td><?php echo htmlspecialchars($c['category']); ?></td>
            <td><?php echo htmlspecialchars($c['teacher'] ?? 'N/A'); ?></td>
            <td>RM <?php echo number_format($c['price'],2); ?></td>
            <td><span class="badge" style="background:<?php echo $c['status']==='active'?'#d4edda':'#fde8ea'; ?>;color:<?php echo $c['status']==='active'?'#155724':'#721c24'; ?>"><?php echo $c['status']; ?></span></td>
        </tr>
        <?php endforeach; ?>
    </table>
    </div></div>
</div>
</div>
<?php require_once '../includes/footer.php'; ?>
