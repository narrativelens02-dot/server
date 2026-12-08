<?php
$pageTitle = $pageTitle ?? 'NovaWeb';
$activePage = $activePage ?? 'home';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <header class="site-header">
    <div class="container nav-wrap">
      <a href="index.php" class="brand">
        <span class="brand-dot" aria-hidden="true"></span>
        NovaWeb
      </a>

      <button class="nav-toggle" type="button" aria-label="Buka menu" aria-expanded="false" onclick="toggleNav(this)">
        &#9776;
      </button>

      <ul class="nav-links" id="navMenu">
        <li><a href="index.php" class="<?= $activePage === 'home' ? 'active' : '' ?>">Beranda</a></li>
        <li><a href="layanan.php" class="<?= $activePage === 'layanan' ? 'active' : '' ?>">Layanan</a></li>
        <li><a href="kontak.php" class="<?= $activePage === 'kontak' ? 'active' : '' ?>">Kontak</a></li>
      </ul>
    </div>
  </header>
  <main>
