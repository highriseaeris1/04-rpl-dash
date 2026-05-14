<?php
/**
 * StatusController.php - Logika pengecekan status subdomain
 *
 * Menyediakan fungsi checkStatus() yang memeriksa apakah
 * sebuah subdomain bisa dijangkau di level TLS/TCP.
 *
 * Mengapa TLS socket, bukan HTTP request?
 * Subdomain dilindungi Cloudflare + Anubis. Request HTTP apapun
 * (baik dari PHP maupun browser JS fetch) diperlakukan sebagai
 * bot dan diblokir - selalu mengembalikan 'offline' (false negative).
 *
 * Solusi: fsockopen() dengan ssl:// melakukan TLS handshake saja,
 * TANPA mengirim request HTTP. Cloudflare/Anubis beroperasi di
 * layer HTTP (layer 7), sedangkan TLS handshake terjadi di layer 4-5.
 * Jika TLS handshake berhasil, artinya server (atau Cloudflare proxy
 * di depannya) aktif dan menerima koneksi - cukup bukti "online".
 *
 * Alur:
 * 1. fsockopen('ssl://hostname', 443) - coba TLS handshake
 * 2. Handshake berhasil dalam 2 detik - 'online'
 * 3. Gagal (DNS/TCP/TLS error) - 'offline'
 *
 * @package Dashboard
 */

/**
 * Cek apakah sebuah hostname bisa dijangkau via TLS di port 443.
 *
 * @param  string $host Hostname tanpa protokol (misal: rpl1.iamsochronically.online)
 * @return string 'online' | 'offline'
 */
function checkStatus(string $host): string
{
    // fsockopen dengan ssl:// hanya melakukan TLS handshake.
    // Tidak ada HTTP request yang dikirim - Anubis tidak bisa memblokir.
    // Timeout 2 detik cukup untuk Cloudflare edge (biasanya <200ms).
    $fp = @fsockopen('ssl://' . $host, 443, $errno, $errstr, 2);

    if ($fp) {
        // TLS handshake berhasil - server hidup
        fclose($fp);
        return 'online';
    }

    // Gagal: DNS tidak resolve, koneksi ditolak, atau TLS error
    return 'offline';
}
