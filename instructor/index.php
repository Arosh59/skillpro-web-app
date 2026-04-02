<?php
/**
 * SkillPro Institute - Instructor Dashboard
 * File: instructor/index.php
 */

$pageTitle  = 'My Dashboard';
$activePage = 'dashboard';
require_once __DIR__ . '/partials/instructor_header.php';

// Get instructor profile from DB
$instrProfile = fetchOne($pdo, 'SELECT * FROM instructors WHERE user_id = ?', [getUserId()]);
$instrId      = $instrProfile['id'] ?? null;

if (!$instrId) {
    echo '<div class="alert alert-warning">Your instructor profile is not yet set up. Please contact the admin.</div>';
    require_once __DIR__ . '/partials/instructor_footer.php';
    exit();
}

$totalCourses     = fetchOne($pdo, 'SELECT COUNT(*) AS c FROM courses WHERE instructor_id = ?', [$instrId])['c'] ?? 0;
$upcomingSchedules = fetchAll($pdo,
    'SELECT s.*, c.title AS course_title
     FROM schedules s JOIN courses c ON s.course_id = c.id
     WHERE c.instructor_id = ? AND s.date >= CURDATE()
     ORDER BY s.date ASC LIMIT 5',
    [$instrId]
);
$myCourses = fetchAll($pdo, 'SELECT * FROM courses WHERE instructor_id = ? ORDER BY created_at DESC LIMIT 5', [$instrId]);
?>

<!-- KPIs -->
<div class="kpi-grid" style="grid-template-columns:repeat(3,1fr);">
    <div class="kpi-card">
        <div class="kpi-icon blue"><i class="fas fa-book-open"></i></div>
        <div class="kpi-info"><h3><?= $totalCourses ?></h3><p>My Courses</p></div>
    </div>
    <div class="kpi-card">
        <div class="kpi-icon green"><i class="fas fa-calendar-check"></i></div>
        <div class="kpi-info"><h3><?= count($upcomingSchedules) ?></h3><p>Upcoming Classes</p></div>
    </div>
    <div class="kpi-card">
        <div class="kpi-icon purple"><i class="fas fa-star"></i></div>
        <div class="kpi-info"><h3><?= htmlspecialchars($instrProfile['expertise'] ?? '—') ?></h3><p>Area of Expertise</p></div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;align-items:start;">

    <!-- Recent Courses -->
    <div class="table-wrapper">
        <div class="table-header">
            <h3 style="font-weight:700;font-size:1rem;"><i class="fas fa-book-open" style="color:var(--primary);"></i> My Courses</h3>
            <a href="courses.php" class="btn btn-outline btn-sm">View All</a>
        </div>
        <table>
            <thead><tr><th>Course</th><th>Category</th><th>Fee</th></tr></thead>
            <tbody>
                <?php foreach ($myCourses as $c): ?>
                <tr>
                    <td style="font-weight:600;font-size:.875rem;"><?= htmlspecialchars($c['title']) ?></td>
                    <td><span class="pill pill-blue" style="font-size:.75rem;"><?= htmlspecialchars($c['category']) ?></span></td>
                    <td style="font-weight:700;color:var(--primary);"><?= formatFee((float)$c['fee']) ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($myCourses)): ?>
                <tr><td colspan="3" style="text-align:center;padding:32px;color:var(--gray-400);">No courses assigned.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Upcoming Schedules -->
    <div class="table-wrapper">
        <div class="table-header">
            <h3 style="font-weight:700;font-size:1rem;"><i class="fas fa-calendar-alt" style="color:var(--primary);"></i> Upcoming Classes</h3>
            <a href="schedules.php" class="btn btn-outline btn-sm">View All</a>
        </div>
        <table>
            <thead><tr><th>Course</th><th>Date</th><th>Time</th><th>Venue</th></tr></thead>
            <tbody>
                <?php foreach ($upcomingSchedules as $s): ?>
                <tr>
                    <td style="font-size:.875rem;font-weight:600;"><?= htmlspecialchars($s['course_title']) ?></td>
                    <td style="font-size:.82rem;"><?= date('M j, Y', strtotime($s['date'])) ?></td>
                    <td style="font-size:.82rem;"><?= date('g:i A', strtotime($s['time'])) ?></td>
                    <td style="font-size:.82rem;color:var(--gray-500);"><?= htmlspecialchars($s['venue'] ?? '—') ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($upcomingSchedules)): ?>
                <tr><td colspan="4" style="text-align:center;padding:32px;color:var(--gray-400);">No upcoming classes.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<?php require_once __DIR__ . '/partials/instructor_footer.php'; ?>
