<?php
/**
 * dashboard_template.php — Template HTML utama dashboard
 *
 * Menampilkan dua kelompok kartu di dalam .main-card yang sudah
 * dibuka oleh header.php:
 *   1. Sprint (rpl1, rpl2, rpl3) — navigasi ke subdomain sprint
 *   2. Tools  (rpl-db)           — database admin
 *
 * Data diterima dari index.php:
 *   - $cards   (array) : kartu sprint, sudah berisi status
 *   - $db_card (array) : kartu database admin, sudah berisi status
 *
 * Kelas CSS status yang tersedia: status-online | status-offline | status-checking
 *
 * @package Dashboard
 */

/**
 * Mapping status string → kelas CSS badge.
 * 'online' → 'status-online', dll.
 */
function statusClass(string $status): string
{
    $map = [
        'online'  => 'status-online',
        'offline' => 'status-offline',
        'checking'=> 'status-checking',
    ];
    return $map[$status] ?? 'status-checking';
}

/**
 * Teks label yang ditampilkan di dalam badge status.
 */
function statusLabel(string $status): string
{
    $map = [
        'online'  => 'online',
        'offline' => 'offline',
        'checking'=> 'checking...',
    ];
    return $map[$status] ?? 'checking...';
}
?>

<!-- ===== HERO SECTION ===== -->
<div class="hero-section">
    <!-- Ikon dengan gradient Catppuccin -->
    <div class="hero-icon">
        <i class="bi bi-layers-fill"></i>
    </div>
    <h1>RPL Dashboard</h1>
    <p class="subtitle">Sistem Pengelolaan Catatan Kehadiran Perangkat Desa</p>
</div>

<!-- ===== BAGIAN SPRINT ===== -->
<div class="section-label">
    <i class="bi bi-kanban-fill"></i> Sprint
</div>

<!-- Grid kartu sprint: rpl1, rpl2, rpl3 -->
<div class="dashboard-grid">
    <?php foreach ($cards as $i => $card): ?>
        <!-- Kartu Sprint <?= $i + 1 ?> -->
        <a href="https://<?= htmlspecialchars($card['url'], ENT_QUOTES, 'UTF-8') ?>"
           class="dashboard-card fade-in-delay-<?= $i + 1 ?>"
           target="_blank" rel="noopener noreferrer">

            <!-- Baris atas: ikon gradient + label sprint -->
            <div class="card-top">
                <div class="card-icon">
                    <i class="bi <?= htmlspecialchars($card['icon'], ENT_QUOTES, 'UTF-8') ?>"></i>
                </div>
                <span class="card-label">
                    <?= htmlspecialchars($card['label'], ENT_QUOTES, 'UTF-8') ?>
                </span>
            </div>

            <!-- Judul dan deskripsi -->
            <div class="card-body-text">
                <h3><?= htmlspecialchars($card['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                <p><?= htmlspecialchars($card['desc'], ENT_QUOTES, 'UTF-8') ?></p>
            </div>

            <!-- URL subdomain -->
            <div class="card-url">
                <?= htmlspecialchars($card['url'], ENT_QUOTES, 'UTF-8') ?>
            </div>

            <!-- Status badge — pill berglow seperti iamsochronically -->
            <div class="status-badge <?= statusClass($card['status']) ?>">
                <div class="status-dot"></div>
                <?= htmlspecialchars(statusLabel($card['status']), ENT_QUOTES, 'UTF-8') ?>
            </div>

        </a>
    <?php endforeach; ?>
</div>

<!-- ===== BAGIAN TOOLS ===== -->
<div class="section-label">
    <i class="bi bi-tools"></i> Tools
</div>

<!-- Grid kartu tools -->
<div class="dashboard-grid">

    <!-- Kartu Database Admin -->
    <a href="https://<?= htmlspecialchars($db_card['url'], ENT_QUOTES, 'UTF-8') ?>"
       class="dashboard-card fade-in-delay-4"
       target="_blank" rel="noopener noreferrer">

        <!-- Baris atas: ikon + label -->
        <div class="card-top">
            <div class="card-icon">
                <i class="bi bi-database-fill"></i>
            </div>
            <span class="card-label">
                <?= htmlspecialchars($db_card['label'], ENT_QUOTES, 'UTF-8') ?>
            </span>
        </div>

        <!-- Judul dan deskripsi -->
        <div class="card-body-text">
            <h3><?= htmlspecialchars($db_card['title'], ENT_QUOTES, 'UTF-8') ?></h3>
            <p><?= htmlspecialchars($db_card['desc'], ENT_QUOTES, 'UTF-8') ?></p>
        </div>

        <!-- URL subdomain -->
        <div class="card-url">
            <?= htmlspecialchars($db_card['url'], ENT_QUOTES, 'UTF-8') ?>
        </div>

        <!-- Status badge -->
        <div class="status-badge <?= statusClass($db_card['status']) ?>">
            <div class="status-dot"></div>
            <?= htmlspecialchars(statusLabel($db_card['status']), ENT_QUOTES, 'UTF-8') ?>
        </div>

    </a>

</div>
