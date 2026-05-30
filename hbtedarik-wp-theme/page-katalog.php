<?php get_header(); ?>
<main id="primary" class="site-main">
    <section class="page-hero hb-page-hero-pro"><div class="container"><span class="section-eyebrow"><?php bloginfo('name'); ?></span><h1><?php the_title(); ?></h1></div></section>
    <section class="section"><div class="container page-content hb-page-content-pro">
        <?php while (have_posts()) : the_post(); the_content(); endwhile; ?>
    </div></section>
</main>
<?php get_footer(); ?>
