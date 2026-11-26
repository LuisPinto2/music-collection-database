<?php
/**
 * Authentication handler for user login form submissions.
 *
 * Responsibilities:
 * - Validates that the request is a POST submission with non-empty credentials.
 * - Queries the database for a matching user by email or username.
 * - Verifies credentials, regenerates the session ID to prevent session fixation,
 *   and stores the authenticated username in $_SESSION['username'].
 * - Sets a flash error message in $_SESSION['login_error'] and redirects back
 *   to /index.php on failure, or redirects to /albums.php on success.
 */

session_start();
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {            // Unable to access via URL
    $identifier = trim($_POST['identifier'] ?? '');
    $password   = $_POST['password'] ?? '';

    if ($identifier === '' || $password === '') {
        $_SESSION['login_error'] = 'Please fill in all fields.';
        header('Location: ../index.php');
        exit;
    }

    $stmt = $pdo->prepare("SELECT username, password 
                           FROM `user` 
                           WHERE email = :email 
                           OR username = :username 
                           LIMIT 1");       // Stop as soon as finds the 1st correspondant

    $stmt->execute([
        'email'    => $identifier,
        'username' => $identifier
    ]);
    
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && $password === $user['password']) {
        // Safety against Session Fixation: Creates a new session ID
        session_regenerate_id(true);

        $_SESSION['username'] = $user['username'];      // User is authenticated

        header('Location: ../albums.php');
        exit;
    }

    $_SESSION['login_error'] = 'Invalid credentials.';
    header('Location: ../index.php');
    exit;
}

header('Location: ../index.php');
exit;