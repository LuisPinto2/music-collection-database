<?php
/**
 * Main album catalog controller with dynamic filtering and (AJAX Asynchronous JavaScript and XML) search support.
 *
 * Responsibilities:
 * - Enforces authentication via auth_check.php and establishes the DB connection.
 * - Sanitizes and validates optional GET filter parameters (search, artist, type, year).
 * - Dynamically builds a parameterized SQL query joining `album` and `artist` by collecting
 *   active filter clauses into a `$conditions` array and joining them with `AND` via `implode()`
 *   to form the `WHERE` clause.
 * - Returns a JSON payload if requested asynchronously (?ajax=1), or renders the
 *   standard HTML catalog view (views/albums_views.php).
 *
 * Exposed variables (passed to views/albums_views.php and includes/header.php):
 * @var array  $albums    List of matching albums (mbid, title, release_year, type, artist_name).
 * @var string $search    Current title search filter value.
 * @var string $artist    Current artist name filter value.
 * @var string $type      Current album type filter value.
 * @var int|false|null $year Validated release year filter, or null/false if unset/invalid.
 * @var string $pageTitle Title for the HTML document <title> tag.
 */

require_once 'includes/auth_check.php';     // Requires that user is logged
require_once 'config/db.php';

$search = trim($_GET['search'] ?? '');
$artist = trim($_GET['artist'] ?? '');
$type   = trim($_GET['type'] ?? '');
$year   = filter_input(INPUT_GET, 'year', FILTER_VALIDATE_INT);         // Verifies if is int

$conditions = ["album.isni = artist.isni"];             // Join between album and artist
$params     = [];

if ($search !== '') {
    $conditions[] = "(album.title LIKE :search_start 
                      OR album.title LIKE :search_word)";
    $params['search_start'] = $search . '%';                // Titles that start with search_start
    $params['search_word']  = '% ' . $search . '%';         // Titles that have 'search_word' in them
}

if ($artist !== '') {
    $conditions[] = "(artist.name LIKE :artist_start
                      OR artist.name LIKE :artist_word)";
    $params['artist_start'] = $artist . '%';
    $params['artist_word']  = '% ' . $artist . '%';
}

$allowedTypes = ['Studio', 'Live', 'Compilation', 'EP', 'Single'];
if ($type !== '' && in_array($type, $allowedTypes, true)) {
    $conditions[] = "LOWER(album.type) = LOWER(:type)";
    $params['type'] = $type;
}

if ($year !== false && $year !== null) {
    $conditions[] = "album.release_year = :year";
    $params['year'] = $year;
}

// Implode joins all conditions with AND
$sql = "SELECT album.mbid, album.title, album.release_year, album.type, artist.name AS artist_name 
        FROM album, artist
        WHERE " . implode(" AND ", $conditions) . "
        ORDER BY album.release_year DESC, album.title ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$albums = $stmt->fetchAll(PDO::FETCH_ASSOC);            // Returns ALL lines that match

if (isset($_GET['ajax']) && $_GET['ajax'] === '1') {
    header('Content-Type: application/json; charset=utf-8'); // Instead of loading the page, replies with a simple json
    echo json_encode($albums);          // Writes in the HTML body
    exit;
}

$pageTitle = 'Music Collection - Albums';

require 'includes/header.php';
require 'views/albums_views.php';
require 'includes/footer.php';