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

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /index.php');
    exit;
}

$identifier = trim($_POST['identifier'] ?? '');
$password   = $_POST['password'] ?? '';

if ($identifier === '' || $password === '') {
    $_SESSION['login_error'] = 'Please fill in all fields.';
    header('Location: /index.php');
    exit;
}

try {
    // Stops after getting one match
    $stmt = $pdo->prepare("
        SELECT username, password 
        FROM `user` 
        WHERE email = :email 
           OR username = :username 
        LIMIT 1
    ");

    $stmt->execute([
        'email'    => $identifier,
        'username' => $identifier
    ]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        // Creates a new session ID for safety against session fixation
        session_regenerate_id(true);

        // Saves username in the server session (used by auth_check)
        $_SESSION['username'] = $user['username'];

        header('Location: /albums.php');
        exit;
    }

    $_SESSION['login_error'] = 'Invalid credentials.';
    header('Location: /index.php');
    exit;
    
} catch (PDOException $e) {
    $_SESSION['login_error'] = 'An unexpected error occurred. Please try again.';
    header('Location: /index.php');
    exit;
}