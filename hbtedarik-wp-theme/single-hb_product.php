<?php get_header(); ?>
<main id="primary" class="site-main">
<?php while (have_posts()) : the_post(); ?>
    <section class="page-hero hb-product-hero-pro"><div class="container hb-product-hero-grid"><div><span class="section-eyebrow"><?php echo esc_html(hbtedarik_product_terms() ?: 'Ürün'); ?></span><h1><?php the_title(); ?></h1><?php if (has_excerpt()) : ?><p><?php echo esc_html(get_the_excerpt()); ?></p><?php endif; ?><div class="hb-product-quick-actions"><a class="btn hb-btn-gold" href="<?php echo esc_url(home_url('/iletisim/?urun=' . rawurlencode(get_the_title()))); ?>">Teklif İste</a><a class="btn hb-btn-ghost" href="https://wa.me/<?php echo esc_attr(hbtedarik_whatsapp_href()); ?>?text=<?php echo rawurlencode(get_the_title() . ' için teklif almak istiyorum.'); ?>" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i> WhatsApp</a></div></div></div></section>
    <section class="section"><div class="container"><div class="product-detail-grid hb-product-detail-pro">
        <div class="product-detail-image"><?php if (has_post_thumbnail()) { the_post_thumbnail('hbtedarik-hero'); } else { echo '<span class="product-placeholder large"><i class="fas fa-box-open"></i></span>'; } ?></div>
        <div class="product-detail-content hb-product-info-card">
            <h2>Ürün Detayları</h2><?php the_content(); ?>
            <ul class="product-meta-list hb-product-meta-pro">
                <?php if ($sku = get_post_meta(get_the_ID(), '_hb_sku', true)) : ?><li><strong>Ürün Kodu</strong><span><?php echo esc_html($sku); ?></span></li><?php endif; ?>
                <?php if ($unit = get_post_meta(get_the_ID(), '_hb_unit', true)) : ?><li><strong>Birim</strong><span><?php echo esc_html($unit); ?></span></li><?php endif; ?>
                <?php if ($category = hbtedarik_product_terms()) : ?><li><strong>Kategori</strong><span><?php echo esc_html($category); ?></span></li><?php endif; ?>
                <?php if ($lead = get_post_meta(get_the_ID(), '_hb_lead_time', true)) : ?><li><strong>Termin</strong><span><?php echo esc_html($lead); ?></span></li><?php endif; ?>
                <?php if ($package = get_post_meta(get_the_ID(), '_hb_package', true)) : ?><li><strong>Paketleme</strong><span><?php echo esc_html($package); ?></span></li><?php endif; ?>
                <li><strong>Tedarik Modeli</strong><span>Teklif ve planlı sevkiyat</span></li>
            </ul>
            <div class="hb-mini-benefits"><span><i class="fas fa-check"></i> Kurumsal fatura</span><span><i class="fas fa-check"></i> Toplu alım teklifi</span><span><i class="fas fa-check"></i> Sevkiyat planı</span></div>
        </div>
    </div></div></section>
<?php endwhile; ?>
</main>
<?php get_footer(); ?>
