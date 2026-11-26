<?php
/**
 * Application entry point and login controller.
 *
 * Responsibilities:
 * - Resumes the session and redirects already authenticated users to /albums.php.
 * - Retrieves and clears any flash authentication error message from $_SESSION['login_error'].
 * - Prepares page variables and renders the login/registration view (views/login_view.php).
 *
 * Exposed variables (passed to views/login_view.php):
 * @var string|null $error     Error message from a failed login attempt, or null if none.
 * @var string      $pageTitle Title for the HTML document <title> tag.
 */

session_start();

// If user is logged in, redirects to albums.php
if (isset($_SESSION['username'])) {
    header('Location: albums.php');
    exit;
}

$error = $_SESSION['login_error'] ?? null;      // Copies the error message to $error (or null if theres no error)
unset($_SESSION['login_error']);                // Deletes session message

$pageTitle = 'Music Collection - Login';
require 'views/login_view.php';