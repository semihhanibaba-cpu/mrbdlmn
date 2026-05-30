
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












<section class="page-hero">
    <div class="container">
        <div class="page-hero-content animate-in">
            <nav class="breadcrumb">
                <a href="index.php">Anasayfa</a>
                <i class="fas fa-chevron-right"></i>
                <span>Ürün Kataloğu</span>
            </nav>
            <h1>Ürün <span class="text-primary">Kataloglarımız</span></h1>
        </div>
    </div>
</section>

<section class="section-pad">
    <div class="container">
        <div class="about-grid">
            <div class="about-img-wrap" data-animate>
                <div class="about-img-main" style="background: var(--primary-xlight); display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-file-pdf" style="font-size: 120px; color: var(--primary);"></i>
                </div>
                <div class="about-img-badge">
                    <div class="badge-num">2026</div>
                    <div class="badge-label">Güncel Katalog</div>
                </div>
            </div>

            <div class="about-content" data-animate data-delay="200">
                <div class="section-header">
                    <span class="section-label">HB TEDARİK ÇÖZÜMLERİ</span>
                    <h2 class="section-title">İhtiyacınız Olan Tüm Ürünler <span>Tek Bir Dosyada</span></h2>
                </div>
                <p class="section-desc" style="text-align: left; margin: 0 0 20px 0;">
                    Geniş ürün yelpazemizi, teknik detayları ve sektörel çözümlerimizi içeren 2024 yılı güncel ürün kataloğumuz yayınlanmıştır. Projelerinizde size rehberlik edecek tüm detaylara bu katalogdan ulaşabilirsiniz.
                </p>
                
                <div class="about-features">
                    <div class="about-feature">
                        <div class="feature-icon"><i class="fas fa-check"></i></div>
                        <div class="feature-text">
                            <h4>Teknik Spesifikasyonlar</h4>
                            <p>Tüm ürünlerin ölçü, malzeme ve kullanım detayları.</p>
                        </div>
                    </div>
                    <div class="about-feature">
                        <div class="feature-icon"><i class="fas fa-sync"></i></div>
                        <div class="feature-text">
                            <h4>Sürekli Güncel İçerik</h4>
                            <p>Stoklarımıza yeni eklenen en modern çözümler.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container">
        <div class="cta-content" data-animate>
            <h2 class="cta-title">Kataloğumuzu Hemen İndirin</h2>
            <p class="cta-desc">İnternet bağlantınız olmasa bile ürünlerimizi incelemek için PDF formatındaki kataloğumuzu bilgisayarınıza veya telefonunuza indirebilirsiniz.</p>
            
            <div class="cta-actions">
                <a href="katalog-2024.pdf" download class="btn btn-white btn-lg">
                    <i class="fas fa-download"></i> Kataloğu İndir (PDF)
                </a>
                <a href="iletisim.php" class="btn btn-outline btn-lg" style="border-color: white; color: white;">
                    <i class="fas fa-paper-plane"></i> Özel Teklif Alın
                </a>
            </div>
            <p style="color: rgba(255,255,255,0.6); margin-top: 20px; font-size: 14px;">
                Dosya Boyutu: ~12.5 MB | Son Güncelleme: 10 Mayıs 2026
            </p>
        </div>
    </div>
</section>

<section class="section-pad-sm why-us">
    <div class="container">
        <div class="why-grid">
            <div class="why-card" data-animate>
                <div class="why-num">01</div>
                <h3>Çevreci Yaklaşım</h3>
                <p>Dijital kataloğumuzu kullanarak kağıt israfını önlememize yardımcı olduğunuz için teşekkür ederiz.</p>
            </div>
            <div class="why-card" data-animate data-delay="100">
                <div class="why-num">02</div>
                <h3>Hızlı Erişim</h3>
                <p>Katalog içerisindeki QR kodları okutarak ürünlerin web sayfasındaki canlı stok durumuna ulaşabilirsiniz.</p>
            </div>
            <div class="why-card" data-animate data-delay="200">
                <div class="why-num">03</div>
                <h3>Sektörel Çözümler</h3>
                <p>Sadece ürün değil, uygulama alanlarına göre optimize edilmiş paket sistemlerimizi inceleyin.</p>
            </div>
        </div>
    </div>
</section>















<?php require_once 'includes/footer.php'; ?>