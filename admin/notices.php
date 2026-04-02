<?php
/**
 * SkillPro Institute - Admin: Notices Management
 * File: admin/notices.php
 */

$pageTitle  = 'Manage Notices';
$activePage = 'notices';
require_once __DIR__ . '/partials/admin_header.php';

// Add notice
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_notice'])) {
    if (validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $title = sanitize($_POST['title'] ?? '');
        $desc  = sanitize($_POST['description'] ?? '');
        $date  = sanitize($_POST['date'] ?? date('Y-m-d'));
        if ($title && $desc) {
            execute($pdo, 'INSERT INTO notices (title, description, date) VALUES (?,?,?)', [$title, $desc, $date]);
            setFlash('success', 'Notice added.');
        }
    }
    header('Location: notices.php'); exit();
}

// Delete notice
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    if (validateCsrfToken($_POST['csrf_token'] ?? '')) {
        execute($pdo, 'DELETE FROM notices WHERE id = ?', [(int)$_POST['delete_id']]);
        setFlash('success', 'Notice deleted.');
    }
    header('Location: notices.php'); exit();
}

$notices   = fetchAll($pdo, 'SELECT * FROM notices ORDER BY date DESC');
$csrfToken = generateCsrfToken();
?>

<div style="display:grid;grid-template-columns:1fr 1.6fr;gap:24px;align-items:start;">

    <!-- Add Notice Form -->
    <div class="card">
        <div class="card-header"><h3 style="font-weight:700;font-size:1rem;"><i class="fas fa-plus" style="color:var(--primary);"></i> Add Notice</h3></div>
        <div class="card-body">
            <form method="POST" action="notices.php">
                <input type="hidden" name="csrf_token"  value="<?= $csrfToken ?>">
                <input type="hidden" name="add_notice"  value="1">
                <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="title" class="form-control" placeholder="Notice title..." required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="4" placeholder="Notice details..." required></textarea>
                </div>
                <div class="form-group">
                    <label>Date</label>
                    <input type="date" name="date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                </div>
                <button type="submit" class="btn btn-primary w-100"><i class="fas fa-plus"></i> Publish Notice</button>
            </form>
        </div>
    </div>

    <!-- Notices Table -->
    <div class="table-wrapper">
        <div class="table-header">
            <h3 style="font-weight:700;font-size:1rem;"><i class="fas fa-bell" style="color:var(--primary);"></i> All Notices</h3>
        </div>
        <table>
            <thead><tr><th>Title</th><th>Date</th><th>Action</th></tr></thead>
            <tbody>
                <?php foreach ($notices as $n): ?>
                <tr>
                    <td>
                        <div style="font-weight:600;font-size:.9rem;"><?= htmlspecialchars($n['title']) ?></div>
                        <div style="font-size:.78rem;color:var(--gray-400);"><?= htmlspecialchars(truncate($n['description'],60)) ?></div>
                    </td>
                    <td style="font-size:.82rem;color:var(--gray-400);"><?= date('M j, Y', strtotime($n['date'])) ?></td>
                    <td>
                        <form method="POST" action="notices.php" style="margin:0;">
                            <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                            <input type="hidden" name="delete_id"  value="<?= $n['id'] ?>">
                            <button type="submit" class="btn btn-danger btn-sm" data-confirm="Delete this notice?">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($notices)): ?>
                <tr><td colspan="3" style="text-align:center;padding:32px;color:var(--gray-400);">No notices yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/partials/admin_footer.php'; ?>
