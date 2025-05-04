<?php
if (session_status() === PHP_SESSION_NONE) session_start();

// Chargement des traductions
$lang = $_SESSION['lang'] ?? 'fr';
$t = require __DIR__ . "/../translations/$lang.php";
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($t['title']) ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>

<header>
  <div class="logo">
    <h1>🍽️ <?= htmlspecialchars($t['title']) ?> 🍽️</h1>
  </div>

  <nav>
    <ul>
      <li><a href="/index.php"><?= htmlspecialchars($t['nav']['home']) ?></a></li>
      <li><a href="/pages/recettes.php"><?= htmlspecialchars($t['nav']['recipes']) ?></a></li>
      <li><a href="/pages/ajouter_recette.php"><?= htmlspecialchars($t['nav']['add']) ?></a></li>
      <li><a href="/pages/contact.php"><?= htmlspecialchars($t['nav']['contact']) ?></a></li>

      <?php if (!empty($_SESSION['is_admin'])): ?>
        <li><a href="/pages/admin_recettes.php"><?= htmlspecialchars($t['nav']['admin']) ?></a></li>
        <li><a href="/pages/admin_messages.php"><?= htmlspecialchars($t['nav']['messages']) ?></a></li>
        <li><a href="/pages/logout.php"><?= htmlspecialchars($t['nav']['logout']) ?></a></li>
      <?php else: ?>
        <li><a href="/pages/login.php"><?= htmlspecialchars($t['nav']['login']) ?></a></li>
      <?php endif; ?>
    </ul>
  </nav>

  <div class="search">
    <form method="GET" action="/pages/recherche.php">
      <input
        type="text"
        name="q"
        placeholder="<?= htmlspecialchars($t['nav']['search']) ?>"
      >
      <button type="submit">🔍</button>
    </form>
  </div>

  <div class="lang-switch">
    <a href="/includes/switch_lang.php?lang=fr">🇫🇷</a> |
    <a href="/includes/switch_lang.php?lang=en">🇬🇧</a>
  </div>
</header>
