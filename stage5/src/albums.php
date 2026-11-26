<?php
require_once 'includes/auth_check.php';
require_once 'config/db.php';

$search = trim($_GET['search'] ?? '');
$artist = trim($_GET['artist'] ?? '');
$type   = trim($_GET['type'] ?? '');
$year   = filter_input(INPUT_GET, 'year', FILTER_VALIDATE_INT);

$conditions = ["album.isni = artist.isni"];
$params     = [];

if ($search !== '') {
    $conditions[] = "(album.title LIKE :search_start OR album.title LIKE :search_word)";
    $params['search_start'] = $search . '%';
    $params['search_word']  = '% ' . $search . '%';
}

if ($artist !== '') {
    $conditions[] = "(artist.name LIKE :artist_start OR artist.name LIKE :artist_word)";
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

$sql = "SELECT album.mbid, album.title, album.release_year, album.type, artist.name AS artist_name 
        FROM album, artist
        WHERE " . implode(" AND ", $conditions) . "
        ORDER BY album.release_year DESC, album.title ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$albums = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (isset($_GET['ajax']) && $_GET['ajax'] === '1') {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($albums);
    exit;
}

$pageTitle = 'Music Collection - Albums';

require 'includes/header.php';
require 'views/albums_views.php';
require 'includes/footer.php';