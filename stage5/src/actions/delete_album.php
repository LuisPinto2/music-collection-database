<?php
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['mbid'])) {
    $mbid = trim($_POST['mbid']);

    $stmt = $pdo->prepare("DELETE FROM album WHERE mbid = :mbid");
    $stmt->execute(['mbid' => $mbid]);
}

header('Location: ../albums.php');
exit;