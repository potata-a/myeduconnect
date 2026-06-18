<?php
$pageTitle = 'Dashboard';
require_once 'includes/header.php';
requireLogin();
$user = getCurrentUser($conn);

// Get enrolled courses
$uid = $_SESSION['user_id'];
$enrolments = $conn->query("SELECT c.*, e.enrolled_at FROM enrolments e JOIN courses c ON e.course_id=c.id WHERE e.user_id=$uid");
$enrolled = $enrolments->fetch_all(MYSQLI_ASSOC);

// Get announcements
$announcements = $conn->query("SELECT * FROM announcements ORDER BY created_at DESC LIMIT 3")->fetch_all(MYSQLI_ASSOC);

$icons = ['fa-code','fa-globe','fa-database','fa-chart-bar','fa-shield-alt','fa-square-root-alt','fa-mobile-alt','fa-server'];
?>
<div class="page-header">
    <div class="container">
        <h1>Welcome back, <?php echo htmlspecialchars($user['full_name'] ?: $user['username']); ?>!</h1>
        <p>Continue your learning journey</p>
    </div>
</div>

<div class="page-content">
    <div class="dashboard-grid">
        <div class="stat-card">
            <div class="stat-icon teal"><i class="fas fa-book-open"></i></div>
            <div class="stat-info"><h3><?php echo count($enrolled); ?></h3><p>Enrolled Courses</p></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon orange"><i class="fas fa-certificate"></i></div>
            <div class="stat-info"><h3>0</h3><p>Certificates</p></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green"><i class="fas fa-clock"></i></div>
            <div class="stat-info"><h3>0h</h3><p>Study Time</p></div>
        </div>
    </div>

    <h2 class="section-title">My Courses</h2>
    <?php if (empty($enrolled)): ?>
        <div class="alert alert-info"><i class="fas fa-info-circle"></i> You haven't enrolled in any courses yet. <a href="/courses.php">Browse courses</a></div>
    <?php else: ?>
    <div class="courses-grid">
        <?php foreach ($enrolled as $i => $course): ?>
        <div class="card course-card">
            <div class="course-thumbnail"><i class="fas <?php echo $icons[$i % count($icons)]; ?>"></i></div>
            <div class="card-body">
                <span class="course-category"><?php echo htmlspecialchars($course['category']); ?></span>
                <h3 class="card-title"><?php echo htmlspecialchars($course['title']); ?></h3>
                <p class="text-muted" style="font-size:0.8rem;">Enrolled: <?php echo date('d M Y', strtotime($course['enrolled_at'])); ?></p>
                <a href="/course_view.php?id=<?php echo $course['id']; ?>" class="btn btn-primary btn-sm mt-2">Continue Learning</a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <h2 class="section-title mt-3">Announcements</h2>
    <?php foreach ($announcements as $ann): ?>
    <div class="card mb-2"><div class="card-body">
        <h3 class="card-title"><?php echo htmlspecialchars($ann['title']); ?></h3>
        <p class="card-text"><?php echo htmlspecialchars($ann['content']); ?></p>
        <p class="text-muted mt-1" style="font-size:0.8rem;"><?php echo date('d M Y', strtotime($ann['created_at'])); ?></p>
    </div></div>
    <?php endforeach; ?>
</div>
<?php require_once 'includes/footer.php'; ?>
