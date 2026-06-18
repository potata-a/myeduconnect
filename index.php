<?php
$pageTitle = 'Home';
require_once 'includes/header.php';
if (isLoggedIn()) { header('Location: /dashboard.php'); exit(); }

$result = $conn->query("SELECT * FROM courses WHERE status='active' LIMIT 4");
$featured = $result->fetch_all(MYSQLI_ASSOC);

$icons = ['fa-code','fa-globe','fa-database','fa-chart-bar','fa-shield-alt','fa-square-root-alt','fa-mobile-alt','fa-server'];
?>

<section class="hero">
    <h1><i class="fas fa-graduation-cap"></i> Learn Without Limits</h1>
    <p>Join 80,000+ Malaysian students on MyEduConnect — your gateway to quality online education.</p>
    <div class="hero-buttons">
        <a href="/register.php" class="btn btn-primary"><i class="fas fa-rocket"></i> Get Started Free</a>
        <a href="/courses.php" class="btn btn-secondary"><i class="fas fa-book"></i> Browse Courses</a>
    </div>
</section>

<div class="page-content">
    <!-- Stats -->
    <div class="dashboard-grid" style="margin-top:0;">
        <div class="stat-card">
            <div class="stat-icon teal"><i class="fas fa-users"></i></div>
            <div class="stat-info"><h3>80,000+</h3><p>Active Students</p></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon orange"><i class="fas fa-book"></i></div>
            <div class="stat-info"><h3>200+</h3><p>Online Courses</p></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green"><i class="fas fa-chalkboard-teacher"></i></div>
            <div class="stat-info"><h3>50+</h3><p>Expert Instructors</p></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon red"><i class="fas fa-school"></i></div>
            <div class="stat-info"><h3>500+</h3><p>Partner Schools</p></div>
        </div>
    </div>

    <!-- Featured Courses -->
    <h2 class="section-title mt-3">Featured Courses</h2>
    <p class="section-subtitle">Handpicked courses to kickstart your learning journey</p>
    <div class="courses-grid">
        <?php foreach ($featured as $i => $course): ?>
        <div class="card course-card">
            <div class="course-thumbnail">
                <i class="fas <?php echo $icons[$i % count($icons)]; ?>"></i>
            </div>
            <div class="card-body">
                <span class="course-category"><?php echo htmlspecialchars($course['category']); ?></span>
                <h3 class="card-title"><?php echo htmlspecialchars($course['title']); ?></h3>
                <p class="card-text"><?php echo htmlspecialchars(substr($course['description'],0,80)) . '...'; ?></p>
                <div class="course-price">RM <?php echo number_format($course['price'],2); ?></div>
                <div class="course-actions">
                    <a href="/course_view.php?id=<?php echo $course['id']; ?>" class="btn btn-primary btn-sm">View Course</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <div class="text-center mt-3">
        <a href="/courses.php" class="btn btn-primary">View All Courses</a>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
