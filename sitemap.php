<?php
header('Content-Type: application/xml; charset=utf-8');
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';

$db = getDB();
$baseUrl = 'https://www.hbtedarik.com';

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">

    <!-- Ana Sayfalar -->
    <url>
        <loc><?= $baseUrl ?>/</loc>
        <changefreq>weekly</changefreq>
        <priority>1.0</priority>
    </url>
    <url>
        <loc><?= $baseUrl ?>/hakkimizda.php</loc>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>
    <url>
        <loc><?= $baseUrl ?>/hizmetler.php</loc>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>
    <url>
        <loc><?= $baseUrl ?>/urunler.php</loc>
        <changefreq>weekly</changefreq>
        <priority>0.9</priority>
    </url>
    <url>
        <loc><?= $baseUrl ?>/iletisim.php</loc>
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
    </url>

    <!-- Kategoriler -->
    <?php $categories = getCategories(); foreach ($categories as $cat): ?>
    <url>
        <loc><?= $baseUrl ?>/kategori.php?slug=<?= e($cat['slug']) ?></loc>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
    </url>
    <?php endforeach; ?>

    <!-- Ürünler -->
    <?php
    $products = $db->query("SELECT slug, updated_at, image FROM products WHERE is_active = 1 ORDER BY updated_at DESC")->fetchAll();
    foreach ($products as $p):
    ?>
    <url>
        <loc><?= $baseUrl ?>/urun.php?slug=<?= e($p['slug']) ?></loc>
        <lastmod><?= date('Y-m-d', strtotime($p['updated_at'])) ?></lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.7</priority>
        <?php if ($p['image'] && file_exists(UPLOAD_DIR . 'products/' . $p['image'])): ?>
        <image:image>
            <image:loc><?= UPLOAD_URL ?>products/<?= e($p['image']) ?></image:loc>
        </image:image>
        <?php endif; ?>
    </url>
    <?php endforeach; ?>

</urlset>
