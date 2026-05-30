<?php
require_once 'includes/functions.php';

$slug = trim($_GET['slug'] ?? '');
$product = $slug ? getProductBySlug($slug) : null;

if (!$product) {
    header('HTTP/1.0 404 Not Found');
    $pageTitle = '404 - Sayfa Bulunamadı | HB Tedarik';
    require_once 'includes/header.php';
    echo '<section class="section-pad"><div class="container"><div class="empty-state"><i class="fas fa-exclamation-triangle"></i><h3>Ürün Bulunamadı</h3><p>Aradığınız ürün mevcut değil veya kaldırılmış olabilir.</p><a href="urunler.php" class="btn btn-primary" style="margin-top:16px;">Ürünlere Dön</a></div></div></section>';
    require_once 'includes/footer.php';
    exit;
}

$pageTitle    = e($product['name']) . ' - HB Tedarik';
$metaDesc     = $product['meta_description'] ?: truncate($product['short_description'] ?: $product['description'] ?? '', 160);
$canonicalUrl = SITE_URL . '/urun.php?slug=' . $slug;
$ogImage      = productImage($product['image']);

// Aynı kategoriden ilgili ürünler
$db = getDB();
$relStmt = $db->prepare("SELECT p.*, c.name as category_name, c.slug as category_slug
                          FROM products p LEFT JOIN categories c ON p.category_id = c.id
                          WHERE p.category_id = ? AND p.id != ? AND p.is_active = 1
                          ORDER BY RAND() LIMIT 4");
$relStmt->execute([$product['category_id'], $product['id']]);
$related = $relStmt->fetchAll();

require_once 'includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="page-hero-content">
            <h1><?= e($product['name']) ?></h1>
            <nav class="breadcrumb" aria-label="Konum">
                <a href="<?= SITE_URL ?>">Ana Sayfa</a>
                <i class="fas fa-chevron-right"></i>
                <a href="urunler.php">Ürünler</a>
                <i class="fas fa-chevron-right"></i>
                <a href="kategori.php?slug=<?= e($product['category_slug']) ?>"><?= e($product['category_name']) ?></a>
                <i class="fas fa-chevron-right"></i>
                <span><?= e($product['name']) ?></span>
            </nav>
        </div>
    </div>
</section>

<!-- Schema.org Product -->
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Product",
    "name": "<?= e($product['name']) ?>",
    "description": "<?= e($metaDesc) ?>",
    "image": "<?= e($ogImage) ?>",
    "brand": {
        "@type": "Brand",
        "name": "<?= e($product['brand'] ?? 'HB Tedarik') ?>"
    },
    "offers": {
        "@type": "Offer",
        "availability": "https://schema.org/InStock",
        "seller": {
            "@type": "Organization",
            "name": "Hanibaba Gıda Sanayi ve Tic. Ltd. Şti."
        }
    }
}
</script>

<section class="section-pad" style="background:var(--white);">
    <div class="container">
        <div class="product-detail-layout">
            <!-- Ürün Görseli -->
            <div data-animate>
                <div class="product-img-main">
                    <?php if ($product['image'] && file_exists(UPLOAD_DIR . 'products/' . $product['image'])): ?>
                    <img src="<?= e(productImage($product['image'])) ?>"
                         alt="<?= e($product['name']) ?>" id="mainProductImg">
                    <?php else: ?>
                    <div class="no-image-placeholder" style="min-height:400px;">
                        <i class="fas fa-image"></i>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Ürün Bilgileri -->
            <div data-animate data-delay="150">
                <div class="product-detail-cat">
                    <a href="kategori.php?slug=<?= e($product['category_slug']) ?>">
                        <i class="fas fa-tag"></i> <?= e($product['category_name']) ?>
                    </a>
                </div>
                <h1 class="product-detail-title"><?= e($product['name']) ?></h1>

                <?php if ($product['short_description']): ?>
                <p class="product-detail-desc"><?= nl2br(e($product['short_description'])) ?></p>
                <?php endif; ?>

                <div class="product-detail-actions">
                    <a href="iletisim.php?urun=<?= e($product['slug']) ?>" class="btn btn-primary btn-lg">
                        <i class="fas fa-paper-plane"></i> Teklif Al / Sipariş Ver
                    </a>
                    <a href="tel:+905457153277" class="btn btn-outline">
                        <i class="fas fa-phone"></i> Hemen Ara
                    </a>
                    <a href="https://wa.me/905457153277?text=Merhaba, <?= urlencode($product['name']) ?> ürünü hakkında bilgi almak istiyorum."
                       target="_blank" rel="noopener" class="btn btn-dark">
                        <i class="fab fa-whatsapp"></i> WhatsApp
                    </a>
                </div>

                <!-- Meta Bilgiler -->
                <div class="product-meta-list">
                    <div class="product-meta-item">
                        <span class="product-meta-label">Kategori</span>
                        <span class="product-meta-value">
                            <a href="kategori.php?slug=<?= e($product['category_slug']) ?>" style="color:var(--primary);">
                                <?= e($product['category_name']) ?>
                            </a>
                        </span>
                    </div>
                    <?php if ($product['brand']): ?>
                    <div class="product-meta-item">
                        <span class="product-meta-label">Marka</span>
                        <span class="product-meta-value"><?= e($product['brand']) ?></span>
                    </div>
                    <?php endif; ?>
                    <?php if ($product['unit']): ?>
                    <div class="product-meta-item">
                        <span class="product-meta-label">Birim</span>
                        <span class="product-meta-value"><?= e($product['unit']) ?></span>
                    </div>
                    <?php endif; ?>
                    <div class="product-meta-item">
                        <span class="product-meta-label">Stok Durumu</span>
                        <span class="product-meta-value"><span class="badge badge-green">Mevcut</span></span>
                    </div>
                </div>

                <div style="margin-top:20px;background:var(--primary-xlight);border-radius:var(--radius);padding:16px;display:flex;gap:12px;align-items:flex-start;">
                    <i class="fas fa-info-circle" style="color:var(--primary);margin-top:2px;"></i>
                    <p style="font-size:13px;color:var(--gray-700);margin:0;">Fiyat bilgisi ve detaylı teklif için bize ulaşın. Kurumsal alımlar için özel fiyatlandırma sunulmaktadır.</p>
                </div>
            </div>
        </div>

        <!-- Ürün Açıklaması -->
        <?php if ($product['description']): ?>
        <div style="margin-top:64px;padding-top:48px;border-top:2px solid var(--gray-200);" data-animate>
            <h2 style="font-family:var(--font-heading);font-size:24px;font-weight:700;color:var(--black);margin-bottom:20px;">Ürün Hakkında</h2>
            <div style="font-size:15px;color:var(--gray-700);line-height:1.8;">
                <?= nl2br(e($product['description'])) ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- İlgili Ürünler -->
<?php if (!empty($related)): ?>
<section class="section-pad" style="background:var(--gray-100);">
    <div class="container">
        <div class="section-header" data-animate>
            <span class="section-label">Benzer Ürünler</span>
            <h2 class="section-title">İlgili <span>Ürünler</span></h2>
        </div>
        <div class="products-grid">
            <?php foreach ($related as $i => $rel): ?>
            <div class="product-card" data-animate data-delay="<?= $i * 80 ?>">
                <a href="urun.php?slug=<?= e($rel['slug']) ?>" class="product-card-img">
                    <img src="<?= e(productImage($rel['image'])) ?>" alt="<?= e($rel['name']) ?>" loading="lazy">
                </a>
                <div class="product-card-body">
                    <div class="product-cat-label"><?= e($rel['category_name']) ?></div>
                    <h3 class="product-card-title" style="font-size:15px;"><?= e($rel['name']) ?></h3>
                    <p class="product-card-desc"><?= e(truncate($rel['short_description'] ?? $rel['description'] ?? '', 80)) ?></p>
                    <div class="product-card-footer">
                        <a href="urun.php?slug=<?= e($rel['slug']) ?>" class="product-card-link">Detaylar <i class="fas fa-arrow-right"></i></a>
                        <a href="iletisim.php?urun=<?= e($rel['slug']) ?>" class="product-inquiry-btn">Teklif Al</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
