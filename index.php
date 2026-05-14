<?php
/**
 * index.php - Halaman utama Dashboard Proyek RPL
 *
 * Alur kerja halaman ini:
 * 1. Load StatusController - fungsi checkStatus() untuk cek subdomain
 * 2. Load includes/header.php - kirim security headers, render <head> + buka glass card
 * 3. Definisikan data kartu (sprint + database admin)
 * 4. Cek status tiap subdomain via TLS socket (server-side)
 * 5. Render templates/dashboard_template.php
 * 6. Load includes/footer.php - tutup glass card + layout, tampilkan copyright
 *
 * Mengapa status dicek server-side via TLS socket?
 * Subdomain dilindungi Cloudflare + Anubis yang memblokir request HTTP
 * (baik dari PHP maupun browser fetch()). Solusi: fsockopen() dengan
 * ssl:// melakukan TLS handshake saja, TANPA mengirim request HTTP.
 * TLS handshake terjadi di layer 4-5, sedangkan Anubis di layer 7 -
 * sehingga tidak bisa diblokir.
 *
 * Tidak ada session/login - ini halaman publik.
 * Proteksi bot ditangani di .htaccess (403 + X-Robots-Tag).
 *
 * @package Dashboard
 */

// 1. Load controller status - cek konektivitas TLS ke subdomain
require_once __DIR__ . '/controllers/StatusController.php';

// Judul tab browser
$page_title = 'rpl project links';

// 2. Load header: security headers + CSS inline + HTML <head> + site header
require_once __DIR__ . '/includes/header.php';

// ---------------------------------------------------------------
// 3. DATA KARTU
// Status diisi oleh checkStatus() dari StatusController.php.
// checkStatus() menggunakan fsockopen('ssl://...') yang hanya melakukan
// TLS handshake - tidak mengirim HTTP request - kebal terhadap Anubis.
//
// Kunci array:
//   url    - subdomain tanpa "https://" (juga dirender sebagai teks link)
//   label  - badge kecil di pojok kanan atas kartu
//   icon   - nama class Bootstrap Icons (contoh: bi-1-circle-fill)
//   title  - judul besar kartu
//   desc   - deskripsi singkat
//   status - 'online' atau 'offline' (dari checkStatus)
// ---------------------------------------------------------------
$cards = [
    [
        'url'    => 'rpl1.iamsochronically.online',
        'label'  => 'sprint 1',
        'icon'   => 'bi-1-circle-fill',
        'title'  => 'V1',
        'desc'   => 'auth user, manajemen data pegawai, pencatatan presensi harian.',
        'status' => checkStatus('rpl1.iamsochronically.online'),
    ],
    [
        'url'    => 'rpl2.iamsochronically.online',
        'label'  => 'sprint 2',
        'icon'   => 'bi-2-circle-fill',
        'title'  => 'V2',
        'desc'   => 'logbook kegiatan harian, pengajuan izin/cuti dengan validasi kepala desa',
        'status' => checkStatus('rpl2.iamsochronically.online'),
    ],
    [
        'url'    => 'rpl3.iamsochronically.online',
        'label'  => 'sprint 3',
        'icon'   => 'bi-3-circle-fill',
        'title'  => 'V3',
        'desc'   => 'laporan rekapitulasi bulanan, fitur lanjutan sistem kehadiran.',
        'status' => checkStatus('rpl3.iamsochronically.online'),
    ],
];

// Data kartu database admin
$db_card = [
    'url'    => 'rpl-db.iamsochronically.online',
    'label'  => 'DB Management',
    'title'  => 'database dashboard',
    'desc'   => 'ADMIN ONLY. DO NOT TOUCH',
    'status' => checkStatus('rpl-db.iamsochronically.online'),
];

// 4. Render template - status sudah terisi dari PHP
require_once __DIR__ . '/templates/dashboard_template.php';

// 5. Tutup halaman: tutup glass card + </main> + </body> + </html>
require_once __DIR__ . '/includes/footer.php';
