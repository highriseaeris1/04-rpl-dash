<?php
/**
 * dashboard_template.php - Template HTML utama dashboard
 *
 * Menampilkan dua kelompok kartu di dalam .main-card:
 *   1. Sprint (rpl1, rpl2, rpl3)
 *   2. Tools  (rpl-db)
 *
 * Status badge diisi langsung dari PHP (server-side TLS check).
 * Tidak menggunakan client-side JavaScript fetch - karena Cloudflare/Anubis
 * memblokir fetch() di semua mode (no-cors, manual redirect, dll).
 *
 * Data diterima dari index.php:
 *   - $cards   (array) : kartu sprint (status sudah terisi)
 *   - $db_card (array) : kartu database admin (status sudah terisi)
 *
 * @package Dashboard
 */

/**
 * Mapping status string ke kelas CSS badge.
 */
function statusClass(string $status): string
{
    $map = [
        'online'  => 'status-online',
        'offline' => 'status-offline',
    ];
    return $map[$status] ?? 'status-offline';
}

/**
 * Teks label untuk badge status.
 */
function statusLabel(string $status): string
{
    $map = [
        'online'  => 'online',
        'offline' => 'offline',
    ];
    return $map[$status] ?? 'offline';
}

/**
 * Render satu status badge.
 *
 * @param string $status Status dari checkStatus() ('online'|'offline')
 */
function renderBadge(string $status): string
{
    $cls = statusClass($status);
    $lbl = htmlspecialchars(statusLabel($status), ENT_QUOTES, 'UTF-8');
    return '<div class="status-badge ' . $cls . '">'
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
        <a href="https://<?= htmlspecialchars($card['url'], ENT_QUOTES, 'UTF-8') ?>"
            class="dashboard-card fade-in-delay-<?= $i + 1 ?>"
            target="_blank" rel="noopener noreferrer">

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

            <!-- Status dari PHP server-side TLS check -->
            <?= renderBadge($card['status']) ?>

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
        target="_blank" rel="noopener noreferrer">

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

        <?= renderBadge($db_card['status']) ?>

    </a>
</div>