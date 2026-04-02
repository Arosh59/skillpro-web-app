<?php
/**
 * SkillPro Institute - Admin: Manage Users
 * File: admin/users.php
 * Description: Lists all registered users with role badges.
 *              Admin can delete users (except themselves).
 */

$pageTitle  = 'Manage Users';
$activePage = 'users';
require_once __DIR__ . '/partials/admin_header.php';

// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        setFlash('error', 'Invalid request.');
    } else {
        $deleteId = (int)$_POST['delete_id'];
        if ($deleteId === getUserId()) {
            setFlash('error', 'You cannot delete your own account.');
        } else {
            execute($pdo, 'DELETE FROM users WHERE id = ?', [$deleteId]);
            setFlash('success', 'User deleted successfully.');
        }
    }
    header('Location: users.php');
    exit();
}

$users = fetchAll($pdo,
    'SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC'
);

$csrfToken = generateCsrfToken();
?>

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;flex-wrap:wrap;gap:12px;">
    <p style="color:var(--gray-500);"><?= count($users) ?> user(s) registered</p>
</div>

<div class="table-wrapper">
    <div class="table-header">
        <h3 style="font-weight:700;font-size:1rem;"><i class="fas fa-users" style="color:var(--primary);"></i> All Users</h3>
    </div>
    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Joined</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $i => $u): ?>
                <tr>
                    <td style="color:var(--gray-400);font-size:.85rem;"><?= $i + 1 ?></td>
                    <td style="font-weight:600;"><?= htmlspecialchars($u['name']) ?></td>
                    <td style="font-size:.875rem;"><?= htmlspecialchars($u['email']) ?></td>
                    <td>
                        <span class="pill <?= match($u['role']) {
                            'admin'      => 'pill-purple',
                            'instructor' => 'pill-blue',
                            default      => 'pill-green'
                        } ?>">
                            <i class="fas fa-<?= match($u['role']) {
                                'admin'      => 'user-shield',
                                'instructor' => 'chalkboard-teacher',
                                default      => 'user-graduate'
                            } ?>"></i>
                            <?= ucfirst($u['role']) ?>
                        </span>
                    </td>
                    <td style="font-size:.82rem;color:var(--gray-400);">
                        <?= date('M j, Y', strtotime($u['created_at'])) ?>
                    </td>
                    <td>
                        <?php if ($u['id'] !== getUserId()): ?>
                        <form method="POST" action="users.php" style="margin:0;display:inline;">
                            <input type="hidden" name="csrf_token"  value="<?= $csrfToken ?>">
                            <input type="hidden" name="delete_id"   value="<?= $u['id'] ?>">
                            <button type="submit" class="btn btn-danger btn-sm"
                                    data-confirm="Delete user '<?= htmlspecialchars(addslashes($u['name'])) ?>'? This cannot be undone.">
                                <i class="fas fa-trash-alt"></i> Delete
                            </button>
                        </form>
                        <?php else: ?>
                            <span style="color:var(--gray-400);font-size:.82rem;">(You)</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/partials/admin_footer.php'; ?>
