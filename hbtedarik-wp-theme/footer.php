<?php
/** Site footer. */
if (!defined('ABSPATH')) {
    exit;
}
?>
<footer class="footer hb-footer-pro">
    <div class="container">
        <div class="hb-footer-cta">
            <div><span>HB Tedarik</span><h2>Kurumsal satın alma sürecinizi profesyonel tedarik altyapısıyla güçlendirin.</h2></div>
            <a class="btn hb-btn-gold" href="<?php echo esc_url(home_url('/iletisim/')); ?>">Teklif Al</a>
        </div>
        <div class="footer-grid hb-footer-grid-pro">
            <div class="footer-col hb-footer-brand">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="footer-logo"><?php hbtedarik_logo(); ?></a>
                <p>Gıda, ambalaj, temizlik, hırdavat ve medikal ürün gruplarında kurumsal tedarik, planlı sevkiyat ve sürdürülebilir iş ortaklığı.</p>
                <div class="hb-socials"><a href="https://wa.me/<?php echo esc_attr(hbtedarik_whatsapp_href()); ?>" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i></a><a href="mailto:<?php echo esc_attr(hbtedarik_option('email', 'info@hbtedarik.com')); ?>"><i class="fas fa-envelope"></i></a><a href="tel:<?php echo esc_attr(hbtedarik_phone_href()); ?>"><i class="fas fa-phone"></i></a></div>
            </div>
            <div class="footer-col"><h3>Kurumsal</h3><?php wp_nav_menu(['theme_location' => 'footer', 'container' => false, 'menu_class' => 'footer-links', 'fallback_cb' => 'hbtedarik_footer_fallback_menu']); ?></div>
            <div class="footer-col"><h3>Ürün Grupları</h3><ul class="footer-links">
                <?php $terms = get_terms(['taxonomy' => 'hb_product_category', 'hide_empty' => false, 'number' => 8]); if (!is_wp_error($terms)) : foreach ($terms as $term) : ?><li><a href="<?php echo esc_url(get_term_link($term)); ?>"><?php echo esc_html($term->name); ?></a></li><?php endforeach; endif; ?>
            </ul></div>
            <div class="footer-col"><h3>İletişim</h3><ul class="footer-contact"><li><i class="fas fa-phone"></i> <a href="tel:<?php echo esc_attr(hbtedarik_phone_href()); ?>"><?php echo esc_html(hbtedarik_option('phone', '+90 545 715 32 77')); ?></a></li><li><i class="fas fa-envelope"></i> <a href="mailto:<?php echo esc_attr(hbtedarik_option('email', 'info@hbtedarik.com')); ?>"><?php echo esc_html(hbtedarik_option('email', 'info@hbtedarik.com')); ?></a></li><li><i class="fas fa-map-marker-alt"></i> <?php echo esc_html(hbtedarik_option('address', 'Dilovası / Kocaeli')); ?></li><li><i class="fas fa-clock"></i> <?php echo esc_html(hbtedarik_option('hours', 'Pzt - Cmt: 08:00 - 18:00')); ?></li></ul></div>
        </div>
        <div class="footer-bottom hb-footer-bottom"><p>&copy; <?php echo esc_html(date_i18n('Y')); ?> <?php bloginfo('name'); ?>. Tüm hakları saklıdır.</p><p>Premium WordPress tedarik teması.</p></div>
    </div>
</footer>
<button id="scrollTop" class="scroll-top" aria-label="<?php esc_attr_e('Yukarı çık', 'hbtedarik'); ?>"><i class="fas fa-arrow-up"></i></button>
<?php wp_footer(); ?>
</body>
</html>
