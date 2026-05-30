<?php get_header(); ?>
<main id="primary" class="site-main hb-premium-home">
    <section class="hb-hero-pro">
        <div class="hb-hero-orb hb-hero-orb-one"></div>
        <div class="hb-hero-orb hb-hero-orb-two"></div>
        <div class="container hb-hero-grid">
            <div class="hb-hero-copy">
                <div class="hb-kicker" data-animate><i class="fas fa-shield-halved"></i> ISO disiplininde kurumsal tedarik operasyonu</div>
                <h1 data-animate data-delay="100">Kurumunuzun tüm sarf ve operasyonel ihtiyaçları için <span>premium tedarik sistemi</span>.</h1>
                <p data-animate data-delay="180">Gıda, ambalaj, temizlik, hırdavat ve medikal ürün gruplarında teklif, stok, sevkiyat ve satış sonrası takibi tek merkezden yöneten profesyonel çözüm ortağınız.</p>
                <div class="hb-hero-actions" data-animate data-delay="260">
                    <a href="<?php echo esc_url(home_url('/iletisim/')); ?>" class="btn hb-btn-gold"><i class="fas fa-file-signature"></i> Kurumsal Teklif Al</a>
                    <a href="<?php echo esc_url(get_post_type_archive_link('hb_product')); ?>" class="btn hb-btn-ghost"><i class="fas fa-grid-2"></i> Kataloğu İncele</a>
                </div>
                <div class="hb-trust-strip" data-animate data-delay="340">
                    <span><i class="fas fa-check-circle"></i> 24 saat içinde teklif</span>
                    <span><i class="fas fa-check-circle"></i> Periyodik sevkiyat</span>
                    <span><i class="fas fa-check-circle"></i> Kurumsal raporlama</span>
                </div>
            </div>
            <div class="hb-hero-panel" data-animate data-delay="220">
                <div class="hb-panel-top"><span>Operasyon Özeti</span><strong>Canlı Tedarik Planı</strong></div>
                <div class="hb-metric-card"><span>Aktif Ürün Grubu</span><strong>5+</strong><small>Gıda • Ambalaj • Temizlik • Hırdavat • Medikal</small></div>
                <div class="hb-progress-list">
                    <div><span>Teklif hazırlığı</span><b>98%</b><i style="--w:98%"></i></div>
                    <div><span>Sevkiyat planlama</span><b>94%</b><i style="--w:94%"></i></div>
                    <div><span>Stok sürekliliği</span><b>91%</b><i style="--w:91%"></i></div>
                </div>
                <div class="hb-panel-footer"><i class="fas fa-award"></i><span>20+ yıllık saha tecrübesiyle Kocaeli merkezli güçlü tedarik ağı.</span></div>
            </div>
        </div>
    </section>

    <section class="hb-logo-cloud">
        <div class="container hb-logo-cloud-inner">
            <span>Fabrikalar</span><span>Hastaneler</span><span>Kamu Kurumları</span><span>Zincir İşletmeler</span><span>Endüstriyel Mutfaklar</span>
        </div>
    </section>

    <section class="section hb-categories-pro">
        <div class="container">
            <?php hbtedarik_section_header('Premium Katalog', 'Tek tedarikçiyle uçtan uca ürün yönetimi', 'Sarf ürünlerinizi kategori bazlı izleyin, hızlı teklif alın ve düzenli teslimat planı oluşturun.'); ?>
            <div class="hb-category-showcase">
                <?php
                $icons = ['fa-bowl-food', 'fa-box-open', 'fa-soap', 'fa-screwdriver-wrench', 'fa-kit-medical', 'fa-boxes-stacked'];
                $terms = get_terms(['taxonomy' => 'hb_product_category', 'hide_empty' => false]);
                if (!is_wp_error($terms)) : $i = 0; foreach ($terms as $term) : ?>
                    <a class="hb-category-tile" href="<?php echo esc_url(get_term_link($term)); ?>" data-animate>
                        <span class="hb-category-icon"><i class="fas <?php echo esc_attr($icons[$i % count($icons)]); ?>"></i></span>
                        <strong><?php echo esc_html($term->name); ?></strong>
                        <em><?php echo esc_html($term->description ?: 'Kurumsal kullanıma uygun seçili ürünler ve hızlı teklif süreci.'); ?></em>
                        <small>İncele <i class="fas fa-arrow-right"></i></small>
                    </a>
                <?php $i++; endforeach; endif; ?>
            </div>
        </div>
    </section>

    <section class="section hb-process-section">
        <div class="container">
            <?php hbtedarik_section_header('Operasyon Modeli', 'Satın alma ekibiniz gibi çalışan tedarik süreci'); ?>
            <div class="hb-process-grid">
                <div class="hb-process-card" data-animate><span>01</span><h3>İhtiyaç Analizi</h3><p>Ürün listeniz, tüketim periyodunuz ve bütçe hedefiniz analiz edilir.</p></div>
                <div class="hb-process-card" data-animate data-delay="80"><span>02</span><h3>Akıllı Teklif</h3><p>Muadil ürün, marka ve termin alternatifleriyle karşılaştırmalı teklif hazırlanır.</p></div>
                <div class="hb-process-card" data-animate data-delay="160"><span>03</span><h3>Planlı Sevkiyat</h3><p>Şube, depo veya üretim hattına göre teslimat takvimi oluşturulur.</p></div>
                <div class="hb-process-card" data-animate data-delay="240"><span>04</span><h3>Raporlama</h3><p>Sipariş geçmişi, kategori dağılımı ve yeniden sipariş periyotları takip edilir.</p></div>
            </div>
        </div>
    </section>

    <section class="section hb-featured-products">
        <div class="container">
            <div class="hb-section-split">
                <?php hbtedarik_section_header('Seçili Çözümler', 'Öne çıkan ürün ve hizmet paketleri'); ?>
                <a class="btn hb-btn-dark" href="<?php echo esc_url(get_post_type_archive_link('hb_product')); ?>">Tüm Ürünler <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="products-grid hb-products-premium">
                <?php $featured = hbtedarik_get_featured_products(8); if ($featured->have_posts()) : while ($featured->have_posts()) : $featured->the_post(); get_template_part('template-parts/cards/product-card'); endwhile; wp_reset_postdata(); endif; ?>
            </div>
        </div>
    </section>

    <section class="section hb-sectors-section">
        <div class="container hb-sector-grid">
            <div class="hb-sector-copy" data-animate>
                <span class="hb-kicker dark"><i class="fas fa-building-user"></i> Sektörel Uzmanlık</span>
                <h2>Her kurum tipi için ayrı satın alma mantığı.</h2>
                <p>Fabrika, hastane, kamu kurumu ve zincir işletmelerin satın alma ritmi farklıdır. Tema içindeki demo yapıda bu segmentlerin tamamı için hazır içerik ve yönlendirme kurgusu bulunur.</p>
                <a href="<?php echo esc_url(home_url('/hizmetler/')); ?>" class="btn hb-btn-gold">Hizmetleri Gör</a>
            </div>
            <div class="hb-sector-cards">
                <div><i class="fas fa-industry"></i><strong>Fabrika & Üretim</strong><span>Hat sarfı, temizlik, ambalaj ve hırdavat.</span></div>
                <div><i class="fas fa-hospital"></i><strong>Sağlık Kurumları</strong><span>Medikal sarf, hijyen ve gıda operasyonu.</span></div>
                <div><i class="fas fa-landmark"></i><strong>Kamu Kurumları</strong><span>Şeffaf teklif, düzenli sevkiyat ve raporlama.</span></div>
                <div><i class="fas fa-store"></i><strong>Zincir İşletmeler</strong><span>Çok lokasyonlu ihtiyaç planlama.</span></div>
            </div>
        </div>
    </section>

    <section class="hb-cta-premium">
        <div class="container">
            <div class="hb-cta-inner" data-animate>
                <div><span class="hb-kicker"><i class="fas fa-bolt"></i> Hızlı Başlangıç</span><h2>Bugün ürün listenizi gönderin, profesyonel teklif akışını başlatalım.</h2><p>WordPress panelinden ürünleri yönetin, iletişim taleplerini alın, kategori ve sayfaları kurumsal yapınıza göre kolayca güncelleyin.</p></div>
                <a class="btn hb-btn-gold" href="<?php echo esc_url(home_url('/iletisim/')); ?>">Teklif Talebi Oluştur</a>
            </div>
        </div>
    </section>
</main>
<?php get_footer(); ?>
