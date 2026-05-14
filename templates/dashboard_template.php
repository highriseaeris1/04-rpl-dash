<?php
/**
 * dashboard_template.php - Template HTML utama dashboard
 *
 * Menampilkan dua kelompok kartu di dalam .main-card:
 *   1. Sprint (rpl1, rpl2, rpl3)
 *   2. Tools  (rpl-db)
 *
 * Status badge awalnya menampilkan "checking..." (dari PHP).
 * Script JS di bagian bawah template melakukan fetch() client-side
 * ke setiap subdomain dan memperbarui DOM secara langsung.
 *
 * Mengapa client-side fetch?
 * Subdomain dilindungi Cloudflare + Anubis. PHP server-side
 * dianggap bot dan diblokir. Browser user memiliki cookie Anubis
 * sehingga fetch() lebih bisa menembus proteksi tersebut.
 *
 * Data diterima dari index.php:
 *   - $cards   (array) : kartu sprint
 *   - $db_card (array) : kartu database admin
 *
 * @package Dashboard
 */

/**
 * Mapping status string → kelas CSS badge.
 */
function statusClass(string $status): string
{
    $map = [
        'online'   => 'status-online',
        'offline'  => 'status-offline',
        'checking' => 'status-checking',
    ];
    return $map[$status] ?? 'status-checking';
}

/**
 * Teks label untuk badge status.
 */
function statusLabel(string $status): string
{
    $map = [
        'online'   => 'online',
        'offline'  => 'offline',
        'checking' => 'checking...',
    ];
    return $map[$status] ?? 'checking...';
}

/**
 * Render satu status badge.
 * id digunakan oleh JS untuk update DOM setelah fetch selesai.
 *
 * @param string $id     ID unik elemen (misal: "status-sprint-0")
 * @param string $status Status awal ('checking')
 */
function renderBadge(string $id, string $status): string
{
    $cls  = statusClass($status);
    $lbl  = htmlspecialchars(statusLabel($status), ENT_QUOTES, 'UTF-8');
    return '<div class="status-badge ' . $cls . '" id="' . $id . '">'
         . '<div class="status-dot"></div>' . $lbl . '</div>';
}
?>

<!-- ===== HERO SECTION ===== -->
<div class="hero-section">
    <div class="hero-icon">
        <i class="bi bi-layers-fill"></i>
    </div>
    <h1>rpl project links</h1>
    <p class="subtitle"></p>
</div>

<!-- ===== BAGIAN SPRINT ===== -->
<div class="section-label">
    <i class="bi bi-kanban-fill"></i> Sprint
</div>

<div class="dashboard-grid">
    <?php foreach ($cards as $i => $card): ?>
        <?php $badgeId = 'status-sprint-' . $i; ?>
        <a href="https://<?= htmlspecialchars($card['url'], ENT_QUOTES, 'UTF-8') ?>"
            class="dashboard-card fade-in-delay-<?= $i + 1 ?>"
            target="_blank" rel="noopener noreferrer"
            data-check-url="https://<?= htmlspecialchars($card['url'], ENT_QUOTES, 'UTF-8') ?>"
            data-badge-id="<?= $badgeId ?>">

            <div class="card-top">
                <div class="card-icon">
                    <i class="bi <?= htmlspecialchars($card['icon'], ENT_QUOTES, 'UTF-8') ?>"></i>
                </div>
                <span class="card-label">
                    <?= htmlspecialchars($card['label'], ENT_QUOTES, 'UTF-8') ?>
                </span>
            </div>

            <div class="card-body-text">
                <h3><?= htmlspecialchars($card['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                <p><?= htmlspecialchars($card['desc'], ENT_QUOTES, 'UTF-8') ?></p>
            </div>

            <div class="card-url">
                <?= htmlspecialchars($card['url'], ENT_QUOTES, 'UTF-8') ?>
            </div>

            <!-- Badge awal: checking - JS akan update setelah fetch selesai -->
            <?= renderBadge($badgeId, 'checking') ?>

        </a>
    <?php endforeach; ?>
</div>

<!-- ===== BAGIAN TOOLS ===== -->
<div class="section-label">
    <i class="bi bi-tools"></i> Tools
</div>

<div class="dashboard-grid">
    <a href="https://<?= htmlspecialchars($db_card['url'], ENT_QUOTES, 'UTF-8') ?>"
        class="dashboard-card fade-in-delay-4"
        target="_blank" rel="noopener noreferrer"
        data-check-url="https://<?= htmlspecialchars($db_card['url'], ENT_QUOTES, 'UTF-8') ?>"
        data-badge-id="status-db">

        <div class="card-top">
            <div class="card-icon">
                <i class="bi bi-database-fill"></i>
            </div>
            <span class="card-label">
                <?= htmlspecialchars($db_card['label'], ENT_QUOTES, 'UTF-8') ?>
            </span>
        </div>

        <div class="card-body-text">
            <h3><?= htmlspecialchars($db_card['title'], ENT_QUOTES, 'UTF-8') ?></h3>
            <p><?= htmlspecialchars($db_card['desc'], ENT_QUOTES, 'UTF-8') ?></p>
        </div>

        <div class="card-url">
            <?= htmlspecialchars($db_card['url'], ENT_QUOTES, 'UTF-8') ?>
        </div>

        <?= renderBadge('status-db', 'checking') ?>

    </a>
</div>

<script>
// =============================================================
// Client-side Status Checker
// =============================================================
// Mengapa client-side, bukan PHP server-side?
// Subdomain dilindungi Cloudflare + Anubis. PHP request dari
// server dianggap bot dan diblokir - selalu mengembalikan 'offline'
// (false negative). Browser user sudah punya Anubis cookie -
// fetch() bisa menembus proteksi dengan lebih akurat.
//
// Teknik: fetch() dengan mode:'no-cors' + redirect:'manual'
//   - redirect:'manual' KRITIS karena Cloudflare/Anubis melakukan
//     redirect ke origin berbeda (misal challenges.cloudflare.com).
//     Tanpa 'manual', browser mengikuti redirect tsb, lalu gagal
//     karena cross-origin di no-cors mode - fetch THROW - false negative.
//     Dengan 'manual', redirect ditangkap sebagai opaque response -
//     fetch RESOLVE - server terbukti hidup.
//   - Server merespons (200, 302, 403, 503) - opaque response -
//     fetch TIDAK throw - kita anggap ONLINE (server jelas hidup)
//   - Server benar-benar mati - network error - fetch THROW -
//     kita anggap OFFLINE
// =============================================================

/**
 * Perbarui tampilan badge status di DOM.
 * @param {string} id     - ID elemen badge
 * @param {string} status - 'online' | 'offline' | 'checking'
 */
function updateBadge(id, status) {
    var el = document.getElementById(id);
    if (!el) return;

    // Tentukan kelas CSS dan teks label
    var cls  = 'status-' + status;
    var text = status === 'online'  ? 'online'
             : status === 'offline' ? 'offline'
             :                        'checking...';

    // Terapkan kelas dan isi ulang konten badge
    el.className = 'status-badge ' + cls;
    el.innerHTML = '<div class="status-dot"></div>' + text;
}

/**
 * Cek apakah satu URL bisa dicapai dari browser.
 * Menggunakan no-cors + redirect:manual agar Cloudflare/Anubis
 * redirect tidak menyebabkan false negative.
 *
 * @param {string} url      - URL lengkap yang dicek
 * @param {string} badgeId  - ID elemen badge yang akan diperbarui
 */
async function checkUrl(url, badgeId) {
    try {
        // AbortController: batas waktu 6 detik agar tidak menggantung
        var controller = new AbortController();
        var timeoutId = setTimeout(function () {
            controller.abort();
        }, 6000);

        // mode: 'no-cors'       - bypass CORS restriction
        // redirect: 'manual'    - KRITIS: cegah browser mengikuti
        //                         redirect Cloudflare/Anubis ke origin lain
        //                         yang menyebabkan network error di no-cors
        // cache: 'no-store'     - selalu fetch fresh, jangan cache
        // signal: abort setelah 6 detik
        await fetch(url, {
            mode: 'no-cors',
            redirect: 'manual',
            cache: 'no-store',
            signal: controller.signal
        });

        clearTimeout(timeoutId);

        // Jika sampai sini tanpa throw - server merespons - online
        updateBadge(badgeId, 'online');
    } catch (e) {
        // Network error (DNS gagal, koneksi ditolak, server mati) - offline
        // AbortError (timeout 6 detik terlampaui) - juga offline
        updateBadge(badgeId, 'offline');
    }
}

// Jalankan pengecekan untuk semua kartu yang memiliki data-check-url
document.addEventListener('DOMContentLoaded', function () {
    var cards = document.querySelectorAll('[data-check-url]');
    cards.forEach(function (card) {
        var url     = card.getAttribute('data-check-url');
        var badgeId = card.getAttribute('data-badge-id');
        if (url && badgeId) checkUrl(url, badgeId);
    });
});
</script>