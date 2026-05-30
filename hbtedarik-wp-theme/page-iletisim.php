<?php get_header(); ?>
<main id="primary" class="site-main">
    <section class="page-hero"><div class="container"><span class="section-eyebrow">İletişim</span><h1>Teklif ve Bilgi Talebi</h1><p>İhtiyaç listenizi iletin, ekibimiz hızlıca dönüş yapsın.</p></div></section>
    <section class="section"><div class="container"><div class="contact-grid"><div class="contact-info-card"><h2>İletişim Bilgileri</h2><p><i class="fas fa-phone"></i> <?php echo esc_html(hbtedarik_option('phone', '+90 545 715 32 77')); ?></p><p><i class="fas fa-envelope"></i> <?php echo esc_html(hbtedarik_option('email', 'info@hbtedarik.com')); ?></p><p><i class="fas fa-map-marker-alt"></i> <?php echo esc_html(hbtedarik_option('address', 'Dilovası / Kocaeli')); ?></p></div><div><?php echo do_shortcode('[hb_contact_form]'); ?></div></div></div></section>
</main>
<?php get_footer(); ?>
