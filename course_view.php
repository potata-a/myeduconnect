<?php
$pageTitle = 'Course';
require_once 'includes/header.php';

// DELIBERATE VULNERABILITY: IDOR - no ownership/access check
$id = isset($_GET['id']) ? $_GET['id'] : 1;
$sql = "SELECT c.*, u.full_name as teacher_name FROM courses c LEFT JOIN users u ON c.teacher_id=u.id WHERE c.id=$id";
$result = $conn->query($sql);
if (!$result || $result->num_rows === 0) { echo "<div class='page-content'><div class='alert alert-danger'>Course not found.</div></div>"; require_once 'includes/footer.php'; exit(); }
$course = $result->fetch_assoc();

// Check enrolment
$enrolled = false;
if (isLoggedIn()) {
    $uid = $_SESSION['user_id'];
    $chk = $conn->query("SELECT id FROM enrolments WHERE user_id=$uid AND course_id=$id");
    $enrolled = $chk && $chk->num_rows > 0;
}

// Handle comment submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isLoggedIn() && isset($_POST['comment'])) {
    $uid = $_SESSION['user_id'];
    $comment = $_POST['comment'];
    // DELIBERATE VULNERABILITY: stored XSS - comment stored without sanitisation
    $conn->query("INSERT INTO comments (course_id, user_id, content) VALUES ($id, $uid, '$comment')");
}

// Get comments
$comments = $conn->query("SELECT cm.*, u.username FROM comments cm JOIN users u ON cm.user_id=u.id WHERE cm.course_id=$id ORDER BY cm.created_at DESC")->fetch_all(MYSQLI_ASSOC);
$icons = ['fa-code','fa-globe','fa-database','fa-chart-bar','fa-shield-alt','fa-square-root-alt','fa-mobile-alt','fa-server'];
$icon  = $icons[($id-1) % count($icons)];
?>
<div class="page-content">
    <div style="display:grid;grid-template-columns:2fr 1fr;gap:32px;align-items:start;">
        <div>
            <div class="card mb-2">
                <div class="course-thumbnail" style="height:220px;font-size:5rem;">
                    <i class="fas <?php echo $icon; ?>"></i>
                </div>
                <div class="card-body">
                    <span class="course-category"><?php echo htmlspecialchars($course['category']); ?></span>
                    <h1 style="font-size:1.6rem;margin:8px 0;"><?php echo htmlspecialchars($course['title']); ?></h1>
                    <p class="text-muted"><i class="fas fa-chalkboard-teacher"></i> <?php echo htmlspecialchars($course['teacher_name'] ?? 'Staff'); ?></p>
                    <p style="margin-top:16px;line-height:1.7;"><?php echo htmlspecialchars($course['description']); ?></p>
                </div>
            </div>

            <!-- Comments -->
            <div class="comments-section">
                <h3 class="section-title">Student Reviews</h3>
                <?php if (isLoggedIn()): ?>
                <form method="POST" style="margin-bottom:20px;">
                    <div class="form-group">
                        <textarea name="comment" rows="3" placeholder="Share your thoughts about this course..." style="width:100%;padding:12px;border:1px solid #dee2e6;border-radius:8px;font-family:inherit;"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm">Post Review</button>
                </form>
                <?php endif; ?>
                <?php foreach ($comments as $c): ?>
                <div class="comment-card">
                    <div class="comment-author"><i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($c['username']); ?></div>
                    <div class="comment-date"><?php echo date('d M Y H:i', strtotime($c['created_at'])); ?></div>
                    <!-- DELIBERATE VULNERABILITY: stored XSS - content echoed raw -->
                    <div><?php echo $c['content']; ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Sidebar -->
        <div>
            <div class="card">
                <div class="card-body">
                    <div class="course-price" style="font-size:1.8rem;">RM <?php echo number_format($course['price'],2); ?></div>
                    <div style="margin:16px 0;">
                        <?php if ($enrolled): ?>
                            <div class="alert alert-success"><i class="fas fa-check-circle"></i> You are enrolled!</div>
                        <?php elseif (isLoggedIn()): ?>
                            <a href="/payment.php?id=<?php echo $course['id']; ?>" class="btn btn-primary btn-full"><i class="fas fa-credit-card"></i> Enrol Now</a>
                        <?php else: ?>
                            <a href="/login.php" class="btn btn-primary btn-full"><i class="fas fa-sign-in-alt"></i> Login to Enrol</a>
                        <?php endif; ?>
                    </div>
                    <ul style="list-style:none;font-size:0.9rem;color:#6c757d;">
                        <li style="padding:6px 0;border-bottom:1px solid #eee;"><i class="fas fa-tag" style="width:20px;color:#0d6e6e;"></i> <?php echo htmlspecialchars($course['category']); ?></li>
                        <li style="padding:6px 0;border-bottom:1px solid #eee;"><i class="fas fa-user" style="width:20px;color:#0d6e6e;"></i> <?php echo htmlspecialchars($course['teacher_name'] ?? 'Staff'); ?></li>
                        <li style="padding:6px 0;"><i class="fas fa-comments" style="width:20px;color:#0d6e6e;"></i> <?php echo count($comments); ?> Reviews</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>
