<?php
/** @var string $activePage 'beranda'|'petani'|'panen'|'kontak' */
$activePage = $activePage ?? '';
?><!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sistem Informasi Petani Kopi Giri Mekar</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Lexend:wght@500;600;700&family=Source+Sans+3:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="app"><h1>Sistem Informasi Petani Kopi Giri Mekar</h1></header>
<nav class="pills" aria-label="Navigasi utama">
  <a href="index.php" <?= $activePage === 'beranda' ? 'class="active" aria-current="page"' : '' ?>>Beranda</a>
  <a href="data-petani.php" <?= $activePage === 'petani' ? 'class="active" aria-current="page"' : '' ?>>Data Petani</a>
  <a href="data-panen.php" <?= $activePage === 'panen' ? 'class="active" aria-current="page"' : '' ?>>Data Panen</a>
  <a href="kontak.php" <?= $activePage === 'kontak' ? 'class="active" aria-current="page"' : '' ?>>Kontak</a>
</nav>
