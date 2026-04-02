<?php
/**
 * SkillPro Institute - Instructor: My Courses
 * File: instructor/courses.php
 */

$pageTitle  = 'My Courses';
$activePage = 'courses';
require_once __DIR__ . '/partials/instructor_header.php';

$instrProfile = fetchOne($pdo, 'SELECT * FROM instructors WHERE user_id = ?', [getUserId()]);
$instrId      = $instrProfile['id'] ?? null;

$courses = $instrId
    ? fetchAll($pdo,
        'SELECT c.*, (SELECT COUNT(*) FROM enrollments e WHERE e.course_id=c.id) AS enrolled_count
         FROM courses c WHERE c.instructor_id = ? ORDER BY c.created_at DESC',
        [$instrId])
    : [];
?>

<div class="table-wrapper">
    <div class="table-header">
        <h3 style="font-weight:700;font-size:1rem;"><i class="fas fa-book-open" style="color:var(--primary);"></i> My Assigned Courses</h3>
        <span style="color:var(--gray-500);font-size:.875rem;"><?= count($courses) ?> course(s)</span>
    </div>
    <div style="overflow-x:auto;">
        <table>
            <thead><tr><th>#</th><th>Title</th><th>Category</th><th>Duration</th><th>Fee</th><th>Enrolled</th></tr></thead>
            <tbody>
                <?php foreach ($courses as $i => $c): ?>
                <tr>
                    <td style="color:var(--gray-400);"><?= $i+1 ?></td>
                    <td>
                        <div style="font-weight:600;"><?= htmlspecialchars($c['title']) ?></div>
                        <div style="font-size:.78rem;color:var(--gray-400);"><?= htmlspecialchars(truncate($c['description']??'',60)) ?></div>
                    </td>
                    <td><span class="pill pill-blue"><?= htmlspecialchars($c['category']) ?></span></td>
                    <td><?= htmlspecialchars($c['duration']) ?></td>
                    <td style="font-weight:700;color:var(--primary);"><?= formatFee((float)$c['fee']) ?></td>
                    <td>
                        <span class="pill pill-green"><?= $c['enrolled_count'] ?> students</span>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($courses)): ?>
                <tr><td colspan="6" style="text-align:center;padding:40px;color:var(--gray-400);">No courses assigned to you yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/partials/instructor_footer.php'; ?>
