<?php
/**
 * SkillPro Institute - Admin: Manage Courses
 * File: admin/courses.php
 * Description: Lists all courses with edit and delete actions.
 *              Delete uses a POST confirmation to prevent CSRF.
 */

$pageTitle  = 'Manage Courses';
$activePage = 'courses';
require_once __DIR__ . '/partials/admin_header.php';

// ── Handle Delete ─────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        setFlash('error', 'Invalid request.');
    } else {
        $deleteId = (int)$_POST['delete_id'];
        execute($pdo, 'DELETE FROM courses WHERE id = ?', [$deleteId]);
        setFlash('success', 'Course deleted successfully.');
    }
    header('Location: courses.php');
    exit();
}

$courses = fetchAll($pdo,
    'SELECT c.*, i.name AS instructor_name
     FROM courses c
     LEFT JOIN instructors i ON c.instructor_id = i.id
     ORDER BY c.created_at DESC'
);

$csrfToken = generateCsrfToken();
?>

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;flex-wrap:wrap;gap:12px;">
    <div>
        <p style="color:var(--gray-500);"><?= count($courses) ?> course(s) in the catalogue</p>
    </div>
    <a href="add_course.php" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add New Course
    </a>
</div>

<div class="table-wrapper">
    <div class="table-header">
        <h3 style="font-weight:700;font-size:1rem;"><i class="fas fa-book-open" style="color:var(--primary);"></i> All Courses</h3>
    </div>
    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Duration</th>
                    <th>Fee</th>
                    <th>Instructor</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($courses)): ?>
                    <tr>
                        <td colspan="7" style="text-align:center;padding:40px;color:var(--gray-400);">
                            No courses yet. <a href="add_course.php" style="color:var(--primary);">Add one now</a>.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($courses as $i => $course): ?>
                    <tr>
                        <td style="color:var(--gray-400);font-size:.85rem;"><?= $i + 1 ?></td>
                        <td>
                            <div style="font-weight:600;"><?= htmlspecialchars($course['title']) ?></div>
                            <div style="font-size:.78rem;color:var(--gray-400);">
                                <?= htmlspecialchars(truncate($course['description'] ?? '', 60)) ?>
                            </div>
                        </td>
                        <td><span class="pill pill-blue"><?= htmlspecialchars($course['category']) ?></span></td>
                        <td><?= htmlspecialchars($course['duration']) ?></td>
                        <td style="font-weight:700;color:var(--primary);"><?= formatFee((float)$course['fee']) ?></td>
                        <td><?= htmlspecialchars($course['instructor_name'] ?? '—') ?></td>
                        <td>
                            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                                <a href="edit_course.php?id=<?= $course['id'] ?>" class="btn btn-outline btn-sm">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <!-- Delete via POST form -->
                                <form method="POST" action="courses.php" style="margin:0;">
                                    <input type="hidden" name="csrf_token"  value="<?= $csrfToken ?>">
                                    <input type="hidden" name="delete_id"   value="<?= $course['id'] ?>">
                                    <button type="submit" class="btn btn-danger btn-sm"
                                            data-confirm="Are you sure you want to delete '<?= htmlspecialchars(addslashes($course['title'])) ?>'? This action cannot be undone.">
                                        <i class="fas fa-trash-alt"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/partials/admin_footer.php'; ?>
