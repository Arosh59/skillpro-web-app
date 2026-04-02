<?php
/**
 * SkillPro Institute - General Utility Functions
 * File: includes/functions.php
 * Description: Reusable helper functions for sanitization, validation,
 *              flash messages, and common database queries.
 */

/**
 * Sanitize user input to prevent XSS attacks.
 *
 * @param  string $data  Raw input string
 * @return string        Sanitized string
 */
function sanitize(string $data): string {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

/**
 * Validate an email address format.
 *
 * @param  string $email
 * @return bool
 */
function isValidEmail(string $email): bool {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Store a flash message in the session to be shown once on next page load.
 *
 * @param string $type     Message type: 'success', 'error', 'warning', 'info'
 * @param string $message  The message text
 */
function setFlash(string $type, string $message): void {
    if (session_status() === PHP_SESSION_NONE) session_start();
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/**
 * Retrieve and clear the stored flash message.
 *
 * @return array|null  Associative array ['type'=>..., 'message'=>...] or null
 */
function getFlash(): ?array {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Render a Bootstrap-style alert for a flash message (if one exists).
 */
function displayFlash(): void {
    $flash = getFlash();
    if ($flash) {
        $type = htmlspecialchars($flash['type']);
        $msg  = htmlspecialchars($flash['message']);
        echo "<div class=\"alert alert-{$type}\">{$msg}</div>";
    }
}

/**
 * Redirect to a given URL.
 *
 * @param string $url  Target URL
 */
function redirect(string $url): void {
    header("Location: $url");
    exit();
}

/**
 * Hash a plaintext password using bcrypt.
 *
 * @param  string $password
 * @return string  Bcrypt hash
 */
function hashPassword(string $password): string {
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
}

/**
 * Verify a plaintext password against a bcrypt hash.
 *
 * @param  string $password  Plaintext password
 * @param  string $hash      Stored bcrypt hash
 * @return bool
 */
function verifyPassword(string $password, string $hash): bool {
    return password_verify($password, $hash);
}

/**
 * Fetch all rows from a PDO statement result.
 *
 * @param  PDO    $pdo    PDO connection
 * @param  string $sql    SQL query
 * @param  array  $params Bound parameters
 * @return array
 */
function fetchAll(PDO $pdo, string $sql, array $params = []): array {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/**
 * Fetch a single row from a PDO statement result.
 *
 * @param  PDO    $pdo
 * @param  string $sql
 * @param  array  $params
 * @return array|null
 */
function fetchOne(PDO $pdo, string $sql, array $params = []): ?array {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $row = $stmt->fetch();
    return $row ?: null;
}

/**
 * Execute an INSERT / UPDATE / DELETE statement.
 *
 * @param  PDO    $pdo
 * @param  string $sql
 * @param  array  $params
 * @return bool
 */
function execute(PDO $pdo, string $sql, array $params = []): bool {
    $stmt = $pdo->prepare($sql);
    return $stmt->execute($params);
}

/**
 * Format a fee value as currency (e.g. Rs. 25,000.00).
 *
 * @param  float  $amount
 * @return string
 */
function formatFee(float $amount): string {
    return 'Rs. ' . number_format($amount, 2);
}

/**
 * Truncate a string to a given length, appending '...' if truncated.
 *
 * @param  string $text
 * @param  int    $length
 * @return string
 */
function truncate(string $text, int $length = 100): string {
    return strlen($text) > $length ? substr($text, 0, $length) . '...' : $text;
}

/**
 * Generate a CSRF token and store it in the session.
 *
 * @return string  CSRF token
 */
function generateCsrfToken(): string {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Validate an incoming CSRF token against the stored one.
 *
 * @param  string $token  Token from the submitted form
 * @return bool
 */
function validateCsrfToken(string $token): bool {
    if (session_status() === PHP_SESSION_NONE) session_start();
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
