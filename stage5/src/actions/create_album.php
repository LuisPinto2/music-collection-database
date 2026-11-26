<?php
require_once '../config/db.php';

function generateUuidV4(): string
{
    $block1 = bin2hex(random_bytes(4)); // 8 caracteres
    $block2 = bin2hex(random_bytes(2)); // 4 caracteres
    $block3 = '4' . substr(bin2hex(random_bytes(2)), 1); // '4' + 3 caracteres
    
    $variantChars = ['8', '9', 'a', 'b'];
    $variant = $variantChars[random_int(0, 3)];
    $block4 = $variant . substr(bin2hex(random_bytes(2)), 1); // variante + 3 caracteres
    
    $block5 = bin2hex(random_bytes(6)); // 12 caracteres

    return "{$block1}-{$block2}-{$block3}-{$block4}-{$block5}";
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