<?php
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mbid        = trim($_POST['mbid'] ?? '');
    $title       = trim($_POST['title'] ?? '');
    $isni        = trim($_POST['isni'] ?? '');
    $releaseYear = filter_input(INPUT_POST, 'release_year', FILTER_VALIDATE_INT);
    $type        = trim($_POST['type'] ?? '');

    $allowedTypes = ['Studio', 'Live', 'Compilation', 'EP', 'Single'];

    if ($mbid === '' || $title === '' || $isni === '' || $releaseYear === false || !in_array($type, $allowedTypes, true)) {
        header('Location: ../edit_album.php?mbid=' . urlencode($mbid));
        exit;
    }

    $stmt = $pdo->prepare("UPDATE album 
                           SET title = :title, 
                               release_year = :release_year, 
                               type = :type, 
                               isni = :isni 
                           WHERE mbid = :mbid");
    $stmt->execute([
        'title'        => $title,
        'release_year' => $releaseYear,
        'type'         => $type,
        'isni'         => $isni,
        'mbid'         => $mbid
    ]);

    header('Location: ../albums.php');
    exit;
}

header('Location: ../albums.php');
exit;