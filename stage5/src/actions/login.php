<?php
session_start();
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = trim($_POST['identifier'] ?? '');
    $password   = $_POST['password'] ?? '';

    if ($identifier === '' || $password === '') {
        $_SESSION['login_error'] = 'Please fill in all fields.';
        header('Location: ../index.php');
        exit;
    }

    $stmt = $pdo->prepare("SELECT username, password FROM `user` WHERE email = :email OR username = :username LIMIT 1");
    $stmt->execute([
        'email'    => $identifier,
        'username' => $identifier
    ]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && $password === $user['password']) {
        session_regenerate_id(true);
        $_SESSION['username'] = $user['username'];

        header('Location: ../albums.php');
        exit;
    }

    $_SESSION['login_error'] = 'Invalid credentials.';
    header('Location: ../index.php');
    exit;
}

header('Location: ../index.php');
exit;