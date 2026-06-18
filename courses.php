<?php
$pageTitle = 'Courses';
require_once 'includes/header.php';

// DELIBERATE VULNERABILITY: unsanitised search input (SQLi + XSS)
$search   = isset($_GET['q'])        ? $_GET['q']        : '';
$category = isset($_GET['category']) ? $_GET['category'] : '';

$sql = "SELECT c.*, u.full_name as teacher_name FROM courses c LEFT JOIN users u ON c.teacher_id=u.id WHERE c.status='active'";
if ($search)   $sql .= " AND c.title LIKE '%$search%'";
if ($category) $sql .= " AND c.category='$category'";

$result   = $conn->query($sql);
$courses  = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
$cats     = $conn->query("SELECT DISTINCT category FROM courses")->fetch_all(MYSQLI_ASSOC);
$icons    = ['fa-code','fa-globe','fa-database','fa-chart-bar','fa-shield-alt','fa-square-root-alt','fa-mobile-alt','fa-server'];
?>
<div class="page-header">
    <div class="container">
        <h1>Browse Courses</h1>
        <p>Explore our wide range of courses taught by expert Malaysian educators</p>
    </div>
</div>
<div class="page-content">
    <form method="GET" class="search-bar">
        <input type="text" name="q" placeholder="Search courses..." value="<?php echo $search; ?>">
        <select name="category">
            <option value="">All Categories</option>
            <?php foreach ($cats as $cat): ?>
            <option value="<?php echo $cat['category']; ?>" <?php echo $category===$cat['category']?'selected':''; ?>>
                <?php echo $cat['category']; ?>
            </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Search</button>
    </form>

    <!-- DELIBERATE VULNERABILITY: reflected XSS - search term echoed without encoding -->
    <?php if ($search): ?>
    <p class="text-muted mb-2">Showing results for: <?php echo $search; ?></p>
    <?php endif; ?>

    <?php if (empty($courses)): ?>
    <div class="alert alert-info"><i class="fas fa-info-circle"></i> No courses found.</div>
    <?php else: ?>
    <div class="courses-grid">
        <?php foreach ($courses as $i => $course): ?>
        <div class="card course-card">
            <div class="course-thumbnail"><i class="fas <?php echo $icons[$i % count($icons)]; ?>"></i></div>
            <div class="card-body">
                <span class="course-category"><?php echo htmlspecialchars($course['category']); ?></span>
                <h3 class="card-title"><?php echo htmlspecialchars($course['title']); ?></h3>
                <p class="card-text"><?php echo htmlspecialchars(substr($course['description'],0,90)) . '...'; ?></p>
                <p class="text-muted" style="font-size:0.85rem;"><i class="fas fa-chalkboard-teacher"></i> <?php echo htmlspecialchars($course['teacher_name'] ?? 'Staff'); ?></p>
                <div class="course-price">RM <?php echo number_format($course['price'],2); ?></div>
                <div class="course-actions">
                    <a href="/course_view.php?id=<?php echo $course['id']; ?>" class="btn btn-primary btn-sm">View</a>
                    <?php if (isLoggedIn()): ?>
                    <a href="/enrol.php?id=<?php echo $course['id']; ?>" class="btn btn-green btn-sm">Enrol</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>
<?php require_once 'includes/footer.php'; ?>
