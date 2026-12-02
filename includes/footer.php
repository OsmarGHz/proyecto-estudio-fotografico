</main>
<footer class="site-footer">
    <div class="container footer-inner">
        <p class="footer-links">
            <a href="nosotros.php">Quiénes somos</a> |
            <a href="ejemplos.php">Ejemplos de fotografías</a> |
            <a href="contacto.php">Contacto</a>
        </p>
        <p class="footer-copy">© <time datetime="2026">2026</time> Estudio Fotográfico · Desarrollo de Aplicaciones Web</p>
    </div>
</footer>
<script src="assets/js/main.js" defer></script>
<?php if (!empty($extraJs)): ?>
    <script src="<?= e($extraJs) ?>" defer></script>
<?php endif; ?>
</body>
</html>
