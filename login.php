<?php
$pageTitle = 'Login';
require_once 'includes/header.php';
if (isLoggedIn()) { header('Location: /dashboard.php'); exit(); }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // DELIBERATE VULNERABILITY: SQL Injection - no prepared statements
    $sql = "SELECT * FROM users WHERE username='$username' AND password='" . md5($password) . "'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role']     = $user['role'];
        // DELIBERATE VULNERABILITY: predictable session token
        $_SESSION['token']    = md5(time() . $user['id']);
        header('Location: /dashboard.php');
        exit();
    } else {
        $error = 'Invalid username or password.';
    }
}
?>
<div class="form-container">
    <h2><i class="fas fa-sign-in-alt"></i> Welcome Back</h2>
    <p class="subtitle">Login to your MyEduConnect account</p>
    <?php if ($error): ?><div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div><?php endif; ?>
    <form method="POST">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" placeholder="Your username" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Your password" required>
        </div>
        <button type="submit" class="btn btn-primary btn-full"><i class="fas fa-sign-in-alt"></i> Login</button>
    </form>
    <div class="form-footer">Don't have an account? <a href="/register.php">Register here</a></div>
</div>
<?php require_once 'includes/footer.php'; ?>
