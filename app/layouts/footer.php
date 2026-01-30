<?php
/**
 * app/layouts/footer.php
 * ---------------------------------------------------------
 * Footer layout AdminLTE:
 * - tutup konten wrapper
 * - load JS AdminLTE
 * - tutup tag body dan html
 * ---------------------------------------------------------
 */
?>

<footer class="main-footer">
    <strong>Copyright &copy; <?= date('Y'); ?></strong>
    <div class="float-right d-none d-sm-inline-block">
        <b>Version</b> 1.0 (Belajar)
    </div>
</footer>

</div>
<!-- ./wrapper -->

<!--
    =====================================================
    ADMINLTE JS
    =====================================================
-->

<!-- jQuery -->
<script src="<?= base_url('assets/adminlte/plugins/jquery/jquery.min.js'); ?>"></script>

<!-- Bootstrap 4 -->
<script src="<?= base_url('assets/adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js'); ?>"></script>

<!-- AdminLTE App -->
<script src="<?= base_url('assets/adminlte/dist/js/adminlte.min.js'); ?>"></script>

</body>
</html>