<?php
/**
 * footer.php — Komponen footer bersama semua halaman
 *
 * Menutup struktur yang dibuka header.php:
 *   </div>  ← .main-card
 *   </main> ← .main-content
 *   </div>  ← .page-wrapper
 * lalu menutup </body> dan </html>.
 *
 * Tidak ada Bootstrap JS — tidak diperlukan (pure CSS/vanilla JS).
 *
 * @package Dashboard
 */
?>

    <!-- Footer di dalam glass card — pemisah tipis -->
    <div class="card-footer-row">
        <i class="bi bi-circle-fill" style="font-size:0.4rem; opacity:0.4;"></i>
        <span>&copy; <?= date('Y') ?> iamsochronically.online</span>
        <i class="bi bi-circle-fill" style="font-size:0.4rem; opacity:0.4;"></i>
    </div>

</div><!-- /.main-card -->
</main><!-- /.main-content -->
</div><!-- /.page-wrapper -->

</body>
</html>
