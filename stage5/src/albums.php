<?php
// Connect to the db using db.php
require_once 'config/db.php';

// Query and saves in $artists
$stmt = $pdo->query("SELECT album.mbid, album.title, album.release_year, album.type, artist.name AS artist_name 
                     FROM album, artist
                     WHERE album.isni = artist.isni
                     ORDER BY album.release_year DESC");
$albums = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = 'Music Collection - Albums';

require 'includes/header.php';
require 'views/albums_views.php';
require 'includes/footer.php';