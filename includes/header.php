<?php
/**
 * SkillPro Institute - Header Include
 * File: includes/header.php
 * Description: Global HTML <head>, navigation bar, and flash message display.
 *              Included at the top of every public-facing page.
 *
 * Variables expected (set before including this file):
 *   $pageTitle (string) – page <title>
 */

if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/functions.php';

$pageTitle = $pageTitle ?? 'SkillPro Institute';
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="SkillPro Institute – Professional skills training and certification courses online and on-site.">
    <title><?= htmlspecialchars($pageTitle) ?> | SkillPro Institute</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="/skillpro-web-app/assets/css/style.css">
</head>
<body>

<!-- ============================================================
     NAVIGATION BAR
============================================================ -->
<nav class="navbar" id="navbar">
    <div class="nav-container">
        <!-- Brand / Logo -->
        <a href="/skillpro-web-app/index.php" class="nav-brand">
            <i class="fas fa-graduation-cap"></i>
            <span>Skill<strong>Pro</strong></span>
        </a>

        <!-- Hamburger (mobile) -->
        <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation">
            <span></span><span></span><span></span>
        </button>

        <!-- Nav links -->
        <div class="nav-menu" id="navMenu">
            <ul class="nav-links">
                <li><a href="/skillpro-web-app/index.php"      class="<?= $currentPage === 'index'   ? 'active' : '' ?>"><i class="fas fa-home"></i> Home</a></li>
                <li><a href="/skillpro-web-app/courses.php"    class="<?= $currentPage === 'courses' ? 'active' : '' ?>"><i class="fas fa-book-open"></i> Courses</a></li>
                <li><a href="/skillpro-web-app/contact.php"    class="<?= $currentPage === 'contact' ? 'active' : '' ?>"><i class="fas fa-envelope"></i> Contact</a></li>

                <?php if (isLoggedIn()): ?>
                    <!-- Logged-in user dropdown -->
                    <li class="nav-dropdown">
                        <a href="#" class="nav-dropdown-toggle">
                            <i class="fas fa-user-circle"></i>
                            <?= htmlspecialchars(getUserName()) ?>
                            <i class="fas fa-chevron-down"></i>
                        </a>
                        <ul class="dropdown-menu">
                            <?php
                            $role = getUserRole();
                            $dashboardUrl = match($role) {
                                'admin'      => '/skillpro-web-app/admin/index.php',
                                'instructor' => '/skillpro-web-app/instructor/index.php',
                                default      => '/skillpro-web-app/student/index.php',
                            };
                            ?>
                            <li><a href="<?= $dashboardUrl ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                            <li><a href="/skillpro-web-app/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li><a href="/skillpro-web-app/login.php"    class="btn-nav <?= $currentPage === 'login'    ? 'active' : '' ?>"><i class="fas fa-sign-in-alt"></i> Login</a></li>
                    <li><a href="/skillpro-web-app/register.php" class="btn-nav btn-nav-outline <?= $currentPage === 'register' ? 'active' : '' ?>"><i class="fas fa-user-plus"></i> Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- ============================================================
     FLASH MESSAGES
============================================================ -->
<?php displayFlash(); ?>

<!-- ============================================================
     PAGE CONTENT STARTS
============================================================ -->
<main class="main-content">
