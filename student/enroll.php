<?php
/**
 * SkillPro Institute - Student: Course Enrollment
 * File: student/enroll.php
 * Description: Allows a student to enroll in a course (online or on-site).
 *              Prevents duplicate enrollments.
 */

$pageTitle  = 'Enroll in Course';
$activePage = 'search';
require_once __DIR__ . '/partials/student_header.php';

$studentId = getUserId();
$courseId  = (int)($_GET['course_id'] ?? 0);

if (!$courseId) {
    setFlash('error', 'Invalid course selection.');
    redirect('search.php');
}

$course = fetchOne($pdo,
    'SELECT c.*, i.name AS instructor_name
     FROM courses c LEFT JOIN instructors i ON c.instructor_id = i.id
     WHERE c.id = ?',
    [$courseId]
);

if (!$course) {
    setFlash('error', 'Course not found.');
    redirect('search.php');
}

// Check if already enrolled
$already = fetchOne($pdo,
    'SELECT id FROM enrollments WHERE student_id = ? AND course_id = ?',
    [$studentId, $courseId]
);

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid request.';
    } elseif ($already) {
        $errors[] = 'You are already enrolled in this course.';
    } else {
        $mode = in_array($_POST['mode'] ?? '', ['online','on-site']) ? $_POST['mode'] : 'online';
        execute($pdo,
            'INSERT INTO enrollments (student_id, course_id, mode) VALUES (?, ?, ?)',
            [$studentId, $courseId, $mode]
        );
        setFlash('success', 'You have successfully enrolled in "' . $course['title'] . '"!');
        redirect('courses.php');
    }
}

$csrfToken = generateCsrfToken();
?>

<div style="max-width:640px;">
    <a href="search.php" class="btn btn-outline btn-sm" style="margin-bottom:20px;">
        <i class="fas fa-arrow-left"></i> Back to Search
    </a>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <?= htmlspecialchars($errors[0]) ?>
        </div>
    <?php endif; ?>

    <!-- Course Preview Card -->
    <div class="card" style="margin-bottom:24px;">
        <div style="background:linear-gradient(135deg,var(--primary),var(--secondary));padding:28px;color:#fff;border-radius:var(--radius-lg) var(--radius-lg) 0 0;">
            <span style="opacity:.8;font-size:.8rem;text-transform:uppercase;letter-spacing:.5px;"><?= htmlspecialchars($course['category']) ?></span>
            <h2 style="font-family:var(--font-display);font-size:1.5rem;font-weight:700;margin-top:8px;">
                <?= htmlspecialchars($course['title']) ?>
            </h2>
        </div>
        <div class="card-body">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:16px;">
                <div style="background:var(--gray-50);border-radius:var(--radius-md);padding:14px;">
                    <div style="font-size:.75rem;color:var(--gray-400);text-transform:uppercase;margin-bottom:4px;">Duration</div>
                    <div style="font-weight:700;"><?= htmlspecialchars($course['duration']) ?></div>
                </div>
                <div style="background:var(--gray-50);border-radius:var(--radius-md);padding:14px;">
                    <div style="font-size:.75rem;color:var(--gray-400);text-transform:uppercase;margin-bottom:4px;">Fee</div>
                    <div style="font-weight:700;color:var(--primary);"><?= formatFee((float)$course['fee']) ?></div>
                </div>
                <div style="background:var(--gray-50);border-radius:var(--radius-md);padding:14px;">
                    <div style="font-size:.75rem;color:var(--gray-400);text-transform:uppercase;margin-bottom:4px;">Instructor</div>
                    <div style="font-weight:700;"><?= htmlspecialchars($course['instructor_name'] ?? 'TBA') ?></div>
                </div>
                <div style="background:var(--gray-50);border-radius:var(--radius-md);padding:14px;">
                    <div style="font-size:.75rem;color:var(--gray-400);text-transform:uppercase;margin-bottom:4px;">Category</div>
                    <div style="font-weight:700;"><?= htmlspecialchars($course['category']) ?></div>
                </div>
            </div>
            <?php if ($course['description']): ?>
                <p style="color:var(--gray-600);font-size:.9rem;line-height:1.6;">
                    <?= htmlspecialchars($course['description']) ?>
                </p>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($already): ?>
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i>
            You are already enrolled in this course.
            <a href="courses.php" style="font-weight:600;color:var(--primary);">View My Enrollments →</a>
        </div>
    <?php else: ?>
        <!-- Enrollment Form -->
        <div class="card">
            <div class="card-header">
                <h3 style="font-weight:700;font-size:1rem;">
                    <i class="fas fa-graduation-cap" style="color:var(--primary);"></i>
                    Complete Your Enrollment
                </h3>
            </div>
            <div class="card-body">
                <form method="POST" action="enroll.php?course_id=<?= $courseId ?>">
                    <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">

                    <div class="form-group">
                        <label>Learning Mode *</label>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:8px;">
                            <label style="cursor:pointer;">
                                <input type="radio" name="mode" value="online" style="display:none;" id="mode_online">
                                <div class="mode-card" style="border:2px solid var(--gray-200);border-radius:var(--radius-md);padding:16px;text-align:center;transition:var(--transition);"
                                     onclick="selectMode('online')">
                                    <div style="font-size:2rem;margin-bottom:8px;">🌐</div>
                                    <div style="font-weight:700;">Online</div>
                                    <div style="font-size:.8rem;color:var(--gray-400);">Learn from anywhere</div>
                                </div>
                            </label>
                            <label style="cursor:pointer;">
                                <input type="radio" name="mode" value="on-site" style="display:none;" id="mode_onsite">
                                <div class="mode-card" style="border:2px solid var(--gray-200);border-radius:var(--radius-md);padding:16px;text-align:center;transition:var(--transition);"
                                     onclick="selectMode('on-site')">
                                    <div style="font-size:2rem;margin-bottom:8px;">🏛️</div>
                                    <div style="font-weight:700;">On-Site</div>
                                    <div style="font-size:.8rem;color:var(--gray-400);">Attend in person</div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success w-100">
                        <i class="fas fa-check-circle"></i> Confirm Enrollment
                    </button>
                </form>
            </div>
        </div>

        <script>
        // Pre-select online mode
        document.addEventListener('DOMContentLoaded', () => selectMode('online'));

        function selectMode(mode) {
            document.getElementById('mode_online').checked = (mode === 'online');
            document.getElementById('mode_onsite').checked = (mode === 'on-site');
            document.querySelectorAll('.mode-card').forEach(c => {
                c.style.borderColor = 'var(--gray-200)';
                c.style.background  = '#fff';
            });
            const activeCard = mode === 'online'
                ? document.getElementById('mode_online').nextElementSibling
                : document.getElementById('mode_onsite').nextElementSibling;
            if (activeCard) {
                activeCard.style.borderColor = 'var(--primary)';
                activeCard.style.background  = 'var(--primary-light)';
            }
        }
        </script>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/partials/student_footer.php'; ?>
