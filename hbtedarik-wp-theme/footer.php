<?php
/** Site footer. */
if (!defined('ABSPATH')) {
    exit;
}
?>
<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-col">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="footer-logo"><?php hbtedarik_logo(); ?></a>
                <p>Fabrikalara, hastanelere ve kamu kurumlarına gıda, ambalaj, temizlik, hırdavat ve medikal ürün tedariğinde güvenilir çözüm ortağınız.</p>
            </div>
            <div class="footer-col">
                <h3>Hızlı Menü</h3>
                <?php wp_nav_menu(['theme_location' => 'footer', 'container' => false, 'menu_class' => 'footer-links', 'fallback_cb' => 'hbtedarik_footer_fallback_menu']); ?>
            </div>
            <div class="footer-col">
                <h3>Ürün Grupları</h3>
                <ul class="footer-links">
                    <?php
                    $terms = get_terms(['taxonomy' => 'hb_product_category', 'hide_empty' => false, 'number' => 6]);
                    if (!is_wp_error($terms)) :
                        foreach ($terms as $term) : ?>
                            <li><a href="<?php echo esc_url(get_term_link($term)); ?>"><?php echo esc_html($term->name); ?></a></li>
                        <?php endforeach;
                    endif;
                    ?>
                </ul>
            </div>
            <div class="footer-col">
                <h3>İletişim</h3>
                <ul class="footer-contact">
                    <li><i class="fas fa-phone"></i> <a href="tel:<?php echo esc_attr(hbtedarik_phone_href()); ?>"><?php echo esc_html(hbtedarik_option('phone', '+90 545 715 32 77')); ?></a></li>
                    <li><i class="fas fa-envelope"></i> <a href="mailto:<?php echo esc_attr(hbtedarik_option('email', 'info@hbtedarik.com')); ?>"><?php echo esc_html(hbtedarik_option('email', 'info@hbtedarik.com')); ?></a></li>
                    <li><i class="fas fa-map-marker-alt"></i> <?php echo esc_html(hbtedarik_option('address', 'Dilovası / Kocaeli')); ?></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom"><p>&copy; <?php echo esc_html(date_i18n('Y')); ?> <?php bloginfo('name'); ?>. Tüm hakları saklıdır.</p></div>
    </div>
</footer>
<button id="scrollTop" class="scroll-top" aria-label="<?php esc_attr_e('Yukarı çık', 'hbtedarik'); ?>"><i class="fas fa-arrow-up"></i></button>
<?php wp_footer(); ?>
</body>
</html>
