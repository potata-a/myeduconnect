<?php
$pageTitle = 'Payments';
require_once '../includes/header.php';
if (!isLoggedIn() || $_SESSION['role'] !== 'admin') { header('Location: /dashboard.php'); exit(); }
$payments = $conn->query("SELECT p.*, u.username, c.title FROM payments p JOIN users u ON p.user_id=u.id JOIN courses c ON p.course_id=c.id ORDER BY p.paid_at DESC")->fetch_all(MYSQLI_ASSOC);
?>
<div class="admin-layout">
<nav class="admin-sidebar">
    <a href="/admin/index.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
    <a href="/admin/users.php"><i class="fas fa-users"></i> Users</a>
    <a href="/admin/courses.php"><i class="fas fa-book"></i> Courses</a>
    <a href="/admin/upload.php"><i class="fas fa-upload"></i> File Upload</a>
    <a href="/admin/payments.php" class="active"><i class="fas fa-money-bill"></i> Payments</a>
    <a href="/index.php"><i class="fas fa-arrow-left"></i> Back to Site</a>
</nav>
<div class="admin-content">
    <h1 style="margin-bottom:24px;color:#094f4f;">Payment Records</h1>
    <div class="table-container card"><div class="card-body" style="padding:0;">
    <table>
        <tr><th>ID</th><th>User</th><th>Course</th><th>Amount</th><th>Card Number</th><th>Card Name</th><th>Status</th><th>Date</th></tr>
        <?php foreach ($payments as $p): ?>
        <tr>
            <td><?php echo $p['id']; ?></td>
            <td><?php echo htmlspecialchars($p['username']); ?></td>
            <td><?php echo htmlspecialchars($p['title']); ?></td>
            <td>RM <?php echo number_format($p['amount'],2); ?></td>
            <!-- DELIBERATE VULNERABILITY: full card number in plaintext -->
            <td style="font-family:monospace;color:#dc3545;"><?php echo htmlspecialchars($p['card_number']); ?></td>
            <td><?php echo htmlspecialchars($p['card_name']); ?></td>
            <td><?php echo $p['status']; ?></td>
            <td><?php echo date('d M Y', strtotime($p['paid_at'])); ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
    </div></div>
</div>
</div>
<?php require_once '../includes/footer.php'; ?>
