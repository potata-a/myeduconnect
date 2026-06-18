<?php
$pageTitle = 'Register';
require_once 'includes/header.php';
if (isLoggedIn()) { header('Location: /dashboard.php'); exit(); }

$error = $success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username  = $_POST['username'];
    $email     = $_POST['email'];
    $password  = $_POST['password'];
    $full_name = $_POST['full_name'];

    // DELIBERATE VULNERABILITY: no input sanitisation, MD5 password
    $hashed = md5($password);
    $sql = "INSERT INTO users (username, email, password, full_name) 
            VALUES ('$username', '$email', '$hashed', '$full_name')";
    if ($conn->query($sql)) {
        $success = 'Account created! You can now <a href="/login.php">login</a>.';
    } else {
        $error = 'Registration failed: ' . $conn->error;
    }
}
?>
<div class="form-container">
    <h2><i class="fas fa-user-plus"></i> Create Account</h2>
    <p class="subtitle">Join MyEduConnect and start learning today</p>
    <?php if ($error): ?><div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $success; ?></div><?php endif; ?>
    <form method="POST">
        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="full_name" placeholder="e.g. Ahmad Zulkifli" required>
        </div>
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" placeholder="Choose a username" required>
        </div>
        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" placeholder="you@example.com" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="At least 8 characters" required>
        </div>
        <button type="submit" class="btn btn-primary btn-full">Create Account</button>
    </form>
    <div class="form-footer">Already have an account? <a href="/login.php">Login here</a></div>
</div>
<?php require_once 'includes/footer.php'; ?>
