<?php get_header(); ?>
<main id="primary" class="site-main">
    <section class="hero">
        <div class="hero-bg"></div><div class="hero-shape"></div>
        <div class="container">
            <div class="hero-content">
                <div class="hero-badge" data-animate><i class="fas fa-award"></i> 20+ Yıllık Tecrübe &bull; Güvenilir Tedarikçi</div>
                <h1 class="hero-title" data-animate data-delay="100">Kurumsal <span class="highlight">Tedarik</span><br>Çözümleri</h1>
                <p class="hero-desc" data-animate data-delay="200">Fabrikalara, hastanelere ve kamu kurumlarına gıda, ambalaj, temizlik, hırdavat ve medikal ürün tedariğinde güvenilir çözüm ortağınız.</p>
                <div class="hero-actions" data-animate data-delay="300">
                    <a href="<?php echo esc_url(get_post_type_archive_link('hb_product')); ?>" class="btn btn-primary btn-lg"><i class="fas fa-box-open"></i> Ürünleri İncele</a>
                    <a href="<?php echo esc_url(home_url('/iletisim/')); ?>" class="btn btn-outline" style="color:#fff;border-color:rgba(255,255,255,.5);"><i class="fas fa-paper-plane"></i> Teklif Al</a>
                </div>
                <div class="hero-stats" data-animate data-delay="400">
                    <div class="hero-stat-item"><div class="hero-stat-num">20+</div><div class="hero-stat-label">Yıllık Tecrübe</div></div>
                    <div class="hero-stat-item"><div class="hero-stat-num">5</div><div class="hero-stat-label">Market Şubesi</div></div>
                    <div class="hero-stat-item"><div class="hero-stat-num">1000+</div><div class="hero-stat-label">Ürün Çeşidi</div></div>
                </div>
            </div>
        </div>
    </section>

    <section class="section categories-section">
        <div class="container">
            <?php hbtedarik_section_header('Ürün Grupları', 'İhtiyacınız Olan Her Şey Tek Tedarikçide', 'Kurumsal ihtiyaçlarınızı tek merkezden planlayın, teklif alın ve düzenli sevkiyat avantajı yakalayın.'); ?>
            <div class="category-grid">
                <?php
                $terms = get_terms(['taxonomy' => 'hb_product_category', 'hide_empty' => false]);
                if (!is_wp_error($terms)) : foreach ($terms as $term) : ?>
                    <a class="category-card" href="<?php echo esc_url(get_term_link($term)); ?>" data-animate>
                        <div class="category-icon"><i class="fas fa-boxes-stacked"></i></div>
                        <h3><?php echo esc_html($term->name); ?></h3>
                        <p><?php echo esc_html($term->description ?: 'Ürünleri inceleyin ve hızlı teklif alın.'); ?></p>
                    </a>
                <?php endforeach; endif; ?>
            </div>
        </div>
    </section>

    <section class="section products-section">
        <div class="container">
            <?php hbtedarik_section_header('Öne Çıkanlar', 'Popüler Ürün ve Tedarik Çözümleri'); ?>
            <div class="products-grid">
                <?php $featured = hbtedarik_get_featured_products(8); if ($featured->have_posts()) : while ($featured->have_posts()) : $featured->the_post(); get_template_part('template-parts/cards/product-card'); endwhile; wp_reset_postdata(); endif; ?>
            </div>
        </div>
    </section>

    <section class="cta-section">
        <div class="container"><div class="cta-card" data-animate><h2>Kurumsal ihtiyaçlarınız için hızlı teklif alın</h2><p>Ürün listelerinizi gönderin, ekibimiz size en uygun tedarik planını hazırlasın.</p><a class="btn btn-primary btn-lg" href="<?php echo esc_url(home_url('/iletisim/')); ?>">Teklif İste</a></div></div>
    </section>
</main>
<?php get_footer(); ?>
