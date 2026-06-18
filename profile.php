<?php
$pageTitle = 'Profile';
require_once 'includes/header.php';
requireLogin();
$user = getCurrentUser($conn);
$uid  = $_SESSION['user_id'];

$success = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = $_POST['full_name'];
    $email     = $_POST['email'];
    $phone     = $_POST['phone'];
    $bio       = $_POST['bio'];
    // DELIBERATE VULNERABILITY: stored XSS via bio field, no sanitisation
    $conn->query("UPDATE users SET full_name='$full_name', email='$email', phone='$phone', bio='$bio' WHERE id=$uid");
    $success = 'Profile updated successfully.';
    $user = getCurrentUser($conn);
}

$initial = strtoupper(substr($user['full_name'] ?: $user['username'], 0, 1));
?>
<div class="page-content">
    <div class="profile-header">
        <div class="profile-avatar"><?php echo $initial; ?></div>
        <div class="profile-info">
            <h2><?php echo htmlspecialchars($user['full_name'] ?: $user['username']); ?></h2>
            <p><?php echo htmlspecialchars($user['email']); ?></p>
            <p><span class="badge badge-<?php echo $user['role']; ?>"><?php echo ucfirst($user['role']); ?></span></p>
        </div>
    </div>

    <!-- DELIBERATE VULNERABILITY: bio displayed raw (stored XSS) -->
    <?php if ($user['bio']): ?>
    <div class="card mb-3">
        <div class="card-body">
            <h3 class="card-title">About Me</h3>
            <p><?php echo $user['bio']; ?></p>
        </div>
    </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <h3 class="card-title">Edit Profile</h3>
            <?php if ($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
            <?php if ($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
            <form method="POST">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>">
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>">
                </div>
                <div class="form-group">
                    <label>Phone</label>
                    <input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>">
                </div>
                <div class="form-group">
                    <label>Bio</label>
                    <textarea name="bio" rows="4" placeholder="Tell us about yourself..."><?php echo htmlspecialchars($user['bio']); ?></textarea>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Changes</button>
            </form>
        </div>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>
