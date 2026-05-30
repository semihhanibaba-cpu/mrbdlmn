<?php get_header(); ?>
<main id="primary" class="site-main">
    <section class="page-hero hb-page-hero-pro"><div class="container"><span class="section-eyebrow">Premium Ürün Kataloğu</span><h1>Kurumsal tedarik ürünleri</h1><p>Ürün gruplarını filtreleyin, detayları inceleyin ve ihtiyacınıza göre hızlı teklif alın.</p></div></section>
    <section class="section hb-archive-pro"><div class="container">
        <div class="hb-archive-toolbar">
            <form class="search-form product-search" method="get" action="<?php echo esc_url(get_post_type_archive_link('hb_product')); ?>"><input type="hidden" name="post_type" value="hb_product"><input id="productSearch" type="search" name="s" value="<?php echo esc_attr(get_search_query()); ?>" placeholder="Ürün, kategori veya çözüm ara..."><button class="btn hb-btn-dark" type="submit"><i class="fas fa-search"></i> Ara</button></form>
            <a class="btn hb-btn-gold" href="<?php echo esc_url(home_url('/iletisim/')); ?>">Toplu Teklif İste</a>
        </div>
        <div class="hb-term-pills">
            <?php $terms = get_terms(['taxonomy' => 'hb_product_category', 'hide_empty' => false]); if (!is_wp_error($terms)) : foreach ($terms as $term) : ?><a href="<?php echo esc_url(get_term_link($term)); ?>"><?php echo esc_html($term->name); ?></a><?php endforeach; endif; ?>
        </div>
        <div class="products-grid hb-products-premium">
        <?php if (have_posts()) : while (have_posts()) : the_post(); get_template_part('template-parts/cards/product-card'); endwhile; else : ?><p>Aradığınız kriterlerde ürün bulunamadı.</p><?php endif; ?>
        </div>
        <?php the_posts_pagination(); ?>
    </div></section>
</main>
<?php get_footer(); ?>
