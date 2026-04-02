<?php
/**
 * SkillPro Institute - Instructor Header Partial
 * File: instructor/partials/instructor_header.php
 */

require_once dirname(__DIR__) . '/config/db.php';
require_once dirname(__DIR__) . '/includes/functions.php';
require_once dirname(__DIR__) . '/includes/auth.php';

requireRole('instructor', '../login.php');

$pageTitle  = $pageTitle  ?? 'Instructor Panel';
$activePage = $activePage ?? '';

// Get instructor record
$instructorRecord = fetchOne($pdo,
    'SELECT * FROM instructors WHERE user_id = ?',
    [getUserId()]
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> | SkillPro Instructor</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="/skillpro-web-app/assets/css/style.css">
    <style>body { padding-top:0; } .main-content { padding-top:0; }</style>
</head>
<body>
<div class="dashboard-wrapper" style="min-height:100vh;">

<aside class="sidebar">
    <div class="sidebar-brand">
        <a href="/skillpro-web-app/index.php" style="color:#fff;font-family:var(--font-display);font-size:1.3rem;font-weight:700;text-decoration:none;display:flex;align-items:center;gap:8px;">
            <i class="fas fa-graduation-cap" style="color:var(--accent);"></i>
            Skill<strong style="color:var(--accent);">Pro</strong>
        </a>
        <div class="role-badge">Instructor</div>
        <p><?= htmlspecialchars(getUserName()) ?></p>
    </div>
    <nav class="sidebar-nav">
        <div class="sidebar-section-title">Main</div>
        <a href="index.php"     class="<?= $activePage==='dashboard' ? 'active':'' ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="courses.php"   class="<?= $activePage==='courses'   ? 'active':'' ?>"><i class="fas fa-book-open"></i> My Courses</a>
        <a href="schedules.php" class="<?= $activePage==='schedules' ? 'active':'' ?>"><i class="fas fa-calendar-alt"></i> My Schedules</a>
        <div class="sidebar-section-title">Account</div>
        <a href="/skillpro-web-app/index.php"><i class="fas fa-home"></i> Public Site</a>
        <a href="/skillpro-web-app/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </nav>
</aside>

<div class="dashboard-content">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:28px;
                background:#fff;border-radius:var(--radius-lg);padding:16px 24px;
                box-shadow:var(--shadow-sm);gap:16px;flex-wrap:wrap;">
        <div>
            <h1 style="font-family:var(--font-display);font-size:1.4rem;font-weight:700;color:var(--gray-900);">
                <?= htmlspecialchars($pageTitle) ?>
            </h1>
            <p style="color:var(--gray-500);font-size:.85rem;margin-top:2px;"><?= date('l, F j, Y') ?></p>
        </div>
        <div style="display:flex;align-items:center;gap:12px;">
            <span style="background:var(--primary-light);color:var(--primary);padding:6px 14px;border-radius:var(--radius-full);font-size:.82rem;font-weight:600;">
                <i class="fas fa-chalkboard-teacher"></i> Instructor
            </span>
            <a href="/skillpro-web-app/logout.php" class="btn btn-danger btn-sm">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>
    <?php displayFlash(); ?>
