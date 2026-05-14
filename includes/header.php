<?php
/**
 * header.php — Komponen header bersama semua halaman
 *
 * Bertanggung jawab untuk:
 * - Mengirim HTTP security headers (anti-crawler, anti-sniff)
 * - Merender tag <head> HTML beserta meta tags
 * - Me-inject CSS secara inline via readfile() (agar tidak diblokir Anubis)
 * - Merender header situs (brand + tombol toggle tema)
 *
 * @package Dashboard
 */

// --- Security Headers ---
// Mencegah MIME sniffing dan clickjacking
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');

// Melarang semua crawler/indexer via HTTP header.
// X-Robots-Tag bekerja sebelum HTML dibaca — berlaku untuk semua response.
header('X-Robots-Tag: noindex, nofollow, noarchive, nosnippet, noimageindex');

// Nilai default jika halaman pemanggil tidak mendefinisikan $page_title
$page_title = $page_title ?? 'iamsochronically.online';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Dashboard Proyek RPL — iamsochronically.online">
    <!-- Meta robots: backup dari X-Robots-Tag di level HTML -->
    <meta name="robots" content="noindex, nofollow">
    <title><?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8') ?></title>

    <!-- Bootstrap CSS & Icons — CDN yang dipercaya Anubis -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Google Fonts: Inter — font utama aplikasi -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!--
        Deteksi tema — dijalankan SEBELUM paint agar tidak ada FOUC.
        Script ini sengaja inline dan ringkas, tidak bergantung library.
    -->
    <script>
    (function () {
        var html  = document.documentElement;
        var saved = localStorage.getItem('theme');
        // Prioritas: preferensi tersimpan → preferensi OS → default dark
        if (saved === 'light' || saved === 'dark') {
            html.setAttribute('data-theme', saved);
        } else if (window.matchMedia && window.matchMedia('(prefers-color-scheme: light)').matches) {
            html.setAttribute('data-theme', 'light');
        } else {
            html.setAttribute('data-theme', 'dark');
        }
    })();

    // Toggle tema — dipanggil oleh tombol di header
    function toggleTheme() {
        var html    = document.documentElement;
        var current = html.getAttribute('data-theme') || 'dark';
        var next    = current === 'dark' ? 'light' : 'dark';
        html.setAttribute('data-theme', next);
        localStorage.setItem('theme', next);
        var icon = document.getElementById('theme-icon');
        if (icon) icon.className = next === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-fill';
    }

    // Sinkronkan ikon setelah DOM selesai dimuat
    document.addEventListener('DOMContentLoaded', function () {
        var icon  = document.getElementById('theme-icon');
        var theme = document.documentElement.getAttribute('data-theme') || 'dark';
        if (icon) icon.className = theme === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-fill';
    });
    </script>

    <!--
        CSS INLINE via readfile() — KRITIS untuk kompatibilitas Anubis.
        Anubis proxy dapat memblokir request CSS eksternal yang tidak dikenal.
        Dengan readfile(), style.css disisipkan langsung ke dalam HTML —
        browser tidak perlu membuat request jaringan terpisah untuk CSS.
    -->
    <style>
<?php readfile(__DIR__ . '/../assets/css/style.css'); ?>
    </style>
</head>
<body>

<!-- ===== HEADER SITUS ===== -->
<header class="site-header">
    <div class="container d-flex align-items-center justify-content-between">

        <!-- Brand / nama domain -->
        <a href="index.php" class="brand" id="site-brand">
            <i class="bi bi-grid-3x3-gap-fill"></i>
            <span>iamsochronically<span style="color:var(--text-secondary)">.online</span></span>
        </a>

        <!-- Tombol toggle tema gelap/terang -->
        <button class="btn-theme-toggle" onclick="toggleTheme()"
                id="btn-theme-toggle" title="Ganti Tema" aria-label="Ganti tema">
            <i id="theme-icon" class="bi bi-sun-fill"></i>
        </button>

    </div>
</header>

<!-- Area konten utama — ditutup oleh footer.php -->
<main class="main-content">
