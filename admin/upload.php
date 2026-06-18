<?php
$pageTitle = 'File Upload';
require_once '../includes/header.php';
if (!isLoggedIn() || $_SESSION['role'] !== 'admin') { header('Location: /dashboard.php'); exit(); }

$msg = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    // DELIBERATE VULNERABILITY: no file type validation whatsoever
    $filename = $_FILES['file']['name'];
    $target   = '../uploads/' . $filename;
    if (move_uploaded_file($_FILES['file']['tmp_name'], $target)) {
        $msg = "File uploaded: <a href='/uploads/$filename' target='_blank'>$filename</a>";
    } else {
        $error = 'Upload failed.';
    }
}
$files = glob('../uploads/*') ?: [];
?>
<div class="admin-layout">
<nav class="admin-sidebar">
    <a href="/admin/index.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
    <a href="/admin/users.php"><i class="fas fa-users"></i> Users</a>
    <a href="/admin/courses.php"><i class="fas fa-book"></i> Courses</a>
    <a href="/admin/upload.php" class="active"><i class="fas fa-upload"></i> File Upload</a>
    <a href="/admin/payments.php"><i class="fas fa-money-bill"></i> Payments</a>
    <a href="/index.php"><i class="fas fa-arrow-left"></i> Back to Site</a>
</nav>
<div class="admin-content">
    <h1 style="margin-bottom:8px;color:#094f4f;">File Upload</h1>
    <p class="text-muted" style="margin-bottom:24px;">Upload course materials and resources</p>
    <?php if ($msg): ?><div class="alert alert-success"><?php echo $msg; ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
    <div class="card" style="max-width:500px;"><div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Select File</label>
                <input type="file" name="file" style="padding:8px;">
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-upload"></i> Upload File</button>
        </form>
    </div></div>
    <h3 style="margin-top:24px;margin-bottom:12px;color:#094f4f;">Uploaded Files</h3>
    <div class="card"><div class="card-body" style="padding:0;">
    <table><tr><th>Filename</th><th>Size</th><th>Link</th></tr>
    <?php foreach ($files as $f): ?>
    <tr>
        <td><?php echo htmlspecialchars(basename($f)); ?></td>
        <td><?php echo round(filesize($f)/1024,1); ?> KB</td>
        <td><a href="/uploads/<?php echo urlencode(basename($f)); ?>" target="_blank">Open</a></td>
    </tr>
    <?php endforeach; ?>
    </table>
    </div></div>
</div>
</div>
<?php require_once '../includes/footer.php'; ?>
