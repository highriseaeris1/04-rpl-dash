<?php
/**
 * StatusController.php - Logika pengecekan status subdomain
 *
 * Menyediakan fungsi checkStatus() yang memeriksa apakah
 * sebuah URL bisa diakses (respons HTTP diterima) dalam 3 detik.
 *
 * Cara kerja:
 * 1. Kirim HEAD request ke URL target menggunakan stream_context.
 * 2. Jika respons diterima dalam 3 detik → 'online'.
 * 3. Jika gagal / timeout → 'offline'.
 *
 * Mengapa HEAD dan bukan GET?
 * HEAD tidak mendownload body response - lebih ringan dan cepat,
 * hanya untuk memverifikasi apakah server merespons.
 *
 * @package Dashboard
 */

/**
 * Cek apakah sebuah URL bisa diakses.
 *
 * @param  string $url URL subdomain yang akan diperiksa (sertakan https://)
 * @return string 'online' | 'offline'
 */
function checkStatus(string $url): string
{
    // Buat context HTTP: HEAD request, timeout 3 detik, tidak ikuti redirect
    $context = stream_context_create([
        'http' => [
            'method'          => 'HEAD',
            'timeout'         => 3,
            'follow_location' => 0,
            // User-agent netral agar tidak diperlakukan istimewa oleh server target
            'header'          => "User-Agent: RPL-Dashboard/1.0\r\n",
        ],
        'ssl' => [
            // Nonaktifkan verifikasi sertifikat untuk lingkungan pengembangan lokal
            'verify_peer'      => false,
            'verify_peer_name' => false,
        ],
    ]);

    // Suppress error - kegagalan koneksi adalah kondisi normal (server offline)
    $result = @file_get_contents($url, false, $context);

    // Jika ada respons (apapun) → online; jika false → offline
    return ($result !== false) ? 'online' : 'offline';
}
