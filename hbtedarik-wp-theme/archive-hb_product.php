<?php get_header(); ?>
<main id="primary" class="site-main">
    <section class="page-hero"><div class="container"><span class="section-eyebrow">Ürün Kataloğu</span><h1>Kurumsal Tedarik Ürünleri</h1><p>Gıda, ambalaj, temizlik, hırdavat ve medikal ürün gruplarını inceleyin.</p></div></section>
    <section class="section"><div class="container">
        <form class="search-form product-search" method="get" action="<?php echo esc_url(get_post_type_archive_link('hb_product')); ?>"><input type="hidden" name="post_type" value="hb_product"><input id="productSearch" type="search" name="s" value="<?php echo esc_attr(get_search_query()); ?>" placeholder="Ürün ara..."><button class="btn btn-primary" type="submit">Ara</button></form>
        <div class="products-grid">
        <?php if (have_posts()) : while (have_posts()) : the_post(); get_template_part('template-parts/cards/product-card'); endwhile; else : ?><p>Aradığınız kriterlerde ürün bulunamadı.</p><?php endif; ?>
        </div>
        <?php the_posts_pagination(); ?>
    </div></section>
</main>
<?php get_footer(); ?>
