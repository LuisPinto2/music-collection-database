<?php
require_once 'config/db.php';

$mbid = trim($_GET['mbid'] ?? '');

if ($mbid === '') {
    header('Location: albums.php');
    exit;
}

// Buscar os dados atuais do álbum
$stmt = $pdo->prepare("SELECT mbid, title, release_year, type, isni 
                       FROM album 
                       WHERE mbid = :mbid");
$stmt->execute(['mbid' => $mbid]);
$album = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$album) {
    header('Location: albums.php');
    exit;
}

// Buscar todos os artistas para o dropdown
$stmtArtists = $pdo->query("SELECT isni, name 
                            FROM artist 
                            ORDER BY name ASC");
$artists = $stmtArtists->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = 'Music Collection - Edit Album';

require 'includes/header.php';
require 'views/edit_album_view.php';
require 'includes/footer.php';