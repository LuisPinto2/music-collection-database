<?php
/**
 * Form action handler for updating an existing album record.
 *
 * Responsibilities:
 * - Enforces user authentication via auth_check.php and establishes the DB connection.
 * - Accepts only HTTP POST submissions; redirects GET requests back to the catalog.
 * - Validates and sanitizes incoming album fields (mbid, title, isni, release_year, type)
 *   against schema constraints.
 * - Updates the target `album` row via a parameterized PDO UPDATE statement and
 *   redirects to /albums.php (or back to /edit_album.php on validation failure).
 */

require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mbid        = trim($_POST['mbid'] ?? '');
    $title       = trim($_POST['title'] ?? '');
    $isni        = trim($_POST['isni'] ?? '');
    $releaseYear = filter_input(INPUT_POST, 'release_year', FILTER_VALIDATE_INT);
    $type        = trim($_POST['type'] ?? '');

    // Must match ck_album_type in db/schema.sql
    $allowedTypes = ['Studio', 'Live', 'Compilation', 'EP'];

    if (
        $mbid === '' ||
        $title === '' ||
        $isni === '' ||
        $releaseYear === false ||
        $releaseYear === null ||
        !in_array($type, $allowedTypes, true)
    ) {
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