<?php get_header(); ?>
<main id="primary" class="site-main"><section class="page-hero hb-page-hero-pro"><div class="container"><span class="section-eyebrow">Arama</span><h1>Sonuçlar: <?php echo esc_html(get_search_query()); ?></h1></div></section><section class="section"><div class="container">
<?php if (have_posts()) : ?><div class="products-grid hb-products-premium"><?php while (have_posts()) : the_post(); if (get_post_type() === 'hb_product') { get_template_part('template-parts/cards/product-card'); } else { ?><article <?php post_class('content-card hb-content-card-pro'); ?>><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><?php the_excerpt(); ?></article><?php } endwhile; ?></div><?php the_posts_pagination(); else : ?><p>Sonuç bulunamadı.</p><?php endif; ?>
</div></section></main>
<?php get_footer(); ?>
