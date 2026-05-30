<?php
$pageTitle    = 'Hakkımızda - Hanibaba Gıda Sanayi ve Tic. Ltd. Şti. | HB Tedarik';
$metaDesc     = 'Kocaeli Dilovası\'nda 20 yılı aşkın tecrübesiyle fabrikalara, hastanelere ve kamu kurumlarına kurumsal tedarik hizmeti sunan Hanibaba Gıda Sanayi ve Tic. Ltd. Şti. hakkında bilgi edinin.';
$canonicalUrl = "http://localhost/proje/hakkimizda.php";
require_once 'includes/header.php';
?>

<!-- Sayfa Hero -->
<section class="page-hero">
    <div class="container">
        <div class="page-hero-content">
            <h1>Hakkımızda</h1>
            <nav class="breadcrumb" aria-label="Konum">
                <a href="<?= SITE_URL ?>">Ana Sayfa</a>
                <i class="fas fa-chevron-right"></i>
                <span>Hakkımızda</span>
            </nav>
        </div>
    </div>
</section>

<!-- Şirket Hikayesi -->
<section class="about-story section-pad">
    <div class="container">
        <div class="about-story-grid">
            <div class="story-text" data-animate>
                <span class="section-label">Hikayemiz</span>
                <h2>20 Yılı Aşkın Tecrübe,<br>Güçlü Bir Altyapı</h2>

<p>Hanibaba Gıda Sanayi ve Ticaret Limited Şirketi, Adem Anlazuk ve Hayrettin Anlazuk tarafından yaklaşık 20 yıl önce Kocaeli Dilovası'nda kurulmuş olup, ticari faaliyetlerini bugün çok daha güçlü bir yapıya kavuşturmuştur.</p>

<p>Bugün <strong>5 adet market</strong> işletmekte ve 1 yönetim merkezi & depo tesisimizle bölgenin en güçlü tedarikçilerinden biri olarak hizmet vermekteyiz. Kurumsal alanda ise fabrikalara, şirketlere, hastanelere ve kamu kurumlarına <strong>gıda, ambalaj, temizlik, hırdavat ve medikal ürün</strong> tedariği yapıyoruz.</p>

<p>Kaliteli ürünleri uygun fiyatlarla, zamanında teslim etme anlayışımız sayesinde yüzlerce kurumsal müşterinin güvenilir tedarik partneri haline geldik.</p>

                <div class="milestones">
                    <div class="milestone">
                        <div class="milestone-year">2004</div>
                        <div class="milestone-text">
                            <h4>Kuruluş</h4>
                            <p>Kocaeli Dilovası'nda ilk marketimizi açarak ticari hayatımıza başladık.</p>
                        </div>
                    </div>
                    <div class="milestone">
                        <div class="milestone-year">2013</div>
                        <div class="milestone-text">
                            <h4>Büyüme</h4>
                            <p>Market ağımızı genişleterek 3 şubeye ulaştık. Kurumsal tedarik hizmetlerine başladık.</p>
                        </div>
                    </div>
                    <div class="milestone">
                        <div class="milestone-year">2014</div>
                        <div class="milestone-text">
                            <h4>Kurumsal Kimlik</h4>
                            <p>Hanibaba Gıda Sanayi ve Tic. Ltd. Şti. ünvanıyla tescillenerek kurumsal kimliğimizi kazandık.</p>
                        </div>
                    </div>
                    <div class="milestone">
                        <div class="milestone-year">2024</div>
                        <div class="milestone-text">
                            <h4>Güçlü Yapı</h4>
                            <p>5 market, yönetim merkezi ve depomuzla bölgenin önde gelen tedarikçisi olduk.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div data-animate data-delay="200">
                <img src="https://images.pexels.com/photos/3184418/pexels-photo-3184418.jpeg?auto=compress&cs=tinysrgb&w=800"
                     alt="HB Tedarik Ekip" style="border-radius:var(--radius-lg);box-shadow:var(--shadow-xl);" loading="lazy">
                <div style="margin-top:24px;background:var(--primary-xlight);border-radius:var(--radius-lg);padding:24px;border-left:4px solid var(--primary);">
                    <h4 style="font-size:17px;font-weight:700;color:var(--black);margin-bottom:8px;">Neden Bizi Tercih Edin?</h4>
                    <ul style="margin:0;">
                        <?php
                        $reasons = [
                            '20+ yıllık sektör deneyimi',
                            'Kocaeli Dilovası\'nda güçlü yerel varlık',
                            '5 market + geniş depo kapasitesi',
                            'Fabrika, hastane ve kamu kurumlarına özel çözümler',
                            'Hızlı ve güvenilir teslimat',
                            '5 farklı ürün kategorisinde tek kaynak'
                        ];
                        foreach ($reasons as $r): ?>
                        <li style="display:flex;align-items:center;gap:8px;padding:7px 0;font-size:14px;color:var(--gray-700);border-bottom:1px solid var(--gray-200);">
                            <i class="fas fa-check" style="color:var(--primary);"></i> <?= $r ?>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Değerlerimiz -->
<section class="values-section section-pad">
    <div class="container">
        <div class="section-header" data-animate>
            <span class="section-label">Değerlerimiz</span>
            <h2 class="section-title">Temel <span>Değerlerimiz</span></h2>
        </div>
        <div class="values-grid">
            <div class="value-card" data-animate>
                <div class="value-icon"><i class="fas fa-handshake"></i></div>
                <h3>Güvenilirlik</h3>
                <p>Her koşulda müşterilerimize karşı şeffaf, dürüst ve güvenilir davranmayı temel ilkemiz kabul ediyoruz.</p>
            </div>
            <div class="value-card" data-animate data-delay="100">
                <div class="value-icon"><i class="fas fa-medal"></i></div>
                <h3>Kalite</h3>
                <p>Tedarik ettiğimiz her ürünün kalite standartlarını titizlikle kontrol ederek müşterilerimize en iyisini sunuyoruz.</p>
            </div>
            <div class="value-card" data-animate data-delay="200">
                <div class="value-icon"><i class="fas fa-shipping-fast"></i></div>
                <h3>Hız & Zamanlılık</h3>
                <p>Söz verdiğimiz teslimat sürelerine uymak, operasyonel verimliliğimizin göstergesidir.</p>
            </div>
            <div class="value-card" data-animate data-delay="300">
                <div class="value-icon"><i class="fas fa-users"></i></div>
                <h3>Müşteri Odaklılık</h3>
                <p>Her müşterimizin özel ihtiyaçlarını anlayarak kişiselleştirilmiş çözümler geliştiriyoruz.</p>
            </div>
        </div>
    </div>
</section>

<!-- Marketlerimiz -->
<section class="markets-section section-pad">
    <div class="container">
        <div class="section-header" data-animate>
            <span class="section-label">Altyapımız</span>
            <h2 class="section-title">Marketlerimiz &<br><span>Tesislerimiz</span></h2>
            <p class="section-desc">Kocaeli Dilovası bölgesindeki güçlü fiziksel altyapımızla lojistik kapasitemizi sürekli artırıyoruz.</p>
        </div>


<div class="market-card" data-animate data-delay="400">
                <i class="fas fa-warehouse"></i>
                <h4>Yönetim Merkezi & Depo</h4>
                <p>Kurumsal Tedarik Deposu</p>
            </div>

        <div class="markets-grid">
            <div class="market-card" data-animate>
                <i class="fas fa-store"></i>
                <h4>HANİBABA Market 1</h4>
                <p>Belediye Meydan</p>
            </div>
            <div class="market-card" data-animate data-delay="80">
                <i class="fas fa-store"></i>
                <h4>HANİBABA Market 2</h4>
                <p>Dilovası Merkez</p>
            </div>
            <div class="market-card" data-animate data-delay="160">
                <i class="fas fa-store"></i>
                <h4>HANİBABA Market 3</h4>
                <p>Dilovası Diliskelesi</p>
            </div>
            <div class="market-card" data-animate data-delay="240">
                <i class="fas fa-store"></i>
                <h4>HANİBABA Market 4</h4>
                <p>İstiklal Caddesi</p>
            </div>
            <div class="market-card" data-animate data-delay="320">
                <i class="fas fa-store"></i>
                <h4>HANİBABA Market 5</h4>
                <p>Kayapınar Şubesi</p>
            </div>


   <div class="market-card" data-animate data-delay="320">
                <i class="fas fa-store"></i>
                <h4>HANİBABA Market Gebze</h4>
                <p>Yakında...</p>
            </div>


   <div class="market-card" data-animate data-delay="320">
                <i class="fas fa-store"></i>
                <h4>HANİBABA Market Çayırova</h4>
                <p>Yakında...</p>
            </div>


   <div class="market-card" data-animate data-delay="320">
                <i class="fas fa-store"></i>
                <h4>HANİBABA Market İzmit</h4>
                <p>Yakında...</p>
            </div>





            
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-section">
    <div class="container">
        <div class="cta-content" data-animate>
            <h2 class="cta-title">Kurumsal İş Birliği İçin<br>Bize Ulaşın</h2>
            <p class="cta-desc">20 yıllık tecrübemizi ve geniş ürün yelpazemizi sizin için kullanmaya hazırız.</p>
            <div class="cta-actions">
                <a href="iletisim.php" class="btn btn-white btn-lg">
                    <i class="fas fa-paper-plane"></i> İletişime Geç
                </a>
                <a href="urunler.php" class="btn btn-outline" style="color:#fff;border-color:rgba(255,255,255,.5);">
                    <i class="fas fa-box-open"></i> Ürünlerimiz
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
