<?php
/**
 * SkillPro Institute - Authentication Helper
 * File: includes/auth.php
 * Description: Session management, login checks, and role-based
 *              access control helpers used across all pages.
 */

// Start a session if one is not already active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Check if a user is currently logged in.
 *
 * @return bool
 */
function isLoggedIn(): bool {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Require a user to be logged in. Redirects to login page if not.
 *
 * @param string $redirect  URL to redirect to after login (default login.php)
 */
function requireLogin(string $redirect = '../login.php'): void {
    if (!isLoggedIn()) {
        header("Location: $redirect");
        exit();
    }
}

/**
 * Require a specific user role. Redirects if the role doesn't match.
 *
 * @param string $role      Required role ('admin', 'instructor', 'student')
 * @param string $redirect  Redirect URL on failure
 */
function requireRole(string $role, string $redirect = '../login.php'): void {
    requireLogin($redirect);
    if ($_SESSION['user_role'] !== $role) {
        header("Location: $redirect");
        exit();
    }
}

/**
 * Get the current logged-in user's role.
 *
 * @return string|null
 */
function getUserRole(): ?string {
    return $_SESSION['user_role'] ?? null;
}

/**
 * Get the current logged-in user's ID.
 *
 * @return int|null
 */
function getUserId(): ?int {
    return $_SESSION['user_id'] ?? null;
}

/**
 * Get the current logged-in user's name.
 *
 * @return string
 */
function getUserName(): string {
    return $_SESSION['user_name'] ?? 'User';
}

/**
 * Redirect to the appropriate dashboard based on role.
 */
function redirectToDashboard(): void {
    $role = getUserRole();
    switch ($role) {
        case 'admin':
            header('Location: /skillpro-web-app/admin/index.php');
            break;
        case 'instructor':
            header('Location: /skillpro-web-app/instructor/index.php');
            break;
        case 'student':
        default:
            header('Location: /skillpro-web-app/student/index.php');
            break;
    }
    exit();
}
