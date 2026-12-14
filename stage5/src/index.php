<?php
/**
 * Application entry point and login/registration controller.
 *
 * Responsibilities:
 * - Resumes the session and redirects already authenticated users to /albums.php.
 * - Retrieves and clears flash error messages from $_SESSION['login_error'] and $_SESSION['register_error'].
 * - Prepares page variables and renders the login/registration view (views/login_view.php).
 *
 * Exposed variables (passed to views/login_view.php):
 * @var string|null $loginError    Error message from a failed login attempt, or null if none.
 * @var string|null $registerError Error message from a failed registration attempt, or null if none.
 * @var string      $activeTab     Active form mode ('login' or 'register').
 * @var string      $pageTitle     Title for the HTML document <title> tag.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['username'])) {
    header('Location: /albums.php');
    exit;
}

$loginError    = $_SESSION['login_error'] ?? null;
$registerError = $_SESSION['register_error'] ?? null;
unset($_SESSION['login_error'], $_SESSION['register_error']);

$activeTab = ($registerError !== null || ($_GET['mode'] ?? '') === 'register') ? 'register' : 'login';
$pageTitle = 'Music Collection - Authentication';

require 'views/login_view.php';