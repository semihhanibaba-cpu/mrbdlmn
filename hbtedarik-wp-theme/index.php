<?php get_header(); ?>
<main id="primary" class="site-main section"><div class="container">
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    <article <?php post_class('content-card'); ?>><h1><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1><?php the_excerpt(); ?></article>
<?php endwhile; the_posts_pagination(); else : ?><p>İçerik bulunamadı.</p><?php endif; ?>
</div></main>
<?php get_footer(); ?>
