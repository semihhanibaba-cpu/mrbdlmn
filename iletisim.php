<?php
session_start();
$pageTitle    = 'İletişim - HB Tedarik | Teklif Al ve İletişime Geç';
$metaDesc     = 'HB Tedarik ile iletişime geçin. Telefon, WhatsApp veya e-posta ile teklif alın. Kocaeli Dilovası\'nda kurumsal tedarik çözümleri.';
$canonicalUrl = "http://localhost/proje/iletisim.php";
require_once 'includes/functions.php';

$urunSlug = $_GET['urun'] ?? '';
$flash    = null;
$errors   = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Güvenlik doğrulaması başarısız. Lütfen tekrar deneyin.';
    } else {
        $name    = trim($_POST['name'] ?? '');
        $email   = trim($_POST['email'] ?? '');
        $phone   = trim($_POST['phone'] ?? '');
        $company = trim($_POST['company'] ?? '');
        $subject = trim($_POST['subject'] ?? '');
        $message = trim($_POST['message'] ?? '');

        if (!$name)    $errors[] = 'Ad Soyad zorunludur.';
        if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Geçerli bir e-posta adresi giriniz.';
        if (!$message) $errors[] = 'Mesaj zorunludur.';

        if (empty($errors)) {
            $saved = saveContactMessage([
                'name'    => $name,
                'email'   => $email,
                'phone'   => $phone,
                'company' => $company,
                'subject' => $subject,
                'message' => $message,
            ]);
            if ($saved) {
                setFlash('success', 'Mesajınız başarıyla iletildi. En kısa sürede size dönüş yapacağız.');
                header('Location: iletisim.php');
                exit;
            } else {
                $errors[] = 'Mesaj gönderilirken bir hata oluştu. Lütfen tekrar deneyin veya bizi arayın.';
            }
        }
    }
}

$flash = getFlash();

require_once 'includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="page-hero-content">
            <h1>İletişim</h1>
            <nav class="breadcrumb" aria-label="Konum">
                <a href="<?= SITE_URL ?>">Ana Sayfa</a>
                <i class="fas fa-chevron-right"></i>
                <span>İletişim</span>
            </nav>
        </div>
    </div>
</section>

<section class="section-pad" style="background:var(--gray-100);">
    <div class="container">
        <div class="contact-layout">
            <!-- İletişim Bilgileri -->
            <div class="contact-info-box">
                <h2 class="contact-info-title">Bizimle İletişime Geçin</h2>
                <p class="contact-info-desc">Kurumsal tedarik ihtiyaçlarınız için bize ulaşın. En kısa sürede size dönüş yapacağız.</p>

                <div class="contact-info-items">
                    <div class="contact-info-item">
                        <div class="ci-icon"><i class="fas fa-map-marker-alt"></i></div>
                        <div class="ci-text">
                            <h4>Adres</h4>
                            <p>Dilovası Organize Sanayi Bölgesi<br>Kocaeli / Türkiye</p>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <div class="ci-icon"><i class="fas fa-phone"></i></div>
                        <div class="ci-text">
                            <h4>Telefon</h4>
                            <p>
                                <a href="tel:+905457153277">+90 545 715 32 77</a><br>
                                <a href="tel:+905010160527">+90 501 016 05 27</a>
                            </p>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <div class="ci-icon"><i class="fab fa-whatsapp"></i></div>
                        <div class="ci-text">
                            <h4>WhatsApp</h4>
                            <a href="https://wa.me/905457153277" target="_blank" rel="noopener">+90 545 715 32 77</a>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <div class="ci-icon"><i class="fas fa-envelope"></i></div>
                        <div class="ci-text">
                            <h4>E-posta Adresleri</h4>
                            <div class="email-list">
                                <a href="mailto:info@hbtedarik.com">
                                    <i class="fas fa-at"></i> info@hbtedarik.com
                                    <span>Genel</span>
                                </a>
                                <a href="mailto:satis@hbtedarik.com">
                                    <i class="fas fa-at"></i> satis@hbtedarik.com
                                    <span>Satış</span>
                                </a>
                                <a href="mailto:satinalma@hbtedarik.com">
                                    <i class="fas fa-at"></i> satinalma@hbtedarik.com
                                    <span>Satın Alma</span>
                                </a>
                               
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <div class="ci-icon"><i class="fas fa-clock"></i></div>
                        <div class="ci-text">
                            <h4>Çalışma Saatleri</h4>
                            <p>Pazartesi - Cumartesi: 08:00 - 18:00<br>Pazar: Kapalı</p>
                        </div>
                    </div>
                </div>

                <!-- Hızlı Ulaşım -->
                <div style="margin-top:32px;">
                    <h3 style="font-size:16px;font-weight:700;color:var(--black);margin-bottom:16px;">Hızlı İletişim</h3>
                    <div style="display:flex;flex-direction:column;gap:10px;">
                        <a href="tel:+905457153277" class="btn btn-primary">
                            <i class="fas fa-phone"></i> +90 545 715 32 77
                        </a>
                        <a href="https://wa.me/905457153277" target="_blank" rel="noopener" class="btn btn-dark" style="background:#25D366;">
                            <i class="fab fa-whatsapp"></i> WhatsApp ile Yaz
                        </a>
                    </div>
                </div>
            </div>

            <!-- İletişim Formu -->
            <div class="contact-form-box">
                <h3 class="form-title">
                    <i class="fas fa-paper-plane" style="color:var(--primary);"></i>
                    Teklif / Mesaj Gönder
                </h3>

                <?php if ($flash): ?>
                <div class="alert alert-<?= e($flash['type']) ?>">
                    <i class="fas fa-<?= $flash['type'] === 'success' ? 'check-circle' : 'exclamation-circle' ?>"></i>
                    <?= e($flash['message']) ?>
                </div>
                <?php endif; ?>

                <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <div>
                        <i class="fas fa-exclamation-circle"></i>
                        <ul style="margin:4px 0 0 16px;">
                            <?php foreach ($errors as $err): ?>
                            <li><?= e($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
                <?php endif; ?>

                <form action="iletisim.php" method="post" id="contactForm" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= generateCsrf() ?>">

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="name">Ad Soyad <span class="required">*</span></label>
                            <input type="text" id="name" name="name" class="form-control" required
                                   value="<?= e($_POST['name'] ?? '') ?>" placeholder="Adınız Soyadınız">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="email">E-posta <span class="required">*</span></label>
                            <input type="email" id="email" name="email" class="form-control" required
                                   value="<?= e($_POST['email'] ?? '') ?>" placeholder="ornek@firma.com">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="phone">Telefon</label>
                            <input type="tel" id="phone" name="phone" class="form-control"
                                   value="<?= e($_POST['phone'] ?? '') ?>" placeholder="+90 5XX XXX XX XX">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="company">Firma / Kurum</label>
                            <input type="text" id="company" name="company" class="form-control"
                                   value="<?= e($_POST['company'] ?? '') ?>" placeholder="Firma Adı">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="subject">Konu</label>
                        <select id="subject" name="subject" class="form-control">
                            <option value="">-- Konu Seçin --</option>
                            <option value="Teklif Talebi" <?= ($_POST['subject'] ?? '') === 'Teklif Talebi' ? 'selected' : '' ?>>Teklif Talebi</option>
                            <?php if ($urunSlug): ?>
                            <option value="Ürün Teklifi: <?= e($urunSlug) ?>" selected>Ürün Teklifi</option>
                            <?php endif; ?>
                            <option value="Gıda Ürünleri" <?= ($_POST['subject'] ?? '') === 'Gıda Ürünleri' ? 'selected' : '' ?>>Gıda Ürünleri</option>
                            <option value="Ambalaj Ürünleri" <?= ($_POST['subject'] ?? '') === 'Ambalaj Ürünleri' ? 'selected' : '' ?>>Ambalaj Ürünleri</option>
                            <option value="Temizlik Ürünleri" <?= ($_POST['subject'] ?? '') === 'Temizlik Ürünleri' ? 'selected' : '' ?>>Temizlik Ürünleri</option>
                            <option value="Hırdavat & Teknik" <?= ($_POST['subject'] ?? '') === 'Hırdavat & Teknik' ? 'selected' : '' ?>>Hırdavat & Teknik</option>
                            <option value="Medikal Ürünler" <?= ($_POST['subject'] ?? '') === 'Medikal Ürünler' ? 'selected' : '' ?>>Medikal Ürünler</option>
                            <option value="Diğer" <?= ($_POST['subject'] ?? '') === 'Diğer' ? 'selected' : '' ?>>Diğer</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="message">Mesajınız <span class="required">*</span></label>
                        <textarea id="message" name="message" class="form-control" required rows="5"
                                  placeholder="İhtiyacınızı, sipariş miktarını veya sorularınızı buraya yazın..."><?= e($_POST['message'] ?? '') ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg" style="width:100%;justify-content:center;">
                        <i class="fas fa-paper-plane"></i> Mesajı Gönder
                    </button>
                    <p style="font-size:12px;color:var(--gray-600);margin-top:12px;text-align:center;">
                        <i class="fas fa-lock"></i> Bilgileriniz gizli tutulur. En kısa sürede size dönüş yapılacaktır.
                    </p>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Harita -->
<section class="map-section">
    <div class="map-wrap">
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3020.676072371899!2d29.54380207783132!3d40.791135032764714!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14cb230fa3354247%3A0xc103bd931c5251ca!2sHB%20Toptan%20Tedarik!5e0!3m2!1str!2str!4v1777913677292!5m2!1str!2str"
            width="100%"
            height="400"
            style="border:0;"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            title="HB Tedarik Konum - Kocaeli Dilovası">
        </iframe>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
