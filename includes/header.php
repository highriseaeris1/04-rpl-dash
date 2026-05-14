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
$page_title = $page_title ?? 'this is a page title';
?>
<!DOCTYPE html>
<html lang="id" data-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="rpl project links">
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
    <!--
        Manajemen tema — tiga lapisan prioritas:
        1. Preferensi manual user (tersimpan di localStorage)
        2. Preferensi sistem OS (prefers-color-scheme) — real-time
        3. Fallback: dark mode

        Script dijalankan SEBELUM paint (FOUC prevention).
        Listener matchMedia aktif hanya jika tidak ada override manual.
    -->
    <script>
        // --- Helper: terapkan tema dan sinkronkan ikon tombol ---
        function applyTheme(theme) {
            document.documentElement.setAttribute('data-theme', theme);
            var icon = document.getElementById('theme-icon');
            if (icon) icon.className = theme === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-stars-fill';
        }

        // --- Deteksi awal (berjalan sebelum paint) ---
        (function () {
            var saved = localStorage.getItem('rpl-theme');
            if (saved === 'light' || saved === 'dark') {
                // Prioritas 1: preferensi yang disimpan user secara manual
                document.documentElement.setAttribute('data-theme', saved);
            } else if (window.matchMedia && window.matchMedia('(prefers-color-scheme: light)').matches) {
                // Prioritas 2: ikut preferensi sistem
                document.documentElement.setAttribute('data-theme', 'light');
            } else {
                // Prioritas 3: fallback dark
                document.documentElement.setAttribute('data-theme', 'dark');
            }
        })();

        // --- Listener perubahan tema sistem secara real-time ---
        // Hanya aktif jika user BELUM menyimpan preferensi manual.
        // Contoh: user ganti OS dari dark → light saat halaman terbuka.
        if (window.matchMedia) {
            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function (e) {
                // Jangan override jika user sudah pilih manual
                if (localStorage.getItem('rpl-theme')) return;
                applyTheme(e.matches ? 'dark' : 'light');
            });
        }

        // --- Tombol toggle manual ---
        // Klik → simpan pilihan ke localStorage → tidak lagi ikut sistem otomatis.
        // Klik dua kali kembali ke semula (dark→light→dark).
        function toggleTheme() {
            var current = document.documentElement.getAttribute('data-theme') || 'dark';
            var next = current === 'dark' ? 'light' : 'dark';
            localStorage.setItem('rpl-theme', next);
            applyTheme(next);
        }

        // --- Sinkronkan ikon setelah DOM siap ---
        document.addEventListener('DOMContentLoaded', function () {
            var theme = document.documentElement.getAttribute('data-theme') || 'dark';
            applyTheme(theme);
        });
    </script>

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

                    <!-- Tombol toggle tema gelap/terang -->
                    <button class="btn-theme-toggle" onclick="toggleTheme()" id="btn-theme-toggle" title="change theme"
                        aria-label="change teme">
                        <i id="theme-icon" class="bi bi-sun-fill"></i>
                    </button>

                </div>
                <!-- /card-header-row — konten dilanjutkan di template, ditutup di footer.php -->