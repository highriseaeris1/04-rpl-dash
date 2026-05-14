<?php
/**
 * header.php — Komponen header bersama semua halaman
 *
 * Bertanggung jawab untuk:
 * - Mengirim HTTP security headers (anti-crawler, anti-sniff)
 * - Merender tag <head> HTML beserta meta tags
 * - Me-inject CSS secara inline via readfile() (agar tidak diblokir Anubis)
 * - Membuka struktur .page-wrapper > .main-content > .main-card
 * - Merender baris header di dalam glass card (brand + toggle tema)
 *
 * Tidak menggunakan Bootstrap — murni vanilla CSS seperti iamsochronically.online
 *
 * @package Dashboard
 */

// --- Security Headers ---
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');
// Larang semua crawler/indexer via HTTP header (berlaku sebelum HTML dibaca)
header('X-Robots-Tag: noindex, nofollow, noarchive, nosnippet, noimageindex');

// Nilai default judul jika halaman tidak mendefinisikan $page_title
$page_title = $page_title ?? 'iamsochronically.online';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Dashboard Proyek RPL — iamsochronically.online">
    <!-- Backup robots directive di level HTML -->
    <meta name="robots" content="noindex, nofollow">
    <title><?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8') ?></title>

    <!-- Bootstrap Icons — satu-satunya CDN yang dimuat (ikon saja, bukan framework) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Google Fonts: Outfit — sama persis seperti iamsochronically.online -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!--
        CSS INLINE via readfile() — kritis untuk ketahanan Anubis.
        Anubis dapat memblokir request CSS eksternal yang tidak dikenal.
        readfile() menyisipkan style.css langsung ke dalam HTML.
    -->
    <style>
<?php readfile(__DIR__ . '/../assets/css/style.css'); ?>
    </style>
</head>
<body>

<div class="page-wrapper">
<main class="main-content">

<!-- ===== GLASS CARD UTAMA ===== -->
<div class="main-card">

    <!-- Baris header: brand di kiri, toggle tema di kanan -->
    <div class="card-header-row">

        <!-- Brand / nama domain -->
        <a href="index.php" class="brand" id="site-brand">
            <i class="bi bi-grid-3x3-gap-fill"></i>
            iamsochronically<span class="brand-dim">.online</span>
        </a>

        <!-- Tombol toggle tema (tidak aktif di Catppuccin — selalu dark) -->
        <!-- Tetap ada untuk konsistensi UX -->
        <button class="btn-theme-toggle" id="btn-theme-toggle"
                title="Dark mode only" aria-label="Tema">
            <i class="bi bi-moon-stars-fill"></i>
        </button>

    </div>
    <!-- /card-header-row — konten dilanjutkan di template, ditutup di footer.php -->
