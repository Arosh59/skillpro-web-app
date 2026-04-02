<?php
/**
 * SkillPro Institute - Home Page
 * File: index.php
 * Description: Landing page with hero section, featured courses,
 *              statistics, features overview, and notices board.
 */

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

// Fetch data for the page
$featuredCourses = fetchAll($pdo,
    'SELECT c.*, i.name AS instructor_name
     FROM courses c
     LEFT JOIN instructors i ON c.instructor_id = i.id
     ORDER BY c.created_at DESC LIMIT 6'
);

$notices = fetchAll($pdo,
    'SELECT * FROM notices ORDER BY date DESC LIMIT 4'
);

// Platform statistics
$totalCourses     = fetchOne($pdo, 'SELECT COUNT(*) AS cnt FROM courses')['cnt'] ?? 0;
$totalStudents    = fetchOne($pdo, "SELECT COUNT(*) AS cnt FROM users WHERE role='student'")['cnt'] ?? 0;
$totalInstructors = fetchOne($pdo, 'SELECT COUNT(*) AS cnt FROM instructors')['cnt'] ?? 0;
$totalEnrollments = fetchOne($pdo, 'SELECT COUNT(*) AS cnt FROM enrollments')['cnt'] ?? 0;

$pageTitle = 'Home – Professional Skills Training';
require_once __DIR__ . '/includes/header.php';
?>

<!-- ============================================================
     HERO SECTION
============================================================ -->
<section class="hero">
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>

    <div class="hero-container">
        <!-- Left: Content -->
        <div class="hero-content">
            <div class="hero-badge">
                <i class="fas fa-star"></i>
                #1 Rated Professional Training Institute
            </div>
            <h1>Unlock Your <span>Professional</span> Potential</h1>
            <p>Master in-demand skills with expert-led courses designed for the real world. Learn at your own pace, online or on-site.</p>
            <div class="hero-cta">
                <a href="courses.php" class="btn-hero-primary">
                    <i class="fas fa-book-open"></i> Explore Courses
                </a>
                <a href="register.php" class="btn-hero-outline">
                    <i class="fas fa-user-plus"></i> Get Started Free
                </a>
            </div>

            <div class="hero-stats">
                <div class="stat">
                    <h3><span data-count="<?= $totalCourses ?>" data-suffix="+">0+</span></h3>
                    <p>Courses Available</p>
                </div>
                <div class="stat">
                    <h3><span data-count="<?= $totalStudents ?>" data-suffix="+">0+</span></h3>
                    <p>Active Students</p>
                </div>
                <div class="stat">
                    <h3><span data-count="<?= $totalInstructors ?>" data-suffix="+">0+</span></h3>
                    <p>Expert Instructors</p>
                </div>
            </div>
        </div>

        <!-- Right: Visual card -->
        <div class="hero-visual">
            <div class="hero-card">
                <h3><i class="fas fa-fire" style="color:#fbbf24;"></i> Popular Right Now</h3>
                <div class="hero-card-list">
                    <?php foreach (array_slice($featuredCourses, 0, 4) as $c): ?>
                    <div class="hero-card-item">
                        <i class="fas fa-<?= match(strtolower($c['category'] ?? '')) {
                            'web development'      => 'code',
                            'data science'         => 'chart-line',
                            'design'               => 'paint-brush',
                            'artificial intelligence','ai' => 'robot',
                            'marketing'            => 'bullhorn',
                            default                => 'book'
                        } ?>"></i>
                        <div>
                            <p><?= htmlspecialchars($c['title']) ?></p>
                            <p><?= htmlspecialchars($c['category']) ?> · <?= htmlspecialchars($c['duration']) ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     STATISTICS SECTION
============================================================ -->
<section class="section" style="background:#fff;">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-card animate-fade-in-up delay-1">
                <div class="stat-icon"><i class="fas fa-book-open"></i></div>
                <h3 data-count="<?= $totalCourses ?>" data-suffix="+"><?= $totalCourses ?>+</h3>
                <p>Courses Available</p>
            </div>
            <div class="stat-card animate-fade-in-up delay-2">
                <div class="stat-icon"><i class="fas fa-users"></i></div>
                <h3 data-count="<?= $totalStudents ?>" data-suffix="+"><?= $totalStudents ?>+</h3>
                <p>Enrolled Students</p>
            </div>
            <div class="stat-card animate-fade-in-up delay-3">
                <div class="stat-icon"><i class="fas fa-chalkboard-teacher"></i></div>
                <h3 data-count="<?= $totalInstructors ?>" data-suffix="+"><?= $totalInstructors ?>+</h3>
                <p>Expert Instructors</p>
            </div>
            <div class="stat-card animate-fade-in-up delay-4">
                <div class="stat-icon" style="color:var(--secondary);"><i class="fas fa-graduation-cap"></i></div>
                <h3 data-count="<?= $totalEnrollments ?>" data-suffix="+"><?= $totalEnrollments ?>+</h3>
                <p>Successful Enrollments</p>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     FEATURED COURSES SECTION
============================================================ -->
<section class="section section-alt">
    <div class="container">
        <div class="section-header">
            <span class="badge">Our Courses</span>
            <h2>Explore Our Top Courses</h2>
            <p>Hand-picked courses taught by industry experts to help you build real-world skills.</p>
        </div>

        <div class="courses-grid">
            <?php foreach ($featuredCourses as $course): ?>
            <div class="card course-card animate-fade-in-up">
                <!-- Category banner -->
                <div style="background:linear-gradient(135deg,var(--primary),var(--secondary));padding:20px 24px;color:#fff;">
                    <span style="opacity:.8;font-size:.8rem;letter-spacing:.5px;text-transform:uppercase;">
                        <?= htmlspecialchars($course['category']) ?>
                    </span>
                    <div style="font-size:2.5rem;margin-top:6px;">
                        <?= match(strtolower($course['category'] ?? '')) {
                            'web development'         => '💻',
                            'data science'            => '📊',
                            'design'                  => '🎨',
                            'artificial intelligence' => '🤖',
                            'marketing'               => '📣',
                            'business'                => '💼',
                            default                   => '📚'
                        } ?>
                    </div>
                </div>

                <div class="card-body">
                    <span class="course-badge"><?= htmlspecialchars($course['category']) ?></span>
                    <h3><?= htmlspecialchars($course['title']) ?></h3>
                    <p class="course-desc"><?= htmlspecialchars(truncate($course['description'] ?? '', 90)) ?></p>

                    <div class="course-instructor">
                        <i class="fas fa-user-tie"></i>
                        <?= htmlspecialchars($course['instructor_name'] ?? 'TBA') ?>
                    </div>

                    <div class="course-meta">
                        <span><i class="fas fa-clock"></i> <?= htmlspecialchars($course['duration']) ?></span>
                        <span><i class="fas fa-tag"></i> <?= formatFee((float)$course['fee']) ?></span>
                    </div>
                </div>

                <div class="card-footer" style="display:flex;justify-content:space-between;align-items:center;">
                    <span class="course-fee"><?= formatFee((float)$course['fee']) ?></span>
                    <a href="courses.php#course-<?= $course['id'] ?>" class="btn btn-primary btn-sm">
                        <i class="fas fa-arrow-right"></i> Details
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div style="text-align:center;margin-top:36px;">
            <a href="courses.php" class="btn btn-outline btn-lg">
                <i class="fas fa-th-large"></i> View All Courses
            </a>
        </div>
    </div>
</section>

<!-- ============================================================
     WHY CHOOSE US SECTION
============================================================ -->
<section class="section" style="background:#fff;">
    <div class="container">
        <div class="section-header">
            <span class="badge">Why SkillPro</span>
            <h2>Why Thousands Choose Us</h2>
            <p>We provide the best learning experience backed by industry expertise and proven results.</p>
        </div>

        <div class="features-grid">
            <div class="card feature-card animate-fade-in-up delay-1">
                <div class="feature-icon"><i class="fas fa-chalkboard-teacher"></i></div>
                <h3>Expert Instructors</h3>
                <p>Learn from certified professionals with years of real-world industry experience.</p>
            </div>
            <div class="card feature-card animate-fade-in-up delay-2">
                <div class="feature-icon"><i class="fas fa-laptop-code"></i></div>
                <h3>Flexible Learning</h3>
                <p>Choose between online and on-site classes that fit your busy schedule.</p>
            </div>
            <div class="card feature-card animate-fade-in-up delay-3">
                <div class="feature-icon"><i class="fas fa-certificate"></i></div>
                <h3>Certification</h3>
                <p>Earn industry-recognized certificates upon successful course completion.</p>
            </div>
            <div class="card feature-card animate-fade-in-up delay-4">
                <div class="feature-icon"><i class="fas fa-headset"></i></div>
                <h3>24/7 Support</h3>
                <p>Get help whenever you need it from our dedicated student support team.</p>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     NOTICES / ANNOUNCEMENTS SECTION
============================================================ -->
<?php if (!empty($notices)): ?>
<section class="section section-alt">
    <div class="container">
        <div class="section-header">
            <span class="badge">Announcements</span>
            <h2>Latest Notices &amp; Updates</h2>
            <p>Stay informed with the latest news and announcements from SkillPro Institute.</p>
        </div>

        <div class="notices-grid">
            <?php foreach ($notices as $notice): ?>
            <div class="card notice-card animate-fade-in-up">
                <div class="notice-date">
                    <i class="fas fa-calendar-alt"></i>
                    <?= date('F j, Y', strtotime($notice['date'])) ?>
                </div>
                <h4><?= htmlspecialchars($notice['title']) ?></h4>
                <p><?= htmlspecialchars(truncate($notice['description'], 130)) ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ============================================================
     CTA BANNER
============================================================ -->
<section class="section" style="background:#fff;">
    <div class="container">
        <div class="enroll-banner animate-fade-in-up">
            <h2>Ready to Start Your Learning Journey?</h2>
            <p>Join SkillPro Institute today and transform your career with industry-leading courses.</p>
            <div style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap;">
                <a href="register.php" class="btn-hero-primary">
                    <i class="fas fa-rocket"></i> Start Learning Today
                </a>
                <a href="contact.php" class="btn-hero-outline">
                    <i class="fas fa-envelope"></i> Contact Us
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
