<?php // includes/footer.php ?>

    </div><!-- /.main -->
</div><!-- /.dashboard-layout -->

<!-- Toast container -->
<div class="toast-container" id="toastContainer"></div>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<!-- Dashboard JS -->
<script src="<?= str_contains($_SERVER['PHP_SELF'], '/pages/') ? '../js/dashboard.js' : 'js/dashboard.js' ?>"></script>
</body>
</html>
