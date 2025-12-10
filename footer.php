</main><!-- #main-content -->

<?php
// Check if Elementor handles the footer
if (!function_exists('elementor_theme_do_location') || !elementor_theme_do_location('footer')) :
?>
<footer class="cc-footer" id="colophon">
    <div class="cc-container">
        <div class="cc-footer-grid">
            <!-- Brand Column -->
            <div class="cc-footer-brand">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="cc-logo" style="margin-bottom: 1rem;">
                    <div class="cc-logo-icon">CC</div>
                    <span class="cc-logo-text" style="color: white;"><?php bloginfo('name'); ?></span>
                </a>
                <p><?php echo esc_html(get_bloginfo('description')); ?></p>
            </div>
            
            <!-- Quick Links -->
            <div class="cc-footer-col">
                <h4 class="cc-footer-title">روابط سريعة</h4>
                <div class="cc-footer-links">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'footer',
                        'container'      => false,
                        'items_wrap'     => '%3$s',
                        'fallback_cb'    => function() {
                            echo '<a href="#">الرئيسية</a>';
                            echo '<a href="#why">لماذا نحن</a>';
                            echo '<a href="#process">المنهجية</a>';
                            echo '<a href="#contact">اتصل بنا</a>';
                        },
                    ));
                    ?>
                </div>
            </div>
            
            <!-- Support Links -->
            <div class="cc-footer-col">
                <h4 class="cc-footer-title">الدعم</h4>
                <div class="cc-footer-links">
                    <a href="#">الأسئلة الشائعة</a>
                    <a href="#">سياسة الخصوصية</a>
                    <a href="#">الشروط والأحكام</a>
                </div>
            </div>
        </div>
        
        <div class="cc-footer-bottom">
            <p><?php echo esc_html(get_theme_mod('footer_copyright', '© ' . date('Y') . ' Coin Carrière. جميع الحقوق محفوظة.')); ?></p>
        </div>
    </div>
</footer>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
