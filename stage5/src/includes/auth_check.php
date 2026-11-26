<?php
/**
 * Authentication middleware for protected routes and actions.
 *
 * Responsibilities:
 * - Resumes the active PHP session if not already started.
 * - Verifies that an authenticated user exists in $_SESSION['username'].
 * - Redirects unauthenticated requests to the login page (/index.php).
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['username'])) {
    header('Location: /index.php');
    exit;
}