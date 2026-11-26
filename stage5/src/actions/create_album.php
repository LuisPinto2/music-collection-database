<?php
require_once '../config/db.php';

function generateUuidV4(): string
{
    $data = random_bytes(16);
    $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
    $data[8] = chr(ord($data[8]) & 0x3f | 0x80);
    return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $isni = trim($_POST['isni'] ?? '');
    $releaseYear = filter_input(INPUT_POST, 'release_year', FILTER_VALIDATE_INT);
    $type = trim($_POST['type'] ?? '');

    $allowedTypes = ['Studio', 'Live', 'Compilation', 'EP', 'Single'];

    if ($title === '' || $isni === '' || $releaseYear === false || !in_array($type, $allowedTypes, true)) {
        header('Location: ../add_album.php');
        exit;
    }

    $mbid = generateUuidV4();

    $stmt = $pdo->prepare("INSERT INTO album (mbid, title, release_year, type, isni) 
                           VALUES (:mbid, :title, :release_year, :type, :isni)");
    $stmt->execute([
        'mbid'         => $mbid,
        'title'        => $title,
        'release_year' => $releaseYear,
        'type'         => $type,
        'isni'         => $isni
    ]);

    header('Location: ../albums.php');
    exit;
}

header('Location: ../add_album.php');
exit;