<?php
/**
 * SkillPro Institute - Admin Dashboard
 * File: admin/index.php
 * Description: Overview KPI cards: total users, courses, enrollments, inquiries.
 *              Shows recent inquiries and latest registered users.
 */

$pageTitle  = 'Dashboard';
$activePage = 'dashboard';
require_once __DIR__ . '/partials/admin_header.php';

// ── KPI Data ─────────────────────────────────────────────────
$totalCourses     = fetchOne($pdo, 'SELECT COUNT(*) AS c FROM courses')['c']     ?? 0;
$totalStudents    = fetchOne($pdo, "SELECT COUNT(*) AS c FROM users WHERE role='student'")['c'] ?? 0;
$totalEnrollments = fetchOne($pdo, 'SELECT COUNT(*) AS c FROM enrollments')['c'] ?? 0;
$totalInquiries   = fetchOne($pdo, 'SELECT COUNT(*) AS c FROM inquiries')['c']   ?? 0;
$newInquiries     = fetchOne($pdo, "SELECT COUNT(*) AS c FROM inquiries WHERE status='new'")['c'] ?? 0;
$totalInstructors = fetchOne($pdo, 'SELECT COUNT(*) AS c FROM instructors')['c'] ?? 0;

// Recent inquiries
$recentInquiries = fetchAll($pdo, 'SELECT * FROM inquiries ORDER BY created_at DESC LIMIT 5');

// Recent users
$recentUsers = fetchAll($pdo, 'SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC LIMIT 6');
?>

<!-- KPI Cards -->
<div class="kpi-grid">
    <div class="kpi-card">
        <div class="kpi-icon blue"><i class="fas fa-book-open"></i></div>
        <div class="kpi-info">
            <h3><?= $totalCourses ?></h3>
            <p>Total Courses</p>
        </div>
    </div>
    <div class="kpi-card">
        <div class="kpi-icon green"><i class="fas fa-user-graduate"></i></div>
        <div class="kpi-info">
            <h3><?= $totalStudents ?></h3>
            <p>Registered Students</p>
        </div>
    </div>
    <div class="kpi-card">
        <div class="kpi-icon purple"><i class="fas fa-chalkboard-teacher"></i></div>
        <div class="kpi-info">
            <h3><?= $totalInstructors ?></h3>
            <p>Instructors</p>
        </div>
    </div>
    <div class="kpi-card">
        <div class="kpi-icon orange"><i class="fas fa-graduation-cap"></i></div>
        <div class="kpi-info">
            <h3><?= $totalEnrollments ?></h3>
            <p>Total Enrollments</p>
        </div>
    </div>
    <div class="kpi-card">
        <div class="kpi-icon red"><i class="fas fa-envelope"></i></div>
        <div class="kpi-info">
            <h3><?= $totalInquiries ?></h3>
            <p>Inquiries <span style="font-size:.75rem;color:var(--danger);">(<?= $newInquiries ?> new)</span></p>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:28px;">
    <a href="add_course.php" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Add Course</a>
    <a href="users.php"      class="btn btn-secondary btn-sm"><i class="fas fa-users"></i> View Users</a>
    <a href="inquiries.php"  class="btn btn-outline btn-sm"><i class="fas fa-envelope"></i> View Inquiries</a>
    <a href="notices.php"    class="btn btn-outline btn-sm"><i class="fas fa-bell"></i> Manage Notices</a>
</div>

<div style="display:grid;grid-template-columns:1.5fr 1fr;gap:24px;align-items:start;">

    <!-- Recent Inquiries -->
    <div class="table-wrapper">
        <div class="table-header">
            <h3 style="font-weight:700;font-size:1rem;">Recent Inquiries</h3>
            <a href="inquiries.php" class="btn btn-outline btn-sm"><i class="fas fa-arrow-right"></i> View All</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentInquiries as $inq): ?>
                <tr>
                    <td><?= htmlspecialchars($inq['name']) ?></td>
                    <td style="font-size:.82rem;"><?= htmlspecialchars($inq['email']) ?></td>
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
                        <?= date('M j', strtotime($inq['created_at'])) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($recentInquiries)): ?>
                <tr><td colspan="4" style="text-align:center;color:var(--gray-400);padding:24px;">No inquiries yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Recent Users -->
    <div class="table-wrapper">
        <div class="table-header">
            <h3 style="font-weight:700;font-size:1rem;">Recent Users</h3>
            <a href="users.php" class="btn btn-outline btn-sm"><i class="fas fa-arrow-right"></i> View All</a>
        </div>
        <table>
            <thead>
                <tr><th>Name</th><th>Role</th><th>Joined</th></tr>
            </thead>
            <tbody>
                <?php foreach ($recentUsers as $u): ?>
                <tr>
                    <td>
                        <div style="font-weight:600;font-size:.9rem;"><?= htmlspecialchars($u['name']) ?></div>
                        <div style="font-size:.78rem;color:var(--gray-400);"><?= htmlspecialchars($u['email']) ?></div>
                    </td>
                    <td>
                        <span class="pill <?= match($u['role']) {
                            'admin'      => 'pill-purple',
                            'instructor' => 'pill-blue',
                            default      => 'pill-green'
                        } ?>">
                            <?= ucfirst($u['role']) ?>
                        </span>
                    </td>
                    <td style="font-size:.82rem;color:var(--gray-400);">
                        <?= date('M j, Y', strtotime($u['created_at'])) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>

<?php require_once __DIR__ . '/partials/admin_footer.php'; ?>
