<?php
/**
 * Custom Footer for Blog Pages
 */
?>

<footer class="blog-footer">
    <div class="footer-container">
        <p>&copy; <?php echo date('Y'); ?> My Blog. All Rights Reserved.</p>
        <nav class="footer-nav">
            <a href="<?php echo home_url(); ?>">Home</a>
            <a href="<?php echo site_url('/blog'); ?>">Blogs</a>
            <a href="<?php echo site_url('/contact'); ?>">Contact</a>
        </nav>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
