<?php get_header(); ?>
<main id="primary" class="site-main">
    <section class="page-hero"><div class="container"><h1><?php the_title(); ?></h1></div></section>
    <section class="section"><div class="container page-content">
        <?php while (have_posts()) : the_post(); the_content(); endwhile; ?>
    </div></section>
</main>
<?php get_footer(); ?>
