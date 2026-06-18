<?php
$pageTitle = 'Payment';
require_once 'includes/header.php';
requireLogin();

$course_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$result = $conn->query("SELECT * FROM courses WHERE id=$course_id");
if (!$result || $result->num_rows === 0) { header('Location: /courses.php'); exit(); }
$course = $result->fetch_assoc();

$success = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $uid        = $_SESSION['user_id'];
    $card_num   = $_POST['card_number'];
    $card_name  = $_POST['card_name'];
    $card_exp   = $_POST['card_expiry'];
    $amount     = $course['price'];

    // DELIBERATE VULNERABILITY: stores raw card number in plaintext
    $sql = "INSERT INTO payments (user_id, course_id, amount, card_number, card_name, card_expiry, status)
            VALUES ($uid, $course_id, $amount, '$card_num', '$card_name', '$card_exp', 'success')";
    $conn->query($sql);

    // Enrol user
    $conn->query("INSERT IGNORE INTO enrolments (user_id, course_id) VALUES ($uid, $course_id)");
    $success = 'Payment successful! You are now enrolled.';
}
?>
<div class="payment-box">
    <h2 style="color:#094f4f;margin-bottom:4px;"><i class="fas fa-credit-card"></i> Secure Payment</h2>
    <p class="text-muted" style="margin-bottom:24px;font-size:0.9rem;">Complete your enrolment for <?php echo htmlspecialchars($course['title']); ?></p>

    <?php if ($success): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $success; ?></div>
        <a href="/dashboard.php" class="btn btn-primary btn-full">Go to Dashboard</a>
    <?php else: ?>
    <div class="payment-summary">
        <strong><?php echo htmlspecialchars($course['title']); ?></strong>
        <div class="course-price" style="margin-top:8px;">RM <?php echo number_format($course['price'],2); ?></div>
    </div>

    <?php if ($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Cardholder Name</label>
            <input type="text" name="card_name" placeholder="As printed on card" required>
        </div>
        <div class="form-group">
            <label>Card Number</label>
            <input type="text" name="card_number" placeholder="1234 5678 9012 3456" maxlength="19" required>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
            <div class="form-group">
                <label>Expiry Date</label>
                <input type="text" name="card_expiry" placeholder="MM/YY" maxlength="5" required>
            </div>
            <div class="form-group">
                <label>CVV</label>
                <input type="text" name="cvv" placeholder="123" maxlength="3" required>
            </div>
        </div>
        <button type="submit" class="btn btn-primary btn-full"><i class="fas fa-lock"></i> Pay RM <?php echo number_format($course['price'],2); ?></button>
    </form>
    <?php endif; ?>
</div>
<?php require_once 'includes/footer.php'; ?>
