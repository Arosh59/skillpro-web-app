<?php
/**
 * SkillPro Institute - Student: Search & Browse Courses
 * File: student/search.php
 * Description: Students can search courses by keyword, category, duration,
 *              instructor and enroll directly from this page.
 */

$pageTitle  = 'Search Courses';
$activePage = 'search';
require_once __DIR__ . '/partials/student_header.php';

$studentId  = getUserId();
$conditions = [];
$params     = [];

$search     = sanitize($_GET['search']     ?? '');
$category   = sanitize($_GET['category']   ?? '');
$duration   = sanitize($_GET['duration']   ?? '');
$instructor = sanitize($_GET['instructor'] ?? '');

if ($search)     { $conditions[] = '(c.title LIKE ? OR c.description LIKE ? OR c.category LIKE ?)'; $params = array_merge($params, ["%$search%","%$search%","%$search%"]); }
if ($category)   { $conditions[] = 'c.category = ?';      $params[] = $category; }
if ($duration)   { $conditions[] = 'c.duration LIKE ?';   $params[] = "%$duration%"; }
if ($instructor) { $conditions[] = 'i.name LIKE ?';       $params[] = "%$instructor%"; }

$where   = $conditions ? 'WHERE '.implode(' AND ', $conditions) : '';
$courses = fetchAll($pdo,
    "SELECT c.*, i.name AS instructor_name,
     (SELECT COUNT(*) FROM enrollments e WHERE e.course_id=c.id AND e.student_id=?) AS already_enrolled
     FROM courses c LEFT JOIN instructors i ON c.instructor_id=i.id $where ORDER BY c.created_at DESC",
    array_merge([$studentId], $params)
);

$allCategories  = fetchAll($pdo, 'SELECT DISTINCT category FROM courses ORDER BY category');
$allInstructors = fetchAll($pdo, 'SELECT DISTINCT name FROM instructors ORDER BY name');
$allDurations   = fetchAll($pdo, 'SELECT DISTINCT duration FROM courses ORDER BY duration');
?>

<!-- Search Filter Bar -->
<form method="GET" action="search.php" style="margin-bottom:24px;">
    <div class="filter-bar">
        <div style="position:relative;flex:2;min-width:220px;">
            <i class="fas fa-search" style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--gray-400);pointer-events:none;"></i>
            <input type="text" name="search" class="form-control" placeholder="Search courses..."
                   value="<?= htmlspecialchars($search) ?>" style="padding-left:38px;">
        </div>
        <select name="category" class="form-control" style="max-width:180px;">
            <option value="">All Categories</option>
            <?php foreach ($allCategories as $cat): ?>
                <option value="<?= htmlspecialchars($cat['category']) ?>" <?= $category===$cat['category']?'selected':'' ?>>
                    <?= htmlspecialchars($cat['category']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <select name="duration" class="form-control" style="max-width:160px;">
            <option value="">Any Duration</option>
            <?php foreach ($allDurations as $d): ?>
                <option value="<?= htmlspecialchars($d['duration']) ?>" <?= $duration===$d['duration']?'selected':'' ?>>
                    <?= htmlspecialchars($d['duration']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <select name="instructor" class="form-control" style="max-width:180px;">
            <option value="">All Instructors</option>
            <?php foreach ($allInstructors as $instr): ?>
                <option value="<?= htmlspecialchars($instr['name']) ?>" <?= $instructor===$instr['name']?'selected':'' ?>>
                    <?= htmlspecialchars($instr['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Search</button>
        <?php if ($search||$category||$duration||$instructor): ?>
            <a href="search.php" class="btn btn-outline"><i class="fas fa-times"></i> Clear</a>
        <?php endif; ?>
    </div>
</form>

<p style="color:var(--gray-500);font-size:.9rem;margin-bottom:20px;">
    <?= count($courses) ?> course(s) found
</p>

<?php if (empty($courses)): ?>
    <div class="card" style="padding:60px;text-align:center;color:var(--gray-400);">
        <i class="fas fa-search" style="font-size:2.5rem;margin-bottom:14px;opacity:.4;"></i>
        <h3 style="color:var(--gray-500);">No courses found</h3>
        <p>Try different search terms or clear the filters.</p>
    </div>
<?php else: ?>
    <div class="courses-grid">
        <?php foreach ($courses as $c): ?>
        <div class="card course-card">
            <div style="background:linear-gradient(135deg,var(--primary),var(--secondary));padding:20px;color:#fff;">
                <span style="opacity:.8;font-size:.75rem;text-transform:uppercase;"><?= htmlspecialchars($c['category']) ?></span>
                <div style="font-size:2.2rem;margin-top:6px;">
                    <?= match(strtolower($c['category']??'')) {
                        'web development'=>'💻','data science'=>'📊','design'=>'🎨',
                        'artificial intelligence'=>'🤖','marketing'=>'📣','business'=>'💼',default=>'📚'
                    } ?>
                </div>
            </div>
            <div class="card-body">
                <span class="course-badge"><?= htmlspecialchars($c['category']) ?></span>
                <h3><?= htmlspecialchars($c['title']) ?></h3>
                <p class="course-desc"><?= htmlspecialchars(truncate($c['description']??'',85)) ?></p>
                <div class="course-instructor"><i class="fas fa-user-tie"></i> <?= htmlspecialchars($c['instructor_name']??'TBA') ?></div>
                <div class="course-meta">
                    <span><i class="fas fa-clock"></i> <?= htmlspecialchars($c['duration']) ?></span>
                    <span><i class="fas fa-tag"></i> <?= formatFee((float)$c['fee']) ?></span>
                </div>
            </div>
            <div class="card-footer" style="display:flex;justify-content:space-between;align-items:center;">
                <span class="course-fee"><?= formatFee((float)$c['fee']) ?></span>
                <?php if ($c['already_enrolled']): ?>
                    <span class="pill pill-green"><i class="fas fa-check"></i> Enrolled</span>
                <?php else: ?>
                    <a href="enroll.php?course_id=<?= $c['id'] ?>" class="btn btn-success btn-sm">
                        <i class="fas fa-plus-circle"></i> Enroll
                    </a>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/partials/student_footer.php'; ?>
