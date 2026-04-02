<?php
/**
 * SkillPro Institute - Contact / Inquiry Page
 * File: contact.php
 * Description: Public inquiry submission form with server-side and
 *              client-side validation. Submissions saved to `inquiries` table.
 */

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

$errors = [];
$old    = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid request. Please refresh the page.';
    } else {
        $name    = sanitize($_POST['name']    ?? '');
        $email   = sanitize($_POST['email']   ?? '');
        $message = sanitize($_POST['message'] ?? '');
        $old     = compact('name', 'email', 'message');

        // Validation
        if (empty($name))    $errors[] = 'Your name is required.';
        if (!isValidEmail($email)) $errors[] = 'Please enter a valid email address.';
        if (strlen($message) < 10) $errors[] = 'Message must be at least 10 characters long.';

        if (empty($errors)) {
            execute($pdo,
                'INSERT INTO inquiries (name, email, message) VALUES (?, ?, ?)',
                [$name, $email, $message]
            );
            setFlash('success', 'Thank you! Your inquiry has been submitted. We will get back to you within 1-2 business days.');
            redirect('contact.php');
        }
    }
}

$csrfToken = generateCsrfToken();
$pageTitle = 'Contact Us';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Hero -->
<div class="page-hero">
    <div class="container">
        <h1><i class="fas fa-envelope"></i> Contact Us</h1>
        <p>We'd love to hear from you. Send us a message and we'll respond soon.</p>
        <nav class="breadcrumb">
            <a href="index.php">Home</a>
            <i class="fas fa-chevron-right"></i>
            <span>Contact</span>
        </nav>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="contact-grid">

            <!-- ── Contact Info ──────────────────────────────── -->
            <div class="contact-info">
                <div class="contact-info-item animate-fade-in-up delay-1">
                    <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div>
                        <h4>Our Location</h4>
                        <p>123 Education Avenue<br>Tech City, TC 10001</p>
                    </div>
                </div>
                <div class="contact-info-item animate-fade-in-up delay-2">
                    <div class="info-icon"><i class="fas fa-phone-alt"></i></div>
                    <div>
                        <h4>Phone Number</h4>
                        <p>+1 (800) 555-SKILL<br>Mon–Fri, 9 AM – 6 PM</p>
                    </div>
                </div>
                <div class="contact-info-item animate-fade-in-up delay-3">
                    <div class="info-icon"><i class="fas fa-envelope"></i></div>
                    <div>
                        <h4>Email Address</h4>
                        <p>info@skillpro.com<br>support@skillpro.com</p>
                    </div>
                </div>
                <div class="contact-info-item animate-fade-in-up delay-4">
                    <div class="info-icon"><i class="fas fa-clock"></i></div>
                    <div>
                        <h4>Office Hours</h4>
                        <p>Monday – Friday: 9 AM – 6 PM<br>Saturday: 10 AM – 4 PM</p>
                    </div>
                </div>

                <!-- Social Media Links -->
                <div class="card" style="padding:24px;margin-top:8px;">
                    <h4 style="margin-bottom:16px;font-weight:700;">Follow Us</h4>
                    <div class="footer-social" style="gap:12px;">
                        <a href="#" aria-label="Facebook" style="width:44px;height:44px;background:var(--primary-light);color:var(--primary);border-radius:50%;display:grid;place-items:center;font-size:1.1rem;transition:var(--transition);">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" aria-label="Twitter" style="width:44px;height:44px;background:var(--primary-light);color:var(--primary);border-radius:50%;display:grid;place-items:center;font-size:1.1rem;transition:var(--transition);">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" aria-label="LinkedIn" style="width:44px;height:44px;background:var(--primary-light);color:var(--primary);border-radius:50%;display:grid;place-items:center;font-size:1.1rem;transition:var(--transition);">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="#" aria-label="Instagram" style="width:44px;height:44px;background:var(--primary-light);color:var(--primary);border-radius:50%;display:grid;place-items:center;font-size:1.1rem;transition:var(--transition);">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- ── Inquiry Form ──────────────────────────────── -->
            <div class="card animate-fade-in-up">
                <div class="card-header">
                    <h3 style="font-weight:700;font-size:1.2rem;">
                        <i class="fas fa-paper-plane" style="color:var(--primary);"></i>
                        Send Us a Message
                    </h3>
                    <p style="color:var(--gray-500);font-size:.875rem;margin-top:4px;">
                        Fill out the form and we'll get back to you within 1–2 business days.
                    </p>
                </div>

                <div class="card-body">
                    <!-- Validation errors -->
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-error">
                            <ul style="margin:0;padding-left:16px;">
                                <?php foreach ($errors as $err): ?>
                                    <li><?= htmlspecialchars($err) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form id="contactForm" method="POST" action="contact.php" novalidate>
                        <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">

                        <div class="form-group">
                            <label for="name"><i class="fas fa-user"></i> Full Name</label>
                            <input type="text" id="name" name="name" class="form-control"
                                   placeholder="John Doe"
                                   value="<?= htmlspecialchars($old['name'] ?? '') ?>"
                                   required>
                        </div>

                        <div class="form-group">
                            <label for="email"><i class="fas fa-envelope"></i> Email Address</label>
                            <input type="email" id="email" name="email" class="form-control"
                                   placeholder="you@example.com"
                                   value="<?= htmlspecialchars($old['email'] ?? '') ?>"
                                   required>
                        </div>

                        <div class="form-group">
                            <label for="message"><i class="fas fa-comment-alt"></i> Your Message</label>
                            <textarea id="message" name="message" class="form-control"
                                      placeholder="Write your message here... (minimum 10 characters)"
                                      rows="6" required><?= htmlspecialchars($old['message'] ?? '') ?></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-paper-plane"></i> Send Message
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
