<?php
/**
 * index.php - Halaman utama Dashboard Proyek RPL
 *
 * Alur kerja halaman ini:
 * 1. Load includes/header.php → kirim security headers, render <head> + buka glass card
 * 2. Definisikan data kartu (sprint + database admin) - status awal 'checking'
 * 3. Render templates/dashboard_template.php
 * 4. JS client-side fetch status tiap subdomain (bypass Cloudflare/Anubis)
 * 5. Load includes/footer.php → tutup glass card + layout, tampilkan copyright
 *
 * Mengapa status dicek di client-side (bukan PHP):
 * Subdomain dilindungi Cloudflare + Anubis. PHP server-side request
 * diperlakukan sebagai bot → diblokir → selalu 'offline' (false negative).
 * Browser user sudah memiliki Anubis cookie → fetch() lebih akurat.
 * Teknik: fetch() mode no-cors → server merespons = online, network error = offline.
 *
 * Tidak ada session/login - ini halaman publik.
 * Proteksi bot ditangani di .htaccess (403 + X-Robots-Tag).
 *
 * @package Dashboard
 */

// Judul tab browser
$page_title = 'rpl project links';

// 1. Load header: security headers + CSS inline + HTML <head> + site header
require_once __DIR__ . '/includes/header.php';

// 2. Tidak ada server-side status check - dilakukan client-side JS di template

// ---------------------------------------------------------------
// 3. DATA KARTU
// Status selalu 'checking' - JS di template akan memperbarui setelah halaman load.
//
// Kunci array:
//   url   - subdomain tanpa "https://" (juga dirender sebagai teks link)
//   label - badge kecil di pojok kanan atas kartu
//   icon  - nama class Bootstrap Icons (contoh: bi-1-circle-fill)
//   title - judul besar kartu
//   desc  - deskripsi singkat
//   status- selalu 'checking' - JS yang memperbarui DOM setelah fetch
// ---------------------------------------------------------------
$cards = [
    [
        'url' => 'rpl1.iamsochronically.online',
        'label' => 'sprint 1',
        'icon' => 'bi-1-circle-fill',
        'title' => 'V1',
        'desc' => 'auth user, manajemen data pegawai, pencatatan presensi harian.',
        'status' => '',
    ],
    [
        'url' => 'rpl2.iamsochronically.online',
        'label' => 'sprint 2',
        'icon' => 'bi-2-circle-fill',
        'title' => 'V2',
        'desc' => 'logbook kegiatan harian, pengajuan izin/cuti dengan validasi kepala desa',
        'status' => '',
    ],
    [
        'url' => 'rpl3.iamsochronically.online',
        'label' => 'sprint 3',
        'icon' => 'bi-3-circle-fill',
        'title' => 'V3',
        'desc' => 'laporan rekapitulasi bulanan, fitur lanjutan sistem kehadiran.',
        'status' => '',
    ],
];

// Data kartu database admin
$db_card = [
    'url' => 'rpl-db.iamsochronically.online',
    'label' => 'DB Management',
    'title' => 'database dashboard',
    'desc' => 'ADMIN ONLY. DO NOT TOUCH',
    'status' => '',
];

// 4. Status check dilakukan client-side - lihat script di dashboard_template.php

// 5. Render template - JS di dalam template akan fetch status tiap kartu
require_once __DIR__ . '/templates/dashboard_template.php';

// 6. Tutup halaman: tutup glass card + </main> + </body> + </html>
require_once __DIR__ . '/includes/footer.php';
