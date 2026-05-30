<?php
$pageTitle    = 'Hizmetler - HB Tedarik | Kurumsal Tedarik Hizmetleri';
$metaDesc     = 'HB Tedarik kurumsal hizmetleri: Fabrikalara, hastanelere ve kamu kurumlarına toplu gıda, ambalaj, temizlik, hırdavat ve medikal ürün tedariği. Kocaeli Dilovası.';
$canonicalUrl = "http://localhost/proje/hizmetler.php";
require_once 'includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="page-hero-content">
            <h1>Hizmetlerimiz</h1>
            <nav class="breadcrumb" aria-label="Konum">
                <a href="<?= SITE_URL ?>">Ana Sayfa</a>
                <i class="fas fa-chevron-right"></i>
                <span>Hizmetler</span>
            </nav>
        </div>
    </div>
</section>

<!-- Hizmetler -->
<section class="section-pad" style="background:var(--gray-100);">
    <div class="container">
        <div class="section-header" data-animate>
            <span class="section-label">Hizmetlerimiz</span>
            <h2 class="section-title">Kurumsal <span>Tedarik Çözümleri</span></h2>
            <p class="section-desc">Firmamız, kurumsal müşterilerine kapsamlı tedarik hizmetleri sunmaktadır. İhtiyaçlarınıza göre özelleştirilmiş çözümler üretiyoruz.</p>
        </div>
        <div class="services-hero-grid">
            <div class="service-card" data-animate>
                <div class="service-icon"><i class="fas fa-utensils"></i></div>
                <h3>Gıda Tedariği</h3>
                <p>Fabrikalara, hastanelere ve kurumsal işletmelere yönelik toplu gıda alım ve tedarik hizmetleri.</p>
                <ul>
                    <li><i class="fas fa-check"></i> Toplu kuru gıda alımı</li>
                    <li><i class="fas fa-check"></i> Ambalajlı gıda ürünleri</li>
                    <li><i class="fas fa-check"></i> İçecek ve tüketim malzemeleri</li>
                    <li><i class="fas fa-check"></i> Özelleştirilmiş sipariş</li>
                </ul>
            </div>
            <div class="service-card" data-animate data-delay="100">
                <div class="service-icon"><i class="fas fa-box"></i></div>
                <h3>Ambalaj Tedariği</h3>
                <p>Endüstriyel üretim ve lojistik süreçleriniz için her türlü ambalaj malzemesi tedariği.</p>
                <ul>
                    <li><i class="fas fa-check"></i> Koli ve karton kutu</li>
                    <li><i class="fas fa-check"></i> Naylon ve poşet</li>
                    <li><i class="fas fa-check"></i> Streç film ve bandrol</li>
                    <li><i class="fas fa-check"></i> Bant ve etiket</li>
                </ul>
            </div>
            <div class="service-card" data-animate data-delay="200">
                <div class="service-icon"><i class="fas fa-spray-can"></i></div>
                <h3>Temizlik Ürünleri</h3>
                <p>Fabrika, hastane ve kamu kurumları için profesyonel hijyen ve temizlik malzemeleri.</p>
                <ul>
                    <li><i class="fas fa-check"></i> Endüstriyel deterjanlar</li>
                    <li><i class="fas fa-check"></i> Dezenfektanlar</li>
                    <li><i class="fas fa-check"></i> Hijyen malzemeleri</li>
                    <li><i class="fas fa-check"></i> Temizlik ekipmanları</li>
                </ul>
            </div>
            <div class="service-card" data-animate>
                <div class="service-icon"><i class="fas fa-wrench"></i></div>
                <h3>Hırdavat & Teknik</h3>
                <p>Endüstriyel hırdavat, bağlantı elemanları ve teknik malzeme tedariği.</p>
                <ul>
                    <li><i class="fas fa-check"></i> Vida, somun, civata</li>
                    <li><i class="fas fa-check"></i> El aletleri</li>
                    <li><i class="fas fa-check"></i> Bağlantı elemanları</li>
                    <li><i class="fas fa-check"></i> İş güvenliği malzemeleri</li>
                </ul>
            </div>
            <div class="service-card" data-animate data-delay="100">
                <div class="service-icon"><i class="fas fa-heartbeat"></i></div>
                <h3>Medikal Ürünler</h3>
                <p>Hastaneler ve sağlık kuruluşları için medikal sarf malzemeleri ve ekipman tedariği.</p>
                <ul>
                    <li><i class="fas fa-check"></i> Medikal sarf malzemeleri</li>
                    <li><i class="fas fa-check"></i> Kişisel koruyucu ekipman</li>
                    <li><i class="fas fa-check"></i> Hijyen malzemeleri</li>
                    <li><i class="fas fa-check"></i> CE belgeli ürünler</li>
                </ul>
            </div>
            <div class="service-card" data-animate data-delay="200">
                <div class="service-icon"><i class="fas fa-truck"></i></div>
                <h3>Lojistik & Teslimat</h3>
                <p>Güçlü depo ve lojistik altyapımızla sipariş ettiğiniz ürünleri zamanında teslim ediyoruz.</p>
                <ul>
                    <li><i class="fas fa-check"></i> Bölgesel hızlı teslimat</li>
                    <li><i class="fas fa-check"></i> Düzenli teslimat planlaması</li>
                    <li><i class="fas fa-check"></i> Güvenli ambalajlama</li>
                    <li><i class="fas fa-check"></i> Stok yönetimi desteği</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Çalışma Süreci -->
<section class="process-section section-pad">
    <div class="container">
        <div class="section-header" data-animate>
            <span class="section-label">Nasıl Çalışıyoruz?</span>
            <h2 class="section-title">Sipariş <span>Süreci</span></h2>
        </div>
        <div class="process-grid">
            <div class="process-step" data-animate>
                <div class="process-num">1</div>
                <h3>Talep & İletişim</h3>
                <p>Telefon, WhatsApp veya iletişim formu üzerinden ihtiyacınızı belirtin.</p>
            </div>
            <div class="process-step" data-animate data-delay="100">
                <div class="process-num">2</div>
                <h3>Teklif Hazırlama</h3>
                <p>İhtiyaçlarınıza göre en uygun ürün ve fiyat teklifini hazırlıyoruz.</p>
            </div>
            <div class="process-step" data-animate data-delay="200">
                <div class="process-num">3</div>
                <h3>Onay & Sipariş</h3>
                <p>Teklifi onayladıktan sonra siparişiniz hazırlanmaya başlanır.</p>
            </div>
            <div class="process-step" data-animate data-delay="300">
                <div class="process-num">4</div>
                <h3>Teslimat</h3>
                <p>Siparişiniz belirlenen tarihte güvenle teslim edilir.</p>
            </div>
        </div>
    </div>
</section>

<!-- Hizmet Verilen Sektörler -->
<section class="clients-section section-pad">
    <div class="container">
        <div class="section-header" data-animate>
            <span class="section-label">Müşterilerimiz</span>
            <h2 class="section-title">Hizmet Verdiğimiz <span>Sektörler</span></h2>
        </div>
        <div class="clients-types-grid">
            <div class="client-type-card" data-animate>
                <i class="fas fa-industry"></i>
                <h4>Fabrikalar & Üretim Tesisleri</h4>
            </div>
            <div class="client-type-card" data-animate data-delay="80">
                <i class="fas fa-hospital"></i>
                <h4>Hastaneler & Klinikler</h4>
            </div>
            <div class="client-type-card" data-animate data-delay="160">
                <i class="fas fa-university"></i>
                <h4>Kamu Kurumları</h4>
            </div>
            <div class="client-type-card" data-animate data-delay="240">
                <i class="fas fa-building"></i>
                <h4>Şirketler & Ofisler</h4>
            </div>
            <div class="client-type-card" data-animate data-delay="320">
                <i class="fas fa-hotel"></i>
                <h4>Oteller & Tesisler</h4>
            </div>
            <div class="client-type-card" data-animate data-delay="400">
                <i class="fas fa-graduation-cap"></i>
                <h4>Eğitim Kurumları</h4>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-section">
    <div class="container">
        <div class="cta-content" data-animate>
            <h2 class="cta-title">Hizmetlerimiz Hakkında<br>Daha Fazla Bilgi Alın</h2>
            <p class="cta-desc">Kurumunuzun ihtiyaçlarını bize iletin, size en uygun çözümü sunalım.</p>
            <div class="cta-actions">
                <a href="iletisim.php" class="btn btn-white btn-lg">
                    <i class="fas fa-paper-plane"></i> Teklif İste
                </a>
                <a href="tel:+905457153277" class="btn btn-outline" style="color:#fff;border-color:rgba(255,255,255,.5);">
                    <i class="fas fa-phone"></i> +90 545 715 32 77
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
