<?php
require_once 'config/db.php';

$stmt = $pdo->query("SELECT isni, name FROM artist ORDER BY name ASC");
$artists = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pageTitle = 'Music Collection - Add Album';

require 'includes/header.php';
require 'views/add_album_view.php';
require 'includes/footer.php';