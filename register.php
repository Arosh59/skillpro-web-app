<?php
/**
 * SkillPro Institute - Register Page
 * File: register.php
 * Description: New student registration with server-side validation,
 *              password hashing, and duplicate email check.
 */

session_start();
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

// Redirect already-logged-in users to their dashboard
if (isLoggedIn()) {
    redirectToDashboard();
}

$errors = [];
$old    = [];  // repopulate form fields on error

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // CSRF protection
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid request. Please try again.';
    } else {
        // Retrieve & sanitize inputs
        $name     = sanitize($_POST['name']             ?? '');
        $email    = sanitize($_POST['email']            ?? '');
        $password =           $_POST['password']        ?? '';
        $confirm  =           $_POST['confirm_password'] ?? '';

        $old = compact('name', 'email');

        // ── Server-side Validation ──────────────────────────────
        if (empty($name)) {
            $errors[] = 'Full name is required.';
        } elseif (strlen($name) < 2 || strlen($name) > 100) {
            $errors[] = 'Full name must be between 2 and 100 characters.';
        }

        if (empty($email)) {
            $errors[] = 'Email address is required.';
        } elseif (!isValidEmail($email)) {
            $errors[] = 'Please enter a valid email address.';
        }

        if (empty($password)) {
            $errors[] = 'Password is required.';
        } elseif (strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters.';
        } elseif (!preg_match('/[A-Z]/', $password)) {
            $errors[] = 'Password must contain at least one uppercase letter.';
        } elseif (!preg_match('/[0-9]/', $password)) {
            $errors[] = 'Password must contain at least one number.';
        }

        if ($password !== $confirm) {
            $errors[] = 'Passwords do not match.';
        }

        // Check for duplicate email
        if (empty($errors)) {
            $existing = fetchOne($pdo, 'SELECT id FROM users WHERE email = ?', [$email]);
            if ($existing) {
                $errors[] = 'An account with this email already exists. Please <a href="login.php">log in</a>.';
            }
        }

        // ── Insert new user ─────────────────────────────────────
        if (empty($errors)) {
            $hashed = hashPassword($password);
            execute($pdo,
                'INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)',
                [$name, $email, $hashed, 'student']
            );

            setFlash('success', 'Registration successful! You can now log in.');
            redirect('login.php');
        }
    }
}

// Generate CSRF token for the form
$csrfToken = generateCsrfToken();
$pageTitle = 'Register';
require_once __DIR__ . '/includes/header.php';
?>

<div class="auth-wrapper">
    <div class="auth-card animate-fade-in-up">

        <!-- Header -->
        <div class="auth-header">
            <div class="auth-icon"><i class="fas fa-user-plus"></i></div>
            <h2>Create Your Account</h2>
            <p>Join thousands of learners at SkillPro Institute</p>
        </div>

        <!-- Server-side errors -->
        <?php if (!empty($errors)): ?>
            <div class="alert alert-error" style="margin-bottom:20px;">
                <ul style="margin:0;padding-left:16px;">
                    <?php foreach ($errors as $err): ?>
                        <li><?= $err ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- Registration Form -->
        <form id="registerForm" method="POST" action="register.php" novalidate>
            <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">

            <!-- Full Name -->
            <div class="form-group">
                <label for="name"><i class="fas fa-user"></i> Full Name</label>
                <input type="text" id="name" name="name" class="form-control"
                       placeholder="John Doe"
                       value="<?= htmlspecialchars($old['name'] ?? '') ?>"
                       required autocomplete="name">
            </div>

            <!-- Email -->
            <div class="form-group">
                <label for="email"><i class="fas fa-envelope"></i> Email Address</label>
                <input type="email" id="email" name="email" class="form-control"
                       placeholder="you@example.com"
                       value="<?= htmlspecialchars($old['email'] ?? '') ?>"
                       required autocomplete="email">
            </div>

            <!-- Password -->
            <div class="form-group">
                <label for="password"><i class="fas fa-lock"></i> Password</label>
                <div style="position:relative;">
                    <input type="password" id="password" name="password" class="form-control"
                           placeholder="Minimum 8 characters"
                           required autocomplete="new-password"
                           style="padding-right:44px;">
                    <button type="button" data-toggle-password="password"
                            style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--gray-400);">
                        <i class="fas fa-eye-slash"></i>
                    </button>
                </div>
                <p class="form-hint">At least 8 characters, one uppercase letter, and one number.</p>
            </div>

            <!-- Confirm Password -->
            <div class="form-group">
                <label for="confirm_password"><i class="fas fa-lock"></i> Confirm Password</label>
                <div style="position:relative;">
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control"
                           placeholder="Re-enter your password"
                           required autocomplete="new-password"
                           style="padding-right:44px;">
                    <button type="button" data-toggle-password="confirm_password"
                            style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--gray-400);">
                        <i class="fas fa-eye-slash"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100" style="margin-top:4px;">
                <i class="fas fa-user-plus"></i> Create Account
            </button>
        </form>

        <div class="auth-divider">or</div>
        <p style="text-align:center;font-size:.9rem;color:var(--gray-500);">
            Already have an account?
            <a href="login.php" style="color:var(--primary);font-weight:600;">Log in here</a>
        </p>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
