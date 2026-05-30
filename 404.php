<?php
http_response_code(404);
$pageTitle = '404 - Sayfa Bulunamadı | HB Tedarik';
$metaDesc  = 'Aradığınız sayfa bulunamadı. HB Tedarik ana sayfasına dönebilirsiniz.';
require_once 'includes/header.php';
?>

<section class="section-pad" style="min-height:60vh;display:flex;align-items:center;">
    <div class="container">
        <div style="text-align:center;max-width:480px;margin:0 auto;">
            <div style="font-family:var(--font-heading);font-size:120px;font-weight:800;color:var(--primary-xlight);line-height:1;">404</div>
            <h1 style="font-size:28px;font-weight:700;color:var(--black);margin-bottom:12px;">Sayfa Bulunamadı</h1>
            <p style="font-size:16px;color:var(--gray-600);margin-bottom:32px;">Aradığınız sayfa mevcut değil veya taşınmış olabilir.</p>
            <div style="display:flex;gap:12px;justify-content:center;">
                <a href="<?= SITE_URL ?>" class="btn btn-primary"><i class="fas fa-home"></i> Ana Sayfaya Dön</a>
                <a href="iletisim.php" class="btn btn-outline"><i class="fas fa-envelope"></i> İletişim</a>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
