<?php
/**
 * footer.php — Komponen footer bersama semua halaman
 *
 * Menutup tag <main> yang dibuka oleh header.php,
 * lalu menampilkan footer situs dan memuat Bootstrap JS.
 *
 * @package Dashboard
 */
?>

</main><!-- /.main-content -->

<!-- ===== FOOTER ===== -->
<footer class="site-footer" id="site-footer">
    <div class="container">
        <div class="footer-content">

            <!-- Nama brand di kiri -->
            <div class="footer-brand">
                <i class="bi bi-grid-3x3-gap-fill"></i>
                <span>Dashboard RPL</span>
            </div>

            <!-- Info hak cipta di kanan -->
            <div class="footer-info">
                <p>&copy; <?= date('Y') ?> iamsochronically.online</p>
                <p class="footer-sub">Rekayasa Perangkat Lunak &mdash; Sistem Kehadiran Desa</p>
            </div>

        </div>
    </div>
</footer>

<!--
    Bootstrap JS — dimuat di akhir body agar tidak memblokir render.
    Tidak ada library pihak ketiga lain yang dapat memicu blokir Anubis.
-->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
