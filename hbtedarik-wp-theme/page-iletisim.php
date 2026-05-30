<?php get_header(); ?>
<main id="primary" class="site-main">
    <section class="page-hero hb-page-hero-pro"><div class="container"><span class="section-eyebrow">Premium İletişim</span><h1>Kurumsal teklif masası</h1><p>İhtiyaç listenizi iletin; ürün, termin, sevkiyat ve ödeme planı için profesyonel teklif hazırlayalım.</p></div></section>
    <section class="section hb-contact-section-pro"><div class="container"><div class="contact-grid hb-contact-grid-pro">
        <aside class="contact-info-card hb-contact-panel-pro">
            <span class="hb-kicker dark"><i class="fas fa-headset"></i> İletişim Merkezi</span><h2>Teklif, ürün ve sevkiyat için doğrudan ulaşın.</h2>
            <p><i class="fas fa-phone"></i> <a href="tel:<?php echo esc_attr(hbtedarik_phone_href()); ?>"><?php echo esc_html(hbtedarik_option('phone', '+90 545 715 32 77')); ?></a></p>
            <p><i class="fas fa-envelope"></i> <a href="mailto:<?php echo esc_attr(hbtedarik_option('email', 'info@hbtedarik.com')); ?>"><?php echo esc_html(hbtedarik_option('email', 'info@hbtedarik.com')); ?></a></p>
            <p><i class="fas fa-map-marker-alt"></i> <?php echo esc_html(hbtedarik_option('address', 'Dilovası / Kocaeli')); ?></p>
            <p><i class="fas fa-clock"></i> <?php echo esc_html(hbtedarik_option('hours', 'Pzt - Cmt: 08:00 - 18:00')); ?></p>
            <a class="btn hb-btn-gold" href="https://wa.me/<?php echo esc_attr(hbtedarik_whatsapp_href()); ?>" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i> WhatsApp'tan Yaz</a>
        </aside>
        <div class="hb-contact-form-card"><?php echo do_shortcode('[hb_contact_form]'); ?></div>
    </div></div></section>
</main>
<?php get_footer(); ?>
