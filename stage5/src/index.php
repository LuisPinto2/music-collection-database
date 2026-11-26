<?php
session_start();

if (isset($_SESSION['username'])) {
    header('Location: albums.php');
    exit;
}

$error = $_SESSION['login_error'] ?? null;
unset($_SESSION['login_error']);

$pageTitle = 'Music Collection - Login';
require 'views/login_view.php';