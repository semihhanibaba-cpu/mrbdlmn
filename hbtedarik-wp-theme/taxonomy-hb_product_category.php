<?php get_header(); $term = get_queried_object(); ?>
<main id="primary" class="site-main">
    <section class="page-hero hb-page-hero-pro"><div class="container"><span class="section-eyebrow">Ürün Kategorisi</span><h1><?php single_term_title(); ?></h1><?php if (!empty($term->description)) : ?><p><?php echo esc_html($term->description); ?></p><?php endif; ?></div></section>
    <section class="section"><div class="container"><div class="products-grid hb-products-premium">
        <?php if (have_posts()) : while (have_posts()) : the_post(); get_template_part('template-parts/cards/product-card'); endwhile; else : ?><p>Bu kategoride henüz ürün bulunmuyor.</p><?php endif; ?>
    </div><?php the_posts_pagination(); ?></div></section>
</main>
<?php get_footer(); ?>
