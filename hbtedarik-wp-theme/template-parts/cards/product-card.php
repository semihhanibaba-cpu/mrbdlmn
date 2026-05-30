<article <?php post_class('product-card'); ?> data-animate>
    <a class="product-card-img" href="<?php the_permalink(); ?>">
        <?php if (has_post_thumbnail()) : the_post_thumbnail('hbtedarik-card'); else : ?>
            <span class="product-placeholder"><i class="fas fa-box-open"></i></span>
        <?php endif; ?>
    </a>
    <div class="product-card-body">
        <?php if ($category = hbtedarik_product_terms()) : ?><span class="product-category"><?php echo esc_html($category); ?></span><?php endif; ?>
        <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <p><?php echo esc_html(get_the_excerpt() ?: wp_trim_words(get_the_content(), 18)); ?></p>
        <a class="btn btn-sm btn-outline" href="<?php the_permalink(); ?>">Detayları İncele <i class="fas fa-arrow-right"></i></a>
    </div>
</article>
