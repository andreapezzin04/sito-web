<?php
/**
 * The template for displaying the footer
 */
?>

<footer class="site-footer">
    <div class="footer-container">
        <!-- Sezione Informazioni -->
        <div class="footer-section footer-info">
            <h3><?php bloginfo('name'); ?></h3>
            <p><?php bloginfo('description'); ?></p>
        </div>

        <!-- Sezione Contatti -->
        <div class="footer-section footer-contact">
            <h4>Contatti</h4>
            <ul>
                <li><a href="mailto:info@portfolio.com">info@portfolio.com</a></li>
                <li><a href="tel:+39123456789">+39 123 456 789</a></li>
                <li>Via Esempio, 123 - Città (IT)</li>
            </ul>
        </div>

        <!-- Sezione Social Media -->
        <div class="footer-section footer-social">
            <h4>Seguimi</h4>
            <ul class="social-links">
                <li><a href="https://linkedin.com" target="_blank" rel="noopener noreferrer">LinkedIn</a></li>
                <li><a href="https://github.com" target="_blank" rel="noopener noreferrer">GitHub</a></li>
                <li><a href="https://instagram.com" target="_blank" rel="noopener noreferrer">Instagram</a></li>
                <li><a href="https://twitter.com" target="_blank" rel="noopener noreferrer">Twitter</a></li>
            </ul>
        </div>

        <!-- Sezione Link Rapidi -->
        <div class="footer-section footer-links">
            <h4>Link Utili</h4>
            <ul>
                <li><a href="<?php echo home_url('/portfolio'); ?>">Portfolio</a></li>
                <li><a href="<?php echo home_url('/chi-sono'); ?>">Chi Sono</a></li>
                <li><a href="<?php echo home_url('/contatti'); ?>">Contatti</a></li>
                <li><a href="<?php echo home_url('/privacy'); ?>">Privacy Policy</a></li>
            </ul>
        </div>
    </div>

    <!-- Copyright -->
    <div class="footer-bottom">
        <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. Tutti i diritti riservati.</p>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
