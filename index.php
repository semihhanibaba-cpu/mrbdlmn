<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

?>

<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
$pageTitle    = 'HB Tedarik - Kurumsal Tedarik Çözümleri | Kocaeli Dilovası';
$metaDesc     = 'Hanibaba Gıda Sanayi ve Tic. Ltd. Şti. - 20 yıllık tecrübesiyle fabrikalara, hastanelere ve kamu kurumlarına gıda, ambalaj, temizlik, hırdavat ve medikal ürün tedariği. Kocaeli Dilovası.';
$metaKeywords = 'HB tedarik, kurumsal tedarik, gıda tedarik, ambalaj tedarik, temizlik ürünleri, medikal malzeme, Kocaeli tedarik, Dilovası tedarik, fabrika tedarik, hastane tedarik';
require_once 'includes/header.php';

$featuredProducts = getFeaturedProducts(8);
$categories = getCategories();
?>

<!-- Hero Bölümü -->
<section class="hero">
    <div class="hero-bg"></div>
    <div class="hero-shape"></div>
    <div class="container">
        <div class="hero-content">
            <div class="hero-badge" data-animate>
                <i class="fas fa-award"></i>
                20+ Yıllık Tecrübe &bull; Güvenilir Tedarikçi
            </div>
            <h1 class="hero-title" data-animate data-delay="100">
                Kurumsal <span class="highlight">Tedarik</span><br>
                Çözümleri
            </h1>
            <p class="hero-desc" data-animate data-delay="200">
                Fabrikalara, hastanelere ve kamu kurumlarına gıda, ambalaj, temizlik, hırdavat ve medikal ürün tedariğinde güvenilir çözüm ortağınız.
            </p>
            <div class="hero-actions" data-animate data-delay="300">
                <a href="urunler.php" class="btn btn-primary btn-lg">
                    <i class="fas fa-box-open"></i> Ürünleri İncele
                </a>
                <a href="iletisim.php" class="btn btn-outline" style="color:#fff;border-color:rgba(255,255,255,.5);">
                    <i class="fas fa-paper-plane"></i> Teklif Al
                </a>
            </div>











            <div class="hero-stats" data-animate data-delay="400">
                <div class="hero-stat-item">
                    <div class="hero-stat-num">20+</div>
                    <div class="hero-stat-label">Yıllık Tecrübe</div>
                </div>
                <div class="hero-stat-item">
                    <div class="hero-stat-num">5</div>
                    <div class="hero-stat-label">Market Şubesi</div>
                </div>
                <div class="hero-stat-item">
                    <div class="hero-stat-num">500+</div>
                    <div class="hero-stat-label">Kurumsal Müşteri</div>
                </div>
                <div class="hero-stat-item">
                    <div class="hero-stat-num">5</div>
                    <div class="hero-stat-label">Ürün Kategorisi</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Hizmet Bandı -->
<div class="services-strip">
    <div class="container" style="padding:0;max-width:100%;">
        <div class="services-strip-grid">
            <div class="strip-item">
                <i class="fas fa-utensils"></i>
                <div class="strip-item-text">
                    <div class="strip-item-title">Gıda</div>
                    <div class="strip-item-sub">Toplu Gıda Tedariği</div>
                </div>
            </div>
            <div class="strip-item">
                <i class="fas fa-box"></i>
                <div class="strip-item-text">
                    <div class="strip-item-title">Ambalaj</div>
                    <div class="strip-item-sub">Endüstriyel Ambalaj</div>
                </div>
            </div>
            <div class="strip-item">
                <i class="fas fa-spray-can"></i>
                <div class="strip-item-text">
                    <div class="strip-item-title">Temizlik</div>
                    <div class="strip-item-sub">Profesyonel Hijyen</div>
                </div>
            </div>
            <div class="strip-item">
                <i class="fas fa-wrench"></i>
                <div class="strip-item-text">
                    <div class="strip-item-title">Hırdavat</div>
                    <div class="strip-item-sub">Teknik Malzeme</div>
                </div>
            </div>
            <div class="strip-item">
                <i class="fas fa-heartbeat"></i>
                <div class="strip-item-text">
                    <div class="strip-item-title">Medikal</div>
                    <div class="strip-item-sub">Sağlık Malzemeleri</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Hakkımızda (Ana Sayfa) -->
<section class="about-home section-pad">
    <div class="container">
        <div class="about-grid">
            <div class="about-img-wrap" data-animate>
                <div class="about-img-main">
                    <img src="https://images.pexels.com/photos/3184465/pexels-photo-3184465.jpeg?auto=compress&cs=tinysrgb&w=800"
                         alt="HB Tedarik - Kurumsal Tedarik" loading="lazy">
                </div>
                <div class="about-img-badge">
                    <div class="badge-num">20+</div>
                    <div class="badge-label">Yıllık Deneyim</div>
                </div>
            </div>
            <div class="about-content">
                <div class="section-header" data-animate>
                    <span class="section-label">Hakkımızda</span>
                    <h2 class="section-title">Kocaeli'nin Güvenilir<br><span>Tedarik Partneri</span></h2>
                    <p class="section-desc">Hanibaba Gıda Sanayi ve Tic. Ltd. Şti. olarak Dilovası'nda yaklaşık 20 yıldır kurumsal tedarik alanında hizmet veriyoruz.</p>
                </div>
                <div class="about-features">
                    <div class="about-feature" data-animate data-delay="100">
                        <div class="feature-icon"><i class="fas fa-store"></i></div>
                        <div class="feature-text">
                            <h4>5 Market + Yönetim Deposu</h4>
                            <p>Kocaeli Dilovası bölgesinde 5 adet market ve 1 yönetim merkezi & depomuzla güçlü lojistik altyapımız mevcuttur.</p>
                        </div>
                    </div>
                    <div class="about-feature" data-animate data-delay="200">
                        <div class="feature-icon"><i class="fas fa-industry"></i></div>
                        <div class="feature-text">
                            <h4>Fabrika, Hastane & Kamu Kurumu</h4>
                            <p>Fabrikalara, hastanelere, kamu kurumlarına ve şirketlere özel kurumsal tedarik çözümleri sunuyoruz.</p>
                        </div>
                    </div>
                    <div class="about-feature" data-animate data-delay="300">
                        <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                        <div class="feature-text">
                            <h4>Güvenilir & Zamanında Teslimat</h4>
                            <p>Kaliteli ürünleri uygun fiyatlarla, zamanında teslim etmeyi taahhüt ediyoruz.</p>
                        </div>
                    </div>
                </div>
                <a href="hakkimizda.php" class="btn btn-primary" data-animate data-delay="400">
                    <i class="fas fa-arrow-right"></i> Daha Fazla Bilgi
                </a>
            </div>
        </div>
    </div>
</section>



<!-- Ürün Kategorileri -->
<section class="categories-section section-pad">
    <div class="container">
        <div class="section-header" data-animate>
            <span class="section-label">Ürün Kategorileri</span>
            <h2 class="section-title">Tedarik Ettiğimiz<br><span>Ürün Grupları</span></h2>
            <p class="section-desc">Gıdadan medikal ürünlere, ambalajdan hırdavata kadar geniş ürün yelpazemizle yanınızdayız.</p>
        </div>
        <div class="categories-grid">
            <?php foreach ($categories as $i => $cat): ?>
            <a href="kategori.php?slug=<?= e($cat['slug']) ?>" class="category-card" data-animate data-delay="<?= $i * 80 ?>">
                <div class="category-card-icon">
                    <i class="fas <?= e($cat['icon'] ?? 'fa-tag') ?>"></i>
                </div>
                <h3><?= e($cat['name']) ?></h3>
                <p><?= e(truncate($cat['description'] ?? '', 90)) ?></p>
                <span class="card-arrow">
                    Ürünleri İncele <i class="fas fa-arrow-right"></i>
                </span>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Öne Çıkan Ürünler -->
<?php if (!empty($featuredProducts)): ?>
<section class="products-section section-pad">
    <div class="container">
        <div class="section-header" data-animate>
            <span class="section-label">Öne Çıkan Ürünler</span>
            <h2 class="section-title">Popüler <span>Ürünlerimiz</span></h2>
        </div>
        <div class="products-grid">
            <?php foreach ($featuredProducts as $i => $product): ?>
            <div class="product-card" data-animate data-delay="<?= ($i % 4) * 80 ?>">
                <div class="product-card-img">
                    <img src="<?= e(productImage($product['image'])) ?>"
                         alt="<?= e($product['name']) ?>" loading="lazy">
                    <span class="product-badge">Öne Çıkan</span>
                </div>
                <div class="product-card-body">
                    <div class="product-cat-label"><?= e($product['category_name'] ?? '') ?></div>
                    <h3 class="product-card-title"><?= e($product['name']) ?></h3>
                    <p class="product-card-desc"><?= e(truncate($product['short_description'] ?? $product['description'] ?? '', 100)) ?></p>
                    <div class="product-card-footer">
                        <a href="urun.php?slug=<?= e($product['slug']) ?>" class="product-card-link">
                            Detaylar <i class="fas fa-arrow-right"></i>
                        </a>
                        <a href="iletisim.php?urun=<?= e($product['slug']) ?>" class="product-inquiry-btn">
                            Teklif Al
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center" style="margin-top:40px;" data-animate>
            <a href="urunler.php" class="btn btn-outline">
                <i class="fas fa-th-large"></i> Tüm Ürünleri Görüntüle
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Sayaçlar -->
<section class="counter-section">
    <div class="container">
        <div class="counter-grid">
            <div class="counter-item" data-animate>
                <div class="counter-num" data-target="20" data-suffix="+">20+</div>
                <div class="counter-label">Yıllık Tecrübe</div>
            </div>
            <div class="counter-item" data-animate data-delay="100">
                <div class="counter-num" data-target="500" data-suffix="+">500+</div>
                <div class="counter-label">Kurumsal Müşteri</div>
            </div>
            <div class="counter-item" data-animate data-delay="200">
                <div class="counter-num" data-target="5">5</div>
                <div class="counter-label">Market Şubesi</div>
            </div>
            <div class="counter-item" data-animate data-delay="300">
                <div class="counter-num" data-target="1000" data-suffix="+">1000+</div>
                <div class="counter-label">Ürün Çeşidi</div>
            </div>
        </div>
    </div>
</section>

<!-- Neden Biz -->
<section class="why-us section-pad">
    <div class="container">
        <div class="section-header" data-animate>
            <span class="section-label">Neden HB Tedarik?</span>
            <h2 class="section-title">Bizi Tercih Etmeniz İçin<br><span>Güçlü Nedenler</span></h2>
        </div>
        <div class="why-grid">
            <div class="why-card" data-animate>
                <div class="why-num">01</div>
                <h3>20 Yıllık Bölge Tecrübesi</h3>
                <p>Kocaeli Dilovası bölgesinde yaklaşık 20 yıldır ticaret yapıyoruz. Bölgeyi ve müşteri ihtiyaçlarını çok iyi biliyoruz.</p>
            </div>
            <div class="why-card" data-animate data-delay="100">
                <div class="why-num">02</div>
                <h3>Güçlü Lojistik Altyapı</h3>
                <p>5 market ve 1 yönetim merkezli depomuzla hızlı ve güvenilir teslimat garantisi veriyoruz.</p>
            </div>
            <div class="why-card" data-animate data-delay="200">
                <div class="why-num">03</div>
                <h3>Geniş Ürün Yelpazesi</h3>
                <p>Gıdadan medikal ürünlere, ambalajdan hırdavata 5 ana kategoride binlerce ürün çeşidiyle tek çözüm ortağınız.</p>
            </div>
            <div class="why-card" data-animate data-delay="300">
                <div class="why-num">04</div>
                <h3>Kurumsal Müşteri Odaklı</h3>
                <p>Fabrikalar, hastaneler ve kamu kurumları için özel fiyatlandırma, düzenli teslimat ve uzun vadeli iş birlikleri.</p>
            </div>
        </div>
    </div>
</section>

<!-- Hizmet Verdiğimiz Sektörler -->
<section class="section-pad" style="background:var(--white)">
    <div class="container">
        <div class="section-header" data-animate>
            <span class="section-label">Hizmet Verdiğimiz Sektörler</span>
            <h2 class="section-title">Kimler İçin <span>Tedarik Yapıyoruz?</span></h2>
        </div>
        <div class="clients-types-grid">
            <div class="client-type-card" data-animate>
                <i class="fas fa-industry"></i>
                <h4>Fabrikalar</h4>
            </div>
            <div class="client-type-card" data-animate data-delay="80">
                <i class="fas fa-hospital"></i>
                <h4>Hastaneler</h4>
            </div>
            <div class="client-type-card" data-animate data-delay="160">
                <i class="fas fa-university"></i>
                <h4>Kamu Kurumları</h4>
            </div>
            <div class="client-type-card" data-animate data-delay="240">
                <i class="fas fa-building"></i>
                <h4>Şirketler</h4>
            </div>
            <div class="client-type-card" data-animate data-delay="320">
                <i class="fas fa-hotel"></i>
                <h4>Oteller</h4>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-section">
    <div class="container">
        <div class="cta-content" data-animate>
            <h2 class="cta-title">Kurumsal Tedarik İçin<br>Hemen İletişime Geçin</h2>
            <p class="cta-desc">Fabrika, hastane veya kurumunuz için en uygun tedarik çözümünü birlikte belirleyelim.</p>
            <div class="cta-actions">
                <a href="iletisim.php" class="btn btn-white btn-lg">
                    <i class="fas fa-paper-plane"></i> Teklif Talep Et
                </a>
                <a href="tel:+905457153277" class="btn btn-outline" style="color:#fff;border-color:rgba(255,255,255,.5);">
                    <i class="fas fa-phone"></i> Hemen Ara
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
