<?php
/**
 * Shared HTML document head and top navigation bar.
 *
 * Expected variables:
 * @var string $pageTitle Optional title for the <title> tag (defaults to 'Music Collection').
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($pageTitle ?? 'Music Collection') ?></title>
    <link rel="stylesheet" href="/assets/css/main.css">
</head>
<body>

    <nav style="justify-content: space-between; align-items: center;">
        <div style="display: flex; gap: 20px;">
            <a href="/albums.php">Albums</a>
        </div>
        <?php if (isset($_SESSION['username'])): ?>
            <div style="display: flex; align-items: center; gap: 14px;">
                <span style="color: var(--text-secondary); font-size: 0.85rem;">
                    <?= htmlspecialchars($_SESSION['username']) ?>
                </span>
                <a href="/actions/logout.php" class="btn btn-delete" style="margin: 0;">Logout</a>
            </div>
        <?php endif; ?>
    </nav>