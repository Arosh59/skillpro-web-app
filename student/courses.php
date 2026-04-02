<?php
/**
 * SkillPro Institute - Student: My Enrollments
 * File: student/courses.php
 */

$pageTitle  = 'My Enrollments';
$activePage = 'courses';
require_once __DIR__ . '/partials/student_header.php';

$studentId = getUserId();

$enrollments = fetchAll($pdo,
    'SELECT e.*, c.title, c.category, c.duration, c.fee, c.description,
            i.name AS instructor_name
     FROM enrollments e
     JOIN courses c ON e.course_id = c.id
     LEFT JOIN instructors i ON c.instructor_id = i.id
     WHERE e.student_id = ?
     ORDER BY e.enrolled_at DESC',
    [$studentId]
);
?>

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;flex-wrap:wrap;gap:12px;">
    <p style="color:var(--gray-500);">You are enrolled in <strong><?= count($enrollments) ?></strong> course(s).</p>
    <a href="search.php" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Enroll in More</a>
</div>

<?php if (empty($enrollments)): ?>
    <div class="card" style="padding:60px;text-align:center;color:var(--gray-400);">
        <i class="fas fa-graduation-cap" style="font-size:3rem;margin-bottom:16px;opacity:.3;"></i>
        <h3 style="color:var(--gray-500);">No enrollments yet</h3>
        <p style="margin-bottom:20px;">Browse our courses and enroll in something new!</p>
        <a href="search.php" class="btn btn-primary"><i class="fas fa-search"></i> Find Courses</a>
    </div>
<?php else: ?>
    <div class="courses-grid">
        <?php foreach ($enrollments as $e): ?>
        <div class="card course-card">
            <!-- Banner -->
            <div style="background:linear-gradient(135deg,var(--primary),var(--secondary));padding:22px;color:#fff;">
                <span style="opacity:.8;font-size:.75rem;text-transform:uppercase;letter-spacing:.5px;"><?= htmlspecialchars($e['category']) ?></span>
                <div style="font-size:2.5rem;margin-top:8px;">
                    <?= match(strtolower($e['category']??'')) {
                        'web development'=>'💻','data science'=>'📊','design'=>'🎨',
                        'artificial intelligence'=>'🤖','marketing'=>'📣','business'=>'💼',default=>'📚'
                    } ?>
                </div>
                <span style="position:absolute;display:inline-block;top:0;right:0;margin:14px;background:rgba(255,255,255,.2);border-radius:var(--radius-full);padding:3px 12px;font-size:.78rem;font-weight:600;">
                    <?= $e['mode'] === 'online' ? '🌐 Online' : '🏛️ On-Site' ?>
                </span>
            </div>

            <div class="card-body">
                <span class="course-badge"><?= htmlspecialchars($e['category']) ?></span>
                <h3><?= htmlspecialchars($e['title']) ?></h3>
                <p class="course-desc"><?= htmlspecialchars(truncate($e['description']??'',90)) ?></p>
                <div class="course-instructor">
                    <i class="fas fa-user-tie"></i>
                    <?= htmlspecialchars($e['instructor_name'] ?? 'TBA') ?>
                </div>
                <div class="course-meta">
                    <span><i class="fas fa-clock"></i> <?= htmlspecialchars($e['duration']) ?></span>
                    <span><i class="fas fa-tag"></i> <?= formatFee((float)$e['fee']) ?></span>
                </div>
            </div>
            <div class="card-footer" style="display:flex;justify-content:space-between;align-items:center;">
                <span style="font-size:.8rem;color:var(--gray-400);">
                    Enrolled: <?= date('M j, Y', strtotime($e['enrolled_at'])) ?>
                </span>
                <span class="pill pill-green"><i class="fas fa-check"></i> Enrolled</span>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/partials/student_footer.php'; ?>
