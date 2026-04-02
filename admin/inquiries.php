<?php
/**
 * SkillPro Institute - Admin: View Inquiries
 * File: admin/inquiries.php
 * Description: Lists all inquiries with status management (mark as read/replied).
 */

$pageTitle  = 'Inquiries';
$activePage = 'inquiries';
require_once __DIR__ . '/partials/admin_header.php';

// Update status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    if (validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $inquiryId = (int)$_POST['inquiry_id'];
        $status    = in_array($_POST['status'], ['new','read','replied']) ? $_POST['status'] : 'read';
        execute($pdo, 'UPDATE inquiries SET status = ? WHERE id = ?', [$status, $inquiryId]);
        setFlash('success', 'Inquiry status updated.');
    }
    header('Location: inquiries.php');
    exit();
}

$inquiries = fetchAll($pdo, 'SELECT * FROM inquiries ORDER BY created_at DESC');
$csrfToken = generateCsrfToken();
?>

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;flex-wrap:wrap;gap:12px;">
    <p style="color:var(--gray-500);"><?= count($inquiries) ?> inquiry(ies) total</p>
</div>

<div class="table-wrapper">
    <div class="table-header">
        <h3 style="font-weight:700;font-size:1rem;"><i class="fas fa-envelope" style="color:var(--primary);"></i> All Inquiries</h3>
    </div>
    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Message</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($inquiries as $i => $inq): ?>
                <tr style="<?= $inq['status'] === 'new' ? 'background:#fff8f8;' : '' ?>">
                    <td style="color:var(--gray-400);font-size:.85rem;"><?= $i + 1 ?></td>
                    <td style="font-weight:600;"><?= htmlspecialchars($inq['name']) ?></td>
                    <td style="font-size:.875rem;"><?= htmlspecialchars($inq['email']) ?></td>
                    <td style="max-width:260px;font-size:.875rem;color:var(--gray-600);">
                        <?= htmlspecialchars(truncate($inq['message'], 80)) ?>
                    </td>
                    <td>
                        <span class="pill <?= match($inq['status']) {
                            'new'     => 'pill-red',
                            'read'    => 'pill-yellow',
                            'replied' => 'pill-green',
                            default   => 'pill-gray'
                        } ?>">
                            <?= ucfirst($inq['status']) ?>
                        </span>
                    </td>
                    <td style="font-size:.82rem;color:var(--gray-400);">
                        <?= date('M j, Y', strtotime($inq['created_at'])) ?>
                    </td>
                    <td>
                        <form method="POST" action="inquiries.php" style="display:flex;gap:6px;flex-wrap:wrap;margin:0;">
                            <input type="hidden" name="csrf_token"   value="<?= $csrfToken ?>">
                            <input type="hidden" name="update_status" value="1">
                            <input type="hidden" name="inquiry_id"   value="<?= $inq['id'] ?>">
                            <select name="status" class="form-control" style="max-width:110px;padding:5px 8px;font-size:.8rem;">
                                <option value="new"     <?= $inq['status']==='new'     ? 'selected' : '' ?>>New</option>
                                <option value="read"    <?= $inq['status']==='read'    ? 'selected' : '' ?>>Read</option>
                                <option value="replied" <?= $inq['status']==='replied' ? 'selected' : '' ?>>Replied</option>
                            </select>
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="fas fa-check"></i> Update
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($inquiries)): ?>
                <tr><td colspan="7" style="text-align:center;padding:40px;color:var(--gray-400);">No inquiries yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/partials/admin_footer.php'; ?>
