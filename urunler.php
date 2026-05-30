<?php
$pageTitle    = 'Ürünler - HB Tedarik | Gıda, Ambalaj, Temizlik, Hırdavat, Medikal';
$metaDesc     = 'HB Tedarik ürün kataloğu. Kurumsal tedarik için gıda, ambalaj, temizlik, hırdavat ve medikal ürünler. Fabrikalara, hastanelere ve kamu kurumlarına toplu satış.';
$canonicalUrl = "http://localhost/proje/urunler.php";
require_once 'includes/header.php';

$db = getDB();
$q       = trim($_GET['q'] ?? '');
$catSlug = trim($_GET['kategori'] ?? '');
$page    = max(1, (int)($_GET['page'] ?? 1));
$perPage = 12;
$offset  = ($page - 1) * $perPage;

$selectedCat = null;
if ($catSlug) $selectedCat = getCategoryBySlug($catSlug);

// Ürünleri getir
$where = ["p.is_active = 1"];
$params = [];

if ($q) {
    $where[] = "(p.name LIKE ? OR p.description LIKE ? OR p.short_description LIKE ?)";
    $like = '%' . $q . '%';
    $params = array_merge($params, [$like, $like, $like]);
}
if ($selectedCat) {
    $where[] = "p.category_id = ?";
    $params[] = $selectedCat['id'];
}

$whereStr = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$countSql = "SELECT COUNT(*) FROM products p $whereStr";
$stmt = $db->prepare($countSql);
$stmt->execute($params);
$totalProducts = (int)$stmt->fetchColumn();

$sql = "SELECT p.*, c.name as category_name, c.slug as category_slug
        FROM products p LEFT JOIN categories c ON p.category_id = c.id
        $whereStr ORDER BY p.is_featured DESC, p.sort_order ASC, p.name ASC
        LIMIT $perPage OFFSET $offset";
$stmt = $db->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

$categories = getCategories();
?>

<section class="page-hero">
    <div class="container">
        <div class="page-hero-content">
            <h1><?= $selectedCat ? e($selectedCat['name']) : ($q ? 'Arama: ' . e($q) : 'Tüm Ürünler') ?></h1>
            <nav class="breadcrumb" aria-label="Konum">
                <a href="<?= SITE_URL ?>">Ana Sayfa</a>
                <i class="fas fa-chevron-right"></i>
                <?php if ($selectedCat): ?>
                    <a href="urunler.php">Ürünler</a>
                    <i class="fas fa-chevron-right"></i>
                    <span><?= e($selectedCat['name']) ?></span>
                <?php else: ?>
                    <span>Ürünler</span>
                <?php endif; ?>
            </nav>
        </div>
    </div>
</section>

<section class="products-page section-pad">
    <div class="container">
        <div class="products-layout">
            <!-- Sidebar -->
            <aside class="sidebar">
                <!-- Arama -->
                <div class="sidebar-search">
                    <form action="urunler.php" method="get">
                        <div class="search-box">
                            <input type="text" name="q" value="<?= e($q) ?>" placeholder="Ürün ara..." id="productSearchSidebar">
                            <button type="submit" aria-label="Ara"><i class="fas fa-search"></i></button>
                        </div>
                    </form>
                </div>

                <!-- Kategoriler -->
                <div class="sidebar-title">Kategoriler</div>
                <div class="sidebar-cats">
                    <a href="urunler.php" class="sidebar-cat-link <?= (!$selectedCat && !$q) ? 'active' : '' ?>">
                        <span><i class="fas fa-th-large"></i> Tüm Ürünler</span>
                    </a>
                    <?php foreach ($categories as $cat):
                        $cCount = $db->prepare("SELECT COUNT(*) FROM products WHERE category_id = ? AND is_active = 1");
                        $cCount->execute([$cat['id']]);
                        $cnt = $cCount->fetchColumn();
                    ?>
                    <a href="urunler.php?kategori=<?= e($cat['slug']) ?>"
                       class="sidebar-cat-link <?= ($selectedCat && $selectedCat['id'] == $cat['id']) ? 'active' : '' ?>">
                        <span><i class="fas <?= e($cat['icon'] ?? 'fa-tag') ?>"></i> <?= e($cat['name']) ?></span>
                        <span class="sidebar-cat-count"><?= $cnt ?></span>
                    </a>
                    <?php endforeach; ?>
                </div>

                <!-- İletişim Kutusu -->
                <div style="margin-top:24px;background:var(--primary-xlight);border-radius:var(--radius);padding:20px;border-left:4px solid var(--primary);">
                    <h4 style="font-size:14px;font-weight:700;color:var(--black);margin-bottom:8px;">Toplu Alım?</h4>
                    <p style="font-size:13px;color:var(--gray-600);margin-bottom:12px;">Kurumsal fiyat için hemen arayın.</p>
                    <a href="tel:+905457153277" class="btn btn-primary btn-sm" style="width:100%;justify-content:center;">
                        <i class="fas fa-phone"></i> Ara
                    </a>
                </div>
            </aside>

            <!-- Ana İçerik -->
            <div class="products-main">
                <div class="products-toolbar">
                    <div class="products-count">
                        <strong><?= $totalProducts ?></strong> ürün bulundu
                        <?php if ($q): ?> &mdash; "<em><?= e($q) ?></em>" araması<?php endif; ?>
                    </div>
                </div>

                <?php if (empty($products)): ?>
                <div class="empty-state">
                    <i class="fas fa-search"></i>
                    <h3>Ürün Bulunamadı</h3>
                    <p>Aradığınız kriterlere uygun ürün bulunamadı.</p>
                    <a href="urunler.php" class="btn btn-primary" style="margin-top:16px;">Tüm Ürünlere Dön</a>
                </div>
                <?php else: ?>
                <div class="products-grid">
                    <?php foreach ($products as $i => $product): ?>
                    <div class="product-card" data-animate data-delay="<?= ($i % 3) * 80 ?>">
                        <a href="urun.php?slug=<?= e($product['slug']) ?>" class="product-card-img">
                            <img src="<?= e(productImage($product['image'])) ?>"
                                 alt="<?= e($product['name']) ?>" loading="lazy">
                            <?php if ($product['is_featured']): ?>
                            <span class="product-badge">Öne Çıkan</span>
                            <?php endif; ?>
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
                <?= paginate($totalProducts, $perPage, $page, 'urunler.php?' . http_build_query(['q' => $q, 'kategori' => $catSlug])) ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
