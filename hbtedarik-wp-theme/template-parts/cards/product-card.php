<article <?php post_class('product-card hb-product-card-pro'); ?> data-animate>
    <a class="product-card-img" href="<?php the_permalink(); ?>" aria-label="<?php the_title_attribute(); ?>">
        <?php if (has_post_thumbnail()) : the_post_thumbnail('hbtedarik-card'); else : ?>
            <span class="product-placeholder"><i class="fas fa-box-open"></i></span>
        <?php endif; ?>
        <?php if (get_post_meta(get_the_ID(), '_hb_featured', true)) : ?><span class="hb-card-badge">Öne Çıkan</span><?php endif; ?>
    </a>
    <div class="product-card-body">
        <?php if ($category = hbtedarik_product_terms()) : ?><span class="product-category"><?php echo esc_html($category); ?></span><?php endif; ?>
        <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <p><?php echo esc_html(get_the_excerpt() ?: wp_trim_words(get_the_content(), 20)); ?></p>
        <div class="hb-card-meta">
            <?php if ($sku = get_post_meta(get_the_ID(), '_hb_sku', true)) : ?><span><i class="fas fa-barcode"></i> <?php echo esc_html($sku); ?></span><?php endif; ?>
            <?php if ($unit = get_post_meta(get_the_ID(), '_hb_unit', true)) : ?><span><i class="fas fa-layer-group"></i> <?php echo esc_html($unit); ?></span><?php endif; ?>
        </div>
        <a class="btn btn-sm hb-btn-line" href="<?php the_permalink(); ?>">Detay ve Teklif <i class="fas fa-arrow-right"></i></a>
    </div>
</article>
