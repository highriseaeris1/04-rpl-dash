<?php
/**
 * dashboard_template.php — Template HTML utama dashboard
 *
 * Menampilkan dua kelompok kartu:
 * 1. Sprint (rpl1, rpl2, rpl3) — kartu navigasi ke subdomain sprint
 * 2. Tools  (rpl-db)           — kartu menuju database admin
 *
 * Data dikirimkan dari index.php melalui variabel:
 *   - $cards   (array) : daftar kartu sprint, sudah berisi status
 *   - $db_card (array) : data kartu database admin, sudah berisi status
 *
 * @package Dashboard
 */
?>

<!-- ===== HERO SECTION ===== -->
<div class="hero-section">
    <div class="hero-icon">
        <i class="bi bi-layers-fill"></i>
    </div>
    <h1>Dashboard Proyek RPL</h1>
    <p>Rekayasa Perangkat Lunak &mdash; Sistem Pengelolaan Catatan Kehadiran Perangkat Desa</p>
</div>

<div class="container">

    <!-- ===== BAGIAN SPRINT ===== -->
    <div class="section-label">
        <i class="bi bi-kanban-fill"></i> Sprint
    </div>

    <!-- Grid kartu sprint: rpl1, rpl2, rpl3 -->
    <div class="dashboard-grid" id="sprint-grid">
        <?php foreach ($cards as $i => $card): ?>
            <!-- Kartu Sprint <?= $i + 1 ?> -->
            <a href="https://<?= htmlspecialchars($card['url'], ENT_QUOTES, 'UTF-8') ?>"
               class="dashboard-card fade-in-delay-<?= $i + 1 ?>"
               target="_blank" rel="noopener noreferrer"
               id="card-sprint-<?= $i + 1 ?>">

                <!-- Baris atas: ikon + label sprint -->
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

                <!-- Indikator status: online / offline / checking -->
                <div class="card-status">
                    <span class="status-dot <?= htmlspecialchars($card['status'], ENT_QUOTES, 'UTF-8') ?>"></span>
                    <span class="status-text <?= htmlspecialchars($card['status'], ENT_QUOTES, 'UTF-8') ?>">
                        <?php if ($card['status'] === 'online'): ?>
                            Online
                        <?php elseif ($card['status'] === 'offline'): ?>
                            Offline
                        <?php else: ?>
                            Memeriksa&hellip;
                        <?php endif; ?>
                    </span>
                </div>

            </a>
        <?php endforeach; ?>
    </div><!-- /#sprint-grid -->

    <!-- ===== BAGIAN TOOLS ===== -->
    <div class="section-label">
        <i class="bi bi-tools"></i> Tools
    </div>

    <!-- Grid kartu tools: hanya database admin -->
    <div class="dashboard-grid" id="tools-grid">

        <!-- Kartu Database Admin -->
        <a href="https://<?= htmlspecialchars($db_card['url'], ENT_QUOTES, 'UTF-8') ?>"
           class="dashboard-card fade-in-delay-4"
           target="_blank" rel="noopener noreferrer"
           id="card-db">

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

            <!-- Indikator status -->
            <div class="card-status" id="status-db">
                <span class="status-dot <?= htmlspecialchars($db_card['status'], ENT_QUOTES, 'UTF-8') ?>"></span>
                <span class="status-text <?= htmlspecialchars($db_card['status'], ENT_QUOTES, 'UTF-8') ?>">
                    <?php if ($db_card['status'] === 'online'): ?>
                        Online
                    <?php elseif ($db_card['status'] === 'offline'): ?>
                        Offline
                    <?php else: ?>
                        Memeriksa&hellip;
                    <?php endif; ?>
                </span>
            </div>

        </a>

    </div><!-- /#tools-grid -->

</div><!-- /.container -->
