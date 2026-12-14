<?php
/**
 * Registration handler for new user account submissions.
 *
 * Responsibilities:
 * - Validates that the request is a POST submission with valid field constraints.
 * - Checks whether the requested username or email is already registered.
 * - Hashes the password using password_hash() (PASSWORD_DEFAULT) and inserts the user.
 * - Regenerates the session ID, authenticates the new user in $_SESSION['username'],
 *   and redirects to /albums.php on success, or back to /index.php?mode=register on failure.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /index.php');
    exit;
}

$username        = trim($_POST['username'] ?? '');
$email           = trim($_POST['email'] ?? '');
$birthdate       = trim($_POST['birthdate'] ?? '');
$password        = $_POST['password'] ?? '';
$confirmPassword = $_POST['confirm_password'] ?? '';

if ($username === '' || $email === '' || $birthdate === '' || $password === '' || $confirmPassword === '') {
    $_SESSION['register_error'] = 'Please fill in all fields.';
    header('Location: /index.php?mode=register');
    exit;
}

if (mb_strlen($username) > 30) {
    $_SESSION['register_error'] = 'Username must be at most 30 characters.';
    header('Location: /index.php?mode=register');
    exit;
}

if (mb_strlen($email) > 50 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['register_error'] = 'Please enter a valid email address (max 50 characters).';
    header('Location: /index.php?mode=register');
    exit;
}

$parsedDate = DateTime::createFromFormat('Y-m-d', $birthdate);
if (!$parsedDate || $parsedDate->format('Y-m-d') !== $birthdate || $birthdate > date('Y-m-d')) {
    $_SESSION['register_error'] = 'Please enter a valid birthdate.';
    header('Location: /index.php?mode=register');
    exit;
}

if (strlen($password) < 5) {
    $_SESSION['register_error'] = 'Password must be at least 5 characters long.';
    header('Location: /index.php?mode=register');
    exit;
}

if ($password !== $confirmPassword) {
    $_SESSION['register_error'] = 'Passwords do not match.';
    header('Location: /index.php?mode=register');
    exit;
}

try {
    // Check for existing username or email before inserting
    $checkStmt = $pdo->prepare("
        SELECT username, email 
        FROM `user` 
        WHERE username = :username 
           OR email = :email 
        LIMIT 1
    ");
    
    $checkStmt->execute([
        'username' => $username,
        'email'    => $email,
    ]);

    $existingUser = $checkStmt->fetch(PDO::FETCH_ASSOC);
    if ($existingUser) {
        $_SESSION['register_error'] = ($existingUser['username'] === $username)
            ? 'That username is already taken.'
            : 'That email is already registered.';
        header('Location: /index.php?mode=register');
        exit;
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $insertStmt = $pdo->prepare("
        INSERT INTO `user` (username, email, password, birthdate)
        VALUES (:username, :email, :password, :birthdate)
    ");
    $insertStmt->execute([
        'username'  => $username,
        'email'     => $email,
        'password'  => $hashedPassword,
        'birthdate' => $birthdate,
    ]);

    // Auto-login immediately after registration with session fixation protection
    session_regenerate_id(true);
    $_SESSION['username'] = $username;

    header('Location: /albums.php');
    exit;
} catch (PDOException $e) {
    $_SESSION['register_error'] = 'An unexpected error occurred. Please try again.';
    header('Location: /index.php?mode=register');
    exit;
}