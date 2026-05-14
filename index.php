<?php
/**
 * index.php — Halaman utama Dashboard Proyek RPL
 *
 * Alur kerja halaman ini:
 * 1. Load includes/header.php → kirim security headers, render <head> + header situs
 * 2. Load controllers/StatusController.php → sediakan fungsi checkStatus()
 * 3. Definisikan data kartu (sprint + database admin)
 * 4. Jalankan checkStatus() untuk setiap subdomain
 * 5. Render templates/dashboard_template.php dengan data yang sudah lengkap
 * 6. Load includes/footer.php → tutup </main>, tampilkan footer, load Bootstrap JS
 *
 * Tidak ada session/login — ini halaman publik.
 * Proteksi bot ditangani di .htaccess (403 + X-Robots-Tag).
 *
 * @package Dashboard
 */

// Judul tab browser
$page_title = 'RPL Dashboard — iamsochronically.online';

// 1. Load header: security headers + CSS inline + HTML <head> + site header
require_once __DIR__ . '/includes/header.php';

// 2. Load controller status subdomain
require_once __DIR__ . '/controllers/StatusController.php';

// ---------------------------------------------------------------
// 3. DATA KARTU SPRINT
// Tambah atau kurangi elemen array ini untuk menambah/hapus kartu.
//
// Kunci array:
//   url   — subdomain tanpa "https://" (dipakai juga sebagai teks link)
//   label — teks badge kecil di pojok kanan atas kartu
//   icon  — nama class Bootstrap Icons tanpa prefix "bi " (misal: bi-1-circle-fill)
//   title — judul besar kartu
//   desc  — deskripsi singkat fitur sprint
//   status— diisi otomatis oleh checkStatus() di langkah 4
// ---------------------------------------------------------------
$cards = [
    [
        'url'    => 'rpl1.iamsochronically.online',
        'label'  => 'Sprint 1',
        'icon'   => 'bi-1-circle-fill',
        'title'  => 'Sprint 1',
        'desc'   => 'Autentikasi pengguna, manajemen data pegawai, dan pencatatan presensi harian.',
        'status' => '',
    ],
    [
        'url'    => 'rpl2.iamsochronically.online',
        'label'  => 'Sprint 2',
        'icon'   => 'bi-2-circle-fill',
        'title'  => 'Sprint 2',
        'desc'   => 'Logbook kegiatan harian dan pengajuan izin/cuti dengan validasi Kepala Desa.',
        'status' => '',
    ],
    [
        'url'    => 'rpl3.iamsochronically.online',
        'label'  => 'Sprint 3',
        'icon'   => 'bi-3-circle-fill',
        'title'  => 'Sprint 3',
        'desc'   => 'Laporan rekapitulasi bulanan dan fitur lanjutan sistem kehadiran.',
        'status' => '',
    ],
];

// Data kartu database admin
$db_card = [
    'url'    => 'rpl-db.iamsochronically.online',
    'label'  => 'Database',
    'title'  => 'Database Admin',
    'desc'   => 'Antarmuka administrasi database MySQL — catatan_kehadiran.',
    'status' => '',
];

// ---------------------------------------------------------------
// 4. CEK STATUS SETIAP SUBDOMAIN
// checkStatus() mengirim HEAD request dengan timeout 3 detik.
// Loop menggunakan referensi (&$card) agar nilai 'status' tersimpan.
// ---------------------------------------------------------------
foreach ($cards as &$card) {
    $card['status'] = checkStatus('https://' . $card['url']);
}
unset($card); // Hapus referensi agar tidak bocor ke scope berikutnya

// Cek status database admin
$db_card['status'] = checkStatus('https://' . $db_card['url']);

// ---------------------------------------------------------------
// 5. RENDER TEMPLATE
// $cards dan $db_card sudah lengkap — render tampilan
// ---------------------------------------------------------------
require_once __DIR__ . '/templates/dashboard_template.php';

// 6. Tutup halaman: </main> + <footer> + Bootstrap JS + </body> + </html>
require_once __DIR__ . '/includes/footer.php';
