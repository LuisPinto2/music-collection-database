<?php
/**
 * Form action handler for creating a new album record.
 *
 * Responsibilities:
 * - Enforces user authentication via auth_check.php and establishes the DB connection.
 * - Accepts only HTTP POST submissions; redirects non-POST requests to /albums.php.
 * - Sanitizes and validates incoming album fields (title, release_year, type, isni)
 *   against schema constraints.
 * - Inserts the new `album` row with a database-generated UUID() primary key and
 *   redirects to /albums.php (or back to /add_album.php with an error flag on failure).
 */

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

$allowedTypes = ['Studio', 'Live', 'Compilation', 'EP'];

if ($title === '' || !$releaseYear || !in_array($type, $allowedTypes, true) || $isni === '') {
    header('Location: /add_album.php?error=invalid_fields');
    exit;
}

try {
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
} catch (PDOException $e) {
    header('Location: /add_album.php?error=db_error');
    exit;
}