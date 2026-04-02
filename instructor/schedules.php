<?php
/**
 * SkillPro Institute - Instructor: Schedules
 * File: instructor/schedules.php
 */

$pageTitle  = 'My Schedules';
$activePage = 'schedules';
require_once __DIR__ . '/partials/instructor_header.php';

$instrProfile = fetchOne($pdo, 'SELECT * FROM instructors WHERE user_id = ?', [getUserId()]);
$instrId      = $instrProfile['id'] ?? null;

$schedules = $instrId
    ? fetchAll($pdo,
        'SELECT s.*, c.title AS course_title
         FROM schedules s
         JOIN courses c ON s.course_id = c.id
         WHERE c.instructor_id = ?
         ORDER BY s.date DESC, s.time ASC',
        [$instrId])
    : [];
?>

<div class="table-wrapper">
    <div class="table-header">
        <h3 style="font-weight:700;font-size:1rem;"><i class="fas fa-calendar-alt" style="color:var(--primary);"></i> My Class Schedules</h3>
        <span style="color:var(--gray-500);font-size:.875rem;"><?= count($schedules) ?> schedule(s)</span>
    </div>
    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr><th>#</th><th>Course</th><th>Date</th><th>Time</th><th>Venue</th><th>Status</th></tr>
            </thead>
            <tbody>
                <?php foreach ($schedules as $i => $s): ?>
                <?php $isPast = strtotime($s['date']) < strtotime('today'); ?>
                <tr>
                    <td style="color:var(--gray-400);"><?= $i+1 ?></td>
                    <td style="font-weight:600;font-size:.9rem;"><?= htmlspecialchars($s['course_title']) ?></td>
                    <td><?= date('D, M j, Y', strtotime($s['date'])) ?></td>
                    <td><?= date('g:i A', strtotime($s['time'])) ?></td>
                    <td style="color:var(--gray-500);"><?= htmlspecialchars($s['venue'] ?? '—') ?></td>
                    <td>
                        <span class="pill <?= $isPast ? 'pill-gray' : 'pill-green' ?>">
                            <?= $isPast ? 'Completed' : 'Upcoming' ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($schedules)): ?>
                <tr><td colspan="6" style="text-align:center;padding:40px;color:var(--gray-400);">No schedules found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/partials/instructor_footer.php'; ?>
