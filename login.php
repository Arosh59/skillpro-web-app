<?php
/**
 * SkillPro Institute - Login Page
 * File: login.php
 * Description: User authentication for all roles (admin, instructor, student).
 *              Uses PDO prepared statements to prevent SQL injection.
 */

session_start();
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

// Redirect already-logged-in users
if (isLoggedIn()) {
    redirectToDashboard();
}

$errors = [];
$oldEmail = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // CSRF protection
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid request. Please refresh the page and try again.';
    } else {
        $email    = sanitize($_POST['email']    ?? '');
        $password =           $_POST['password'] ?? '';
        $oldEmail = $email;

        // ── Server-side Validation ──────────────────────────────
        if (empty($email)) {
            $errors[] = 'Email address is required.';
        } elseif (!isValidEmail($email)) {
            $errors[] = 'Please enter a valid email address.';
        }

        if (empty($password)) {
            $errors[] = 'Password is required.';
        }

        // ── Authenticate user ───────────────────────────────────
        if (empty($errors)) {
            $user = fetchOne($pdo,
                'SELECT id, name, email, password, role FROM users WHERE email = ?',
                [$email]
            );

            if (!$user || !verifyPassword($password, $user['password'])) {
                // Use a generic message to avoid user enumeration
                $errors[] = 'Invalid email or password. Please try again.';
            } else {
                // Successful login – regenerate session ID to prevent fixation
                session_regenerate_id(true);

                $_SESSION['user_id']   = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_role'] = $user['role'];
                $_SESSION['user_email']= $user['email'];

                setFlash('success', 'Welcome back, ' . $user['name'] . '!');
                redirectToDashboard();
            }
        }
    }
}

$csrfToken = generateCsrfToken();
$pageTitle = 'Login';
require_once __DIR__ . '/includes/header.php';
?>

<div class="auth-wrapper">
    <div class="auth-card animate-fade-in-up">

        <!-- Header -->
        <div class="auth-header">
            <div class="auth-icon"><i class="fas fa-sign-in-alt"></i></div>
            <h2>Welcome Back!</h2>
            <p>Sign in to access your SkillPro dashboard</p>
        </div>

        <!-- Server-side errors -->
        <?php if (!empty($errors)): ?>
            <div class="alert alert-error" style="margin-bottom:20px;">
                <?= htmlspecialchars($errors[0]) ?>
            </div>
        <?php endif; ?>

        <!-- Demo credentials notice -->
        <div class="alert alert-info" style="font-size:.83rem;margin-bottom:20px;">
            <strong>Demo Credentials:</strong><br>
            Admin: admin@skillpro.com / password123<br>
            Student: john@student.com / password123
        </div>

        <!-- Login Form -->
        <form id="loginForm" method="POST" action="login.php" novalidate>
            <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">

            <!-- Email -->
            <div class="form-group">
                <label for="email"><i class="fas fa-envelope"></i> Email Address</label>
                <input type="email" id="email" name="email" class="form-control"
                       placeholder="you@example.com"
                       value="<?= htmlspecialchars($oldEmail) ?>"
                       required autocomplete="email">
            </div>

            <!-- Password -->
            <div class="form-group">
                <label for="password"><i class="fas fa-lock"></i> Password</label>
                <div style="position:relative;">
                    <input type="password" id="password" name="password" class="form-control"
                           placeholder="Your password"
                           required autocomplete="current-password"
                           style="padding-right:44px;">
                    <button type="button" data-toggle-password="password"
                            style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--gray-400);">
                        <i class="fas fa-eye-slash"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100" style="margin-top:4px;">
                <i class="fas fa-sign-in-alt"></i> Login
            </button>
        </form>

        <div class="auth-divider">or</div>
        <p style="text-align:center;font-size:.9rem;color:var(--gray-500);">
            Don't have an account?
            <a href="register.php" style="color:var(--primary);font-weight:600;">Register here</a>
        </p>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
