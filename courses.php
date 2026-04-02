<?php
/**
 * SkillPro Institute - Courses Page
 * File: courses.php
 * Description: Public course catalogue with search by keyword,
 *              category, duration, and instructor filters.
 */

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

// ── Build dynamic SQL with filters ───────────────────────────
$conditions = [];
$params     = [];

$search     = sanitize($_GET['search']     ?? '');
$category   = sanitize($_GET['category']   ?? '');
$duration   = sanitize($_GET['duration']   ?? '');
$instructor = sanitize($_GET['instructor'] ?? '');

if ($search) {
    $conditions[] = '(c.title LIKE ? OR c.description LIKE ? OR c.category LIKE ?)';
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if ($category) {
    $conditions[] = 'c.category = ?';
    $params[] = $category;
}
if ($duration) {
    $conditions[] = 'c.duration LIKE ?';
    $params[] = "%$duration%";
}
if ($instructor) {
    $conditions[] = 'i.name LIKE ?';
    $params[] = "%$instructor%";
}

$where = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';

$sql = "SELECT c.*, i.name AS instructor_name
        FROM courses c
        LEFT JOIN instructors i ON c.instructor_id = i.id
        $where
        ORDER BY c.created_at DESC";

$courses = fetchAll($pdo, $sql, $params);

// ── Populate filter dropdowns ─────────────────────────────────
$allCategories   = fetchAll($pdo, 'SELECT DISTINCT category FROM courses ORDER BY category');
$allInstructors  = fetchAll($pdo, 'SELECT DISTINCT name FROM instructors ORDER BY name');
$allDurations    = fetchAll($pdo, 'SELECT DISTINCT duration FROM courses ORDER BY duration');

$pageTitle = 'Courses';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Hero -->
<div class="page-hero">
    <div class="container">
        <h1><i class="fas fa-book-open"></i> Our Courses</h1>
        <p>Discover courses designed to accelerate your career</p>
        <nav class="breadcrumb">
            <a href="index.php">Home</a>
            <i class="fas fa-chevron-right"></i>
            <span>Courses</span>
        </nav>
    </div>
</div>

<section class="section">
    <div class="container">

        <!-- ── Search & Filter Bar ──────────────────────────── -->
        <form method="GET" action="courses.php" id="filterForm">
            <div class="filter-bar">

                <!-- Keyword search -->
                <div class="search-input-wrap" style="flex:2;min-width:220px;position:relative;">
                    <i class="fas fa-search" style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--gray-400);pointer-events:none;"></i>
                    <input type="text" id="courseSearch" name="search" class="form-control"
                           placeholder="Search courses, topics..."
                           value="<?= htmlspecialchars($search) ?>"
                           style="padding-left:38px;">
                </div>

                <!-- Category -->
                <select id="categoryFilter" name="category" class="form-control" style="max-width:200px;">
                    <option value="">All Categories</option>
                    <?php foreach ($allCategories as $cat): ?>
                        <option value="<?= htmlspecialchars($cat['category']) ?>"
                            <?= $category === $cat['category'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['category']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <!-- Duration -->
                <select id="durationFilter" name="duration" class="form-control" style="max-width:180px;">
                    <option value="">Any Duration</option>
                    <?php foreach ($allDurations as $dur): ?>
                        <option value="<?= htmlspecialchars($dur['duration']) ?>"
                            <?= $duration === $dur['duration'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($dur['duration']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <!-- Instructor -->
                <select id="instructorFilter" name="instructor" class="form-control" style="max-width:200px;">
                    <option value="">All Instructors</option>
                    <?php foreach ($allInstructors as $instr): ?>
                        <option value="<?= htmlspecialchars($instr['name']) ?>"
                            <?= $instructor === $instr['name'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($instr['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-filter"></i> Filter
                </button>

                <?php if ($search || $category || $duration || $instructor): ?>
                    <a href="courses.php" class="btn btn-outline">
                        <i class="fas fa-times"></i> Clear
                    </a>
                <?php endif; ?>
            </div>
        </form>

        <!-- Result count -->
        <p style="color:var(--gray-500);font-size:.9rem;margin-bottom:24px;">
            <i class="fas fa-list"></i>
            <span id="resultCount"><?= count($courses) ?> course<?= count($courses) !== 1 ? 's' : '' ?> found</span>
            <?php if ($search || $category || $duration || $instructor): ?>
                for your search
            <?php endif; ?>
        </p>

        <!-- ── Courses Grid ──────────────────────────────────── -->
        <?php if (empty($courses)): ?>
            <div id="noResults" style="text-align:center;padding:60px 20px;">
                <i class="fas fa-search" style="font-size:3rem;color:var(--gray-300);margin-bottom:16px;"></i>
                <h3 style="color:var(--gray-500);">No courses found</h3>
                <p style="color:var(--gray-400);">Try adjusting your search or filters.</p>
                <a href="courses.php" class="btn btn-primary" style="margin-top:16px;">
                    <i class="fas fa-redo"></i> Reset Filters
                </a>
            </div>
        <?php else: ?>
            <div id="noResults" style="display:none;text-align:center;padding:60px 20px;">
                <i class="fas fa-search" style="font-size:3rem;color:var(--gray-300);margin-bottom:16px;"></i>
                <h3 style="color:var(--gray-500);">No courses match your filters</h3>
                <p style="color:var(--gray-400);">Try adjusting your search terms.</p>
            </div>

            <div class="courses-grid">
                <?php foreach ($courses as $course): ?>
                <div class="course-card-wrap"
                     data-title="<?= htmlspecialchars(strtolower($course['title'])) ?>"
                     data-category="<?= htmlspecialchars(strtolower($course['category'])) ?>"
                     data-duration="<?= htmlspecialchars(strtolower($course['duration'])) ?>"
                     data-instructor="<?= htmlspecialchars(strtolower($course['instructor_name'] ?? '')) ?>"
                     data-desc="<?= htmlspecialchars(strtolower($course['description'] ?? '')) ?>">

                    <div class="card course-card" id="course-<?= $course['id'] ?>">
                        <!-- Top banner -->
                        <div style="background:linear-gradient(135deg,var(--primary),var(--secondary));padding:24px;color:#fff;position:relative;">
                            <span style="opacity:.8;font-size:.75rem;text-transform:uppercase;letter-spacing:.5px;">
                                <?= htmlspecialchars($course['category']) ?>
                            </span>
                            <div style="font-size:2.8rem;margin-top:8px;">
                                <?= match(strtolower($course['category'] ?? '')) {
                                    'web development'         => '💻',
                                    'data science'            => '📊',
                                    'design'                  => '🎨',
                                    'artificial intelligence' => '🤖',
                                    'marketing'               => '📣',
                                    'business'                => '💼',
                                    default                   => '📚'
                                } ?>
                            </div>
                            <span style="position:absolute;top:16px;right:16px;background:rgba(255,255,255,.2);
                                         border-radius:var(--radius-full);padding:4px 12px;font-size:.8rem;font-weight:600;">
                                <?= htmlspecialchars($course['duration']) ?>
                            </span>
                        </div>

                        <div class="card-body">
                            <span class="course-badge"><?= htmlspecialchars($course['category']) ?></span>
                            <h3><?= htmlspecialchars($course['title']) ?></h3>
                            <p class="course-desc" style="font-size:.875rem;color:var(--gray-500);margin-bottom:14px;">
                                <?= htmlspecialchars(truncate($course['description'] ?? '', 100)) ?>
                            </p>

                            <div class="course-instructor">
                                <i class="fas fa-user-tie"></i>
                                <?= htmlspecialchars($course['instructor_name'] ?? 'TBA') ?>
                            </div>

                            <div class="course-meta">
                                <span><i class="fas fa-clock"></i> <?= htmlspecialchars($course['duration']) ?></span>
                                <span><i class="fas fa-tag"></i> <?= formatFee((float)$course['fee']) ?></span>
                            </div>
                        </div>

                        <div class="card-footer" style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;">
                            <span class="course-fee"><?= formatFee((float)$course['fee']) ?></span>
                            <?php if (isLoggedIn() && getUserRole() === 'student'): ?>
                                <a href="student/enroll.php?course_id=<?= $course['id'] ?>" class="btn btn-success btn-sm">
                                    <i class="fas fa-plus-circle"></i> Enroll Now
                                </a>
                            <?php elseif (!isLoggedIn()): ?>
                                <a href="login.php" class="btn btn-primary btn-sm">
                                    <i class="fas fa-sign-in-alt"></i> Login to Enroll
                                </a>
                            <?php else: ?>
                                <span class="pill pill-blue" style="font-size:.8rem;">
                                    <i class="fas fa-info-circle"></i> View Details
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
