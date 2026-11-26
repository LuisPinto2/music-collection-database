<?php
/**
 * Database connection configuration and initialization using PDO.
 *
 * Responsibilities:
 * - Establishes a connection to the MariaDB database with full UTF-8 support (utf8mb4).
 * - Configures PDO error handling to throw exceptions on SQL or constraint errors.
 *
 * Exposed variables:
 * @var PDO $pdo Active database connection instance.
 */

$host = 'db';
$dbname = 'music_collection';
$user = 'root';
$pass = 'rootpassword';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);              // PDO throws visible exception
} catch (PDOException $e) {
    die("Connection Error: " . $e->getMessage());                               // Se não há DB interrompe a execução do php
}