<?php
/**
 * SkillPro Institute - Student Dashboard
 * File: student/index.php
 */

$pageTitle  = 'My Dashboard';
$activePage = 'dashboard';
require_once __DIR__ . '/partials/student_header.php';

$studentId = getUserId();

$totalEnrolled = fetchOne($pdo, 'SELECT COUNT(*) AS c FROM enrollments WHERE student_id = ?', [$studentId])['c'] ?? 0;
$onlineCourses = fetchOne($pdo, "SELECT COUNT(*) AS c FROM enrollments WHERE student_id = ? AND mode='online'", [$studentId])['c'] ?? 0;
$onsiteCourses = fetchOne($pdo, "SELECT COUNT(*) AS c FROM enrollments WHERE student_id = ? AND mode='on-site'", [$studentId])['c'] ?? 0;

$recentEnrollments = fetchAll($pdo,
    'SELECT e.*, c.title, c.category, c.duration, i.name AS instructor_name
     FROM enrollments e
     JOIN courses c ON e.course_id = c.id
     LEFT JOIN instructors i ON c.instructor_id = i.id
     WHERE e.student_id = ?
     ORDER BY e.enrolled_at DESC LIMIT 4',
    [$studentId]
);

$notices = fetchAll($pdo, 'SELECT * FROM notices ORDER BY date DESC LIMIT 3');
?>

<!-- KPIs -->
<div class="kpi-grid" style="grid-template-columns:repeat(3,1fr);">
    <div class="kpi-card">
        <div class="kpi-icon blue"><i class="fas fa-graduation-cap"></i></div>
        <div class="kpi-info"><h3><?= $totalEnrolled ?></h3><p>Enrolled Courses</p></div>
    </div>
    <div class="kpi-card">
        <div class="kpi-icon green"><i class="fas fa-laptop"></i></div>
        <div class="kpi-info"><h3><?= $onlineCourses ?></h3><p>Online Courses</p></div>
    </div>
    <div class="kpi-card">
        <div class="kpi-icon orange"><i class="fas fa-map-marker-alt"></i></div>
        <div class="kpi-info"><h3><?= $onsiteCourses ?></h3><p>On-Site Courses</p></div>
    </div>
</div>

<!-- Welcome Banner -->
<div style="background:linear-gradient(135deg,var(--primary),var(--secondary));border-radius:var(--radius-xl);padding:28px 32px;color:#fff;margin-bottom:24px;">
    <h2 style="font-family:var(--font-display);font-size:1.4rem;margin-bottom:6px;">
        Welcome back, <?= htmlspecialchars(getUserName()) ?>! 👋
    </h2>
    <p style="opacity:.85;margin-bottom:18px;">Continue your learning journey. You have <?= $totalEnrolled ?> active course(s).</p>
    <a href="search.php" class="btn-hero-primary" style="font-size:.9rem;padding:10px 22px;">
        <i class="fas fa-search"></i> Discover More Courses
    </a>
</div>

<div style="display:grid;grid-template-columns:1.5fr 1fr;gap:24px;align-items:start;">

    <!-- My Recent Enrollments -->
    <div>
        <h3 style="font-weight:700;margin-bottom:16px;font-size:1rem;color:var(--gray-700);">
            <i class="fas fa-book-open" style="color:var(--primary);"></i> My Recent Courses
        </h3>
        <?php if (empty($recentEnrollments)): ?>
            <div class="card" style="padding:40px;text-align:center;color:var(--gray-400);">
                <i class="fas fa-book-open" style="font-size:2.5rem;margin-bottom:12px;opacity:.4;"></i>
                <p>You haven't enrolled in any courses yet.</p>
                <a href="search.php" class="btn btn-primary" style="margin-top:14px;">Browse Courses</a>
            </div>
        <?php else: ?>
            <div style="display:flex;flex-direction:column;gap:14px;">
                <?php foreach ($recentEnrollments as $e): ?>
                <div class="card" style="display:flex;align-items:center;gap:18px;padding:18px 20px;transition:var(--transition);">
                    <div style="width:50px;height:50px;background:linear-gradient(135deg,var(--primary),var(--secondary));
                                border-radius:var(--radius-md);display:grid;place-items:center;font-size:1.3rem;flex-shrink:0;">
                        <?= match(strtolower($e['category']??'')) {
                            'web development' => '💻', 'data science' => '📊',
                            'design' => '🎨', 'artificial intelligence' => '🤖',
                            'marketing' => '📣', 'business' => '💼', default => '📚'
                        } ?>
                    </div>
                    <div style="flex:1;">
                        <div style="font-weight:700;font-size:.95rem;color:var(--gray-900);">
                            <?= htmlspecialchars($e['title']) ?>
                        </div>
                        <div style="font-size:.8rem;color:var(--gray-500);margin-top:2px;">
                            <?= htmlspecialchars($e['instructor_name'] ?? 'TBA') ?>
                            · <?= htmlspecialchars($e['duration']) ?>
                        </div>
                    </div>
                    <span class="pill <?= $e['mode']==='online' ? 'pill-blue' : 'pill-purple' ?>">
                        <?= $e['mode'] === 'online' ? '🌐 Online' : '🏛️ On-Site' ?>
                    </span>
                </div>
                <?php endforeach; ?>
                <a href="courses.php" class="btn btn-outline btn-sm" style="align-self:flex-start;">
                    <i class="fas fa-list"></i> View All Enrollments
                </a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Latest Notices -->
    <div>
        <h3 style="font-weight:700;margin-bottom:16px;font-size:1rem;color:var(--gray-700);">
            <i class="fas fa-bell" style="color:var(--primary);"></i> Latest Notices
        </h3>
        <div style="display:flex;flex-direction:column;gap:12px;">
            <?php foreach ($notices as $n): ?>
            <div class="card notice-card" style="padding:18px;">
                <div class="notice-date" style="font-size:.78rem;color:var(--gray-400);margin-bottom:6px;">
                    <i class="fas fa-calendar-alt"></i>
                    <?= date('M j, Y', strtotime($n['date'])) ?>
                </div>
                <h4 style="font-size:.9rem;font-weight:700;color:var(--gray-800);margin-bottom:4px;">
                    <?= htmlspecialchars($n['title']) ?>
                </h4>
                <p style="font-size:.8rem;color:var(--gray-500);">
                    <?= htmlspecialchars(truncate($n['description'], 90)) ?>
                </p>
            </div>
            <?php endforeach; ?>
            <?php if (empty($notices)): ?>
            <div class="card" style="padding:24px;text-align:center;color:var(--gray-400);">No notices.</div>
            <?php endif; ?>
        </div>
    </div>

</div>

<?php require_once __DIR__ . '/partials/student_footer.php'; ?>
