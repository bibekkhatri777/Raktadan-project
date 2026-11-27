<?php
// Expects $page_title to be set by the including page.
if (!isset($page_title)) { $page_title = 'Nepal Raktadaan'; }
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($page_title) ?> · Nepal Raktadaan</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Yatra+One&family=Hind:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= isset($base) ? $base : '' ?>css/style.css">
</head>
<body>
<header class="site-header">
    <div class="bar">
        <a href="<?= isset($base) ? $base : '' ?>index.php" class="brand">
            <span class="drop"></span>
            <span>Nepal Raktadaan
                <small>Blood Donation Network</small>
            </span>
        </a>
        <nav class="main-nav">
            <a href="<?= isset($base) ? $base : '' ?>index.php">Find blood</a>
            <a href="<?= isset($base) ? $base : '' ?>donate.php">Become a donor</a>
            <a href="<?= isset($base) ? $base : '' ?>verify_certificate.php">Verify certificate</a>
            <a href="<?= isset($base) ? $base : '' ?>admin/login.php" class="nav-cta">Admin</a>
        </nav>
    </div>
    <div class="pennant-strip"></div>
</header>
