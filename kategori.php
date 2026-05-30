<?php
require_once 'includes/functions.php';

$slug = trim($_GET['slug'] ?? '');
$category = $slug ? getCategoryBySlug($slug) : null;

if (!$category) {
    header('Location: urunler.php');
    exit;
}

$pageTitle    = e($category['name']) . ' - HB Tedarik Ürünleri';
$metaDesc     = $category['meta_description'] ?: $category['description'];
$canonicalUrl = SITE_URL . '/kategori.php?slug=' . $slug;

$page    = max(1, (int)($_GET['page'] ?? 1));
$perPage = 12;
$offset  = ($page - 1) * $perPage;

$db = getDB();
$totalStmt = $db->prepare("SELECT COUNT(*) FROM products WHERE category_id = ? AND is_active = 1");
$totalStmt->execute([$category['id']]);
$total = (int)$totalStmt->fetchColumn();

$products = getProductsByCategory($category['id'], $perPage, $offset);

require_once 'includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="page-hero-content">
            <h1><?= e($category['name']) ?></h1>
            <nav class="breadcrumb" aria-label="Konum">
                <a href="<?= SITE_URL ?>">Ana Sayfa</a>
                <i class="fas fa-chevron-right"></i>
                <a href="urunler.php">Ürünler</a>
                <i class="fas fa-chevron-right"></i>
                <span><?= e($category['name']) ?></span>
            </nav>
        </div>
    </div>
</section>

<?php if ($category['description']): ?>
<div style="background:var(--primary-xlight);padding:24px 0;">
    <div class="container">
        <p style="font-size:16px;color:var(--gray-700);max-width:800px;"><?= e($category['description']) ?></p>
    </div>
</div>
<?php endif; ?>

<section class="products-page section-pad">
    <div class="container">
        <div class="products-layout">
            <aside class="sidebar">
                <div class="sidebar-title">Kategoriler</div>
                <div class="sidebar-cats">
                    <a href="urunler.php" class="sidebar-cat-link">
                        <span><i class="fas fa-th-large"></i> Tüm Ürünler</span>
                    </a>
                    <?php foreach (getCategories() as $cat): ?>
                    <a href="kategori.php?slug=<?= e($cat['slug']) ?>"
                       class="sidebar-cat-link <?= $cat['id'] == $category['id'] ? 'active' : '' ?>">
                        <span><i class="fas <?= e($cat['icon'] ?? 'fa-tag') ?>"></i> <?= e($cat['name']) ?></span>
                    </a>
                    <?php endforeach; ?>
                </div>
                <div style="margin-top:24px;background:var(--primary-xlight);border-radius:var(--radius);padding:20px;border-left:4px solid var(--primary);">
                    <h4 style="font-size:14px;font-weight:700;color:var(--black);margin-bottom:8px;">Teklif Almak İster Misiniz?</h4>
                    <p style="font-size:13px;color:var(--gray-600);margin-bottom:12px;">Kurumsal fiyatlandırma için bize ulaşın.</p>
                    <a href="iletisim.php" class="btn btn-primary btn-sm" style="width:100%;justify-content:center;">
                        <i class="fas fa-paper-plane"></i> Teklif Al
                    </a>
                </div>
            </aside>
            <div class="products-main">
                <div class="products-toolbar">
                    <div class="products-count"><strong><?= $total ?></strong> ürün</div>
                </div>
                <?php if (empty($products)): ?>
                <div class="empty-state">
                    <i class="fas fa-box-open"></i>
                    <h3>Bu kategoride henüz ürün bulunmuyor</h3>
                    <p>Yakında yeni ürünler eklenecektir. İhtiyacınız için bizimle iletişime geçin.</p>
                    <a href="iletisim.php" class="btn btn-primary" style="margin-top:16px;">İletişime Geç</a>
                </div>
                <?php else: ?>
                <div class="products-grid">
                    <?php foreach ($products as $i => $product): ?>
                    <div class="product-card" data-animate data-delay="<?= ($i % 3) * 80 ?>">
                        <a href="urun.php?slug=<?= e($product['slug']) ?>" class="product-card-img">
                            <img src="<?= e(productImage($product['image'])) ?>"
                                 alt="<?= e($product['name']) ?>" loading="lazy">
                        </a>
                        <div class="product-card-body">
                            <div class="product-cat-label"><?= e($product['category_name'] ?? '') ?></div>
                            <h2 class="product-card-title" style="font-size:15px;">
                                <a href="urun.php?slug=<?= e($product['slug']) ?>"><?= e($product['name']) ?></a>
                            </h2>
                            <p class="product-card-desc"><?= e(truncate($product['short_description'] ?? $product['description'] ?? '', 100)) ?></p>
                            <div class="product-card-footer">
                                <a href="urun.php?slug=<?= e($product['slug']) ?>" class="product-card-link">
                                    Detaylar <i class="fas fa-arrow-right"></i>
                                </a>
                                <a href="iletisim.php?urun=<?= e($product['slug']) ?>" class="product-inquiry-btn">Teklif Al</a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?= paginate($total, $perPage, $page, 'kategori.php?slug=' . $slug) ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
