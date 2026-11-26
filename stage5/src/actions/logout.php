<?php
/**
 * Session termination handler for user logout.
 *
 * Responsibilities:
 * - Resumes the active session and clears all session variables from memory.
 * - Destroys the session storage on the server.
 * - Redirects the user back to the login page (/index.php).
 */

session_start();
$_SESSION = [];             // Empties all variables
session_destroy();

header('Location: ../index.php');
exit;