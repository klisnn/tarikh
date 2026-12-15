<?php
if (!function_exists('e')) {
  function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
}
if (!isset($pageTitle)) $pageTitle = 'Тарих мұражайы';
$base = (strpos($_SERVER['PHP_SELF'], '/pages/') !== false) ? '../' : '';
$current = basename($_SERVER['PHP_SELF']);
?>
<!doctype html><html lang="kk"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($pageTitle) ?> | TARІKH</title><link rel="stylesheet" href="<?= $base ?>assets/css/style.css"></head><body>
<div class="topline">✦ ҰЛЫ ДАЛА ШЕЖІРЕСІ <span>ТАРИХИ-АҒАРТУ ПЛАТФОРМАСЫ</span></div>
<header class="site-header"><a class="brand" href="<?= $base ?>index.php"><span class="brand-mark">T</span><span>TARІKH<small>ҰЛЫ ДАЛА ШЕЖІРЕСІ</small></span></a>
<button class="menu-toggle" aria-label="Мәзірді ашу">☰</button><nav class="nav">
<a href="<?= $base ?>index.php">Басты бет</a><a href="<?= $base ?>pages/khans.php">Хандар</a><a href="<?= $base ?>pages/tribes.php">Рулар</a><a href="<?= $base ?>pages/battles.php">Соғыстар</a><a href="<?= $base ?>pages/figures.php">Тұлғалар</a><a href="<?= $base ?>pages/historical-map.php">Тарихи карта</a><a href="<?= $base ?>pages/gallery.php">Галерея</a><a href="<?= $base ?>pages/videos.php">Видео</a><a href="<?= $base ?>pages/about.php">Жоба туралы</a></nav>
<div class="header-tools"><a class="search-link" href="<?= $base ?>pages/search.php" title="Іздеу">⌕ <span>Іздеу</span></a></div></header>
<main>