<?php
/**
 * SkillPro Institute - Admin: Schedules
 * File: admin/schedules.php
 */

$pageTitle  = 'Course Schedules';
$activePage = 'schedules';
require_once __DIR__ . '/partials/admin_header.php';

// Add schedule
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_schedule'])) {
    if (validateCsrfToken($_POST['csrf_token'] ?? '')) {
        execute($pdo,
            'INSERT INTO schedules (course_id, date, time, venue) VALUES (?,?,?,?)',
            [(int)$_POST['course_id'], $_POST['date'], $_POST['time'], sanitize($_POST['venue'] ?? '')]
        );
        setFlash('success', 'Schedule added.');
    }
    header('Location: schedules.php'); exit();
}

// Delete schedule
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    if (validateCsrfToken($_POST['csrf_token'] ?? '')) {
        execute($pdo, 'DELETE FROM schedules WHERE id = ?', [(int)$_POST['delete_id']]);
        setFlash('success', 'Schedule deleted.');
    }
    header('Location: schedules.php'); exit();
}

$schedules = fetchAll($pdo,
    'SELECT s.*, c.title AS course_title
     FROM schedules s
     JOIN courses c ON s.course_id = c.id
     ORDER BY s.date DESC, s.time ASC'
);
$courses   = fetchAll($pdo, 'SELECT id, title FROM courses ORDER BY title');
$csrfToken = generateCsrfToken();
?>

<div style="display:grid;grid-template-columns:1fr 1.6fr;gap:24px;align-items:start;">

    <!-- Add Schedule Form -->
    <div class="card">
        <div class="card-header"><h3 style="font-weight:700;font-size:1rem;"><i class="fas fa-calendar-plus" style="color:var(--primary);"></i> Add Schedule</h3></div>
        <div class="card-body">
            <form method="POST" action="schedules.php">
                <input type="hidden" name="csrf_token"   value="<?= $csrfToken ?>">
                <input type="hidden" name="add_schedule" value="1">
                <div class="form-group">
                    <label>Course</label>
                    <select name="course_id" class="form-control" required>
                        <option value="">Select course...</option>
                        <?php foreach ($courses as $c): ?>
                            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['title']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Date</label>
                    <input type="date" name="date" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Time</label>
                    <input type="time" name="time" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Venue</label>
                    <input type="text" name="venue" class="form-control" placeholder="Room / Online">
                </div>
                <button type="submit" class="btn btn-primary w-100"><i class="fas fa-plus"></i> Add Schedule</button>
            </form>
        </div>
    </div>

    <!-- Schedules Table -->
    <div class="table-wrapper">
        <div class="table-header">
            <h3 style="font-weight:700;font-size:1rem;"><i class="fas fa-calendar-alt" style="color:var(--primary);"></i> All Schedules</h3>
        </div>
        <table>
            <thead><tr><th>Course</th><th>Date</th><th>Time</th><th>Venue</th><th>Action</th></tr></thead>
            <tbody>
                <?php foreach ($schedules as $s): ?>
                <tr>
                    <td style="font-size:.875rem;font-weight:600;"><?= htmlspecialchars($s['course_title']) ?></td>
                    <td style="font-size:.875rem;"><?= date('M j, Y', strtotime($s['date'])) ?></td>
                    <td style="font-size:.875rem;"><?= date('g:i A', strtotime($s['time'])) ?></td>
                    <td style="font-size:.82rem;color:var(--gray-500);"><?= htmlspecialchars($s['venue'] ?? '—') ?></td>
                    <td>
                        <form method="POST" style="margin:0;">
                            <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                            <input type="hidden" name="delete_id"  value="<?= $s['id'] ?>">
                            <button type="submit" class="btn btn-danger btn-sm" data-confirm="Delete this schedule?">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($schedules)): ?>
                <tr><td colspan="5" style="text-align:center;padding:32px;color:var(--gray-400);">No schedules yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/partials/admin_footer.php'; ?>
