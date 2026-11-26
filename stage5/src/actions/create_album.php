<?php
require_once '../includes/auth_check.php';
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /albums.php');
    exit;
}

$title       = trim($_POST['title'] ?? '');
$releaseYear = filter_input(INPUT_POST, 'release_year', FILTER_VALIDATE_INT);
$type        = trim($_POST['type'] ?? '');
$isni        = trim($_POST['isni'] ?? '');

// Alinhado com ck_album_type da tua base de dados: ('studio', 'live', 'compilation', 'ep')
$allowedTypes = ['Studio', 'Live', 'Compilation', 'EP'];

if ($title === '' || !$releaseYear || !in_array($type, $allowedTypes, true) || $isni === '') {
    header('Location: /add_album.php?error=invalid_fields');
    exit;
}

$stmt = $pdo->prepare("
    INSERT INTO album (mbid, title, release_year, type, isni)
    VALUES (UUID(), :title, :release_year, :type, :isni)
");

$stmt->execute([
    'title'        => $title,
    'release_year' => $releaseYear,
    'type'         => $type,
    'isni'         => $isni
]);

header('Location: /albums.php');
exit;