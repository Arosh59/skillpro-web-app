<?php
/**
 * SkillPro Institute - Logout
 * File: logout.php
 * Description: Destroys the user session and redirects to the home page.
 */

session_start();

// Unset all session variables
$_SESSION = [];

// Destroy the session cookie
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

// Destroy the session
session_destroy();

// Redirect to login page with a goodbye message
// We use a new session just to store the flash message
session_start();
$_SESSION['flash'] = ['type' => 'success', 'message' => 'You have been successfully logged out. See you soon!'];

header('Location: /skillpro-web-app/login.php');
exit();
