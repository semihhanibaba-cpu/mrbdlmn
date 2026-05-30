<?php
/** Starter content for one-click premium theme setup. */

if (!defined('ABSPATH')) {
    exit;
}

function hbtedarik_create_starter_content(): void
{
    if (get_option('hbtedarik_starter_content_created')) {
        return;
    }

    $pages = [
        'hakkimizda' => [
            'title'   => 'Hakkımızda',
            'content' => '<h2>Kurumsal tedarikte güven, hız ve sürdürülebilirlik.</h2><p>Hanibaba Gıda Sanayi ve Tic. Ltd. Şti. olarak 20 yılı aşkın saha tecrübemizle Kocaeli ve çevresindeki fabrikalara, hastanelere, kamu kurumlarına ve zincir işletmelere profesyonel tedarik çözümleri sunuyoruz.</p><p>Satın alma süreçlerini yalnızca ürün teslimatı olarak değil; ihtiyaç analizi, muadil ürün planlama, termin kontrolü, düzenli sevkiyat ve satış sonrası raporlama olarak ele alıyoruz.</p><h3>Neden HB Tedarik?</h3><ul><li>Çok kategorili ürün tedariği</li><li>Kurumsal teklif ve faturalandırma</li><li>Planlı sevkiyat ve stok sürekliliği</li><li>Tek noktadan iletişim ve hızlı operasyon</li></ul>',
        ],
        'hizmetler' => [
            'title'   => 'Hizmetler',
            'content' => '<h2>Uçtan uca tedarik yönetimi</h2><p>İşletmenizin sarf ve operasyonel ihtiyaçlarını kategori bazlı analiz eder, satın alma ekibinizi rahatlatan düzenli bir tedarik modeli kurarız.</p><h3>Hizmet Başlıkları</h3><ul><li>Kurumsal ürün tedariği</li><li>Periyodik sevkiyat planlama</li><li>Toplu alım tekliflendirme</li><li>Çok lokasyonlu teslimat organizasyonu</li><li>Ürün muadili ve maliyet optimizasyonu</li></ul>',
        ],
        'sektorler' => [
            'title'   => 'Sektörler',
            'content' => '<h2>Farklı kurum tiplerine özel tedarik modeli</h2><p>Fabrika, hastane, kamu kurumu, okul, market ve zincir işletmeler için farklı ürün grupları ve sevkiyat ritimleri planlarız.</p><ul><li>Fabrika ve üretim tesisleri</li><li>Hastane ve sağlık kurumları</li><li>Kamu kurumları</li><li>Zincir market ve şubeli işletmeler</li><li>Endüstriyel mutfak ve yemekhaneler</li></ul>',
        ],
        'kalite' => [
            'title'   => 'Kalite Politikamız',
            'content' => '<h2>Kalite kontrolü satın alma sürecinin merkezindedir.</h2><p>Tedarik edilen ürünlerde izlenebilirlik, doğru ürün kodu, uygun paketleme, zamanında teslimat ve sürdürülebilir tedarikçi ilişkisi ana kalite kriterlerimizdir.</p><p>Ürün grupları kurum ihtiyaçlarına göre marka, kalite standardı, paketleme ve termin bakımından değerlendirilir.</p>',
        ],
        'sss' => [
            'title'   => 'Sık Sorulan Sorular',
            'content' => '<h2>Nasıl teklif alırım?</h2><p>İletişim formundan ürün listenizi gönderebilir veya WhatsApp üzerinden hızlıca ulaşabilirsiniz.</p><h2>Periyodik sevkiyat yapıyor musunuz?</h2><p>Evet. Kurum tüketim ritmine göre haftalık, aylık veya proje bazlı sevkiyat planı hazırlanır.</p><h2>Çok lokasyonlu teslimat mümkün mü?</h2><p>Evet. Şube, depo veya farklı departmanlara göre teslimat organizasyonu yapılabilir.</p>',
        ],
        'iletisim' => [
            'title'   => 'İletişim',
            'content' => '<p>Teklif almak veya ürün kataloğu hakkında bilgi istemek için formu doldurun.</p>[hb_contact_form]',
        ],
        'katalog' => [
            'title'   => 'Katalog',
            'content' => '<p>Ürün kataloğumuz ve kurumsal tedarik çözümlerimiz hakkında detaylı bilgi için ürünler sayfasını inceleyebilir veya teklif talebi oluşturabilirsiniz.</p>',
        ],
    ];

    foreach ($pages as $slug => $page) {
        if (!get_page_by_path($slug)) {
            wp_insert_post([
                'post_title'   => $page['title'],
                'post_name'    => $slug,
                'post_content' => $page['content'],
                'post_status'  => 'publish',
                'post_type'    => 'page',
            ]);
        }
    }

    $terms = [
        'Gıda Ürünleri'      => ['gida-urunleri', 'Kurumsal mutfak, yemekhane ve toplu tüketim için temel gıda çözümleri.'],
        'Ambalaj Ürünleri'   => ['ambalaj-urunleri', 'Sevkiyat, üretim ve depolama süreçlerine uygun ambalaj tedariği.'],
        'Temizlik Ürünleri'  => ['temizlik-urunleri', 'Endüstriyel hijyen, sarf temizlik ve profesyonel bakım ürünleri.'],
        'Hırdavat Ürünleri'  => ['hirdavat-urunleri', 'Bakım-onarım, üretim destek ve teknik sarf ihtiyaçları.'],
        'Medikal Malzemeler' => ['medikal-malzemeler', 'Sağlık, hijyen ve koruyucu sarf ürün grupları.'],
        'Ofis ve Sarf'       => ['ofis-sarf', 'Kurum içi günlük operasyonu destekleyen ofis ve sarf ürünleri.'],
    ];

    foreach ($terms as $name => [$slug, $description]) {
        if (!term_exists($slug, 'hb_product_category')) {
            wp_insert_term($name, 'hb_product_category', ['slug' => $slug, 'description' => $description]);
        }
    }

    if (!get_posts(['post_type' => 'hb_product', 'posts_per_page' => 1, 'fields' => 'ids'])) {
        $products = [
            ['Endüstriyel Gıda Tedarik Paketi', 'gida-urunleri', 'Toplu tüketim ve kurumsal mutfak ihtiyaçları için planlı gıda ürünleri.', 'GIDA-PRO-001', 'Koli / Paket', '24-48 saat'],
            ['Koli, Streç ve Ambalaj Paketi', 'ambalaj-urunleri', 'Depolama, sevkiyat ve üretim hatları için ambalaj çözümleri.', 'AMB-PRO-001', 'Koli / Palet', '24-72 saat'],
            ['Profesyonel Hijyen Seti', 'temizlik-urunleri', 'Fabrika, hastane ve ofis alanları için sarf temizlik ve hijyen paketi.', 'TEM-PRO-001', 'Koli', '24-48 saat'],
            ['Bakım Onarım Hırdavat Paketi', 'hirdavat-urunleri', 'Teknik ekiplerin günlük bakım-onarım süreçleri için yardımcı ürünler.', 'HIR-PRO-001', 'Adet / Set', '48 saat'],
            ['Medikal Sarf ve Koruyucu Ürün Paketi', 'medikal-malzemeler', 'Kurumların günlük kullanımına uygun medikal sarf ve koruyucu ürünler.', 'MED-PRO-001', 'Koli / Paket', '24-72 saat'],
            ['Ofis Operasyon Sarf Paketi', 'ofis-sarf', 'Kurum içi operasyonlarda düzenli tüketilen ofis ve yardımcı sarf ürünleri.', 'OFS-PRO-001', 'Paket', '48 saat'],
            ['Çok Lokasyonlu Şube Tedarik Paketi', 'ambalaj-urunleri', 'Şubeli işletmeler için merkezi teklif ve lokasyon bazlı teslimat planı.', 'SUBE-PRO-001', 'Planlı teslimat', 'Proje bazlı'],
            ['Kamu Kurumu Toplu Alım Paketi', 'temizlik-urunleri', 'Şeffaf tekliflendirme ve düzenli sevkiyat gerektiren kamu alımlarına uygun çözüm.', 'KAMU-PRO-001', 'Toplu alım', 'Proje bazlı'],
        ];

        foreach ($products as [$title, $term_slug, $excerpt, $sku, $unit, $lead_time]) {
            $post_id = wp_insert_post([
                'post_title'   => $title,
                'post_content' => '<p>' . esc_html($excerpt) . '</p><p>Bu ürün/çözüm paketi kurumsal ihtiyaçlara göre marka, adet, teslimat adresi ve tüketim periyodu dikkate alınarak tekliflendirilir.</p><ul><li>Kurumsal teklif ve faturalandırma</li><li>Planlı sevkiyat</li><li>Muadil ürün önerisi</li></ul>',
                'post_excerpt' => $excerpt,
                'post_status'  => 'publish',
                'post_type'    => 'hb_product',
            ]);
            if (!is_wp_error($post_id)) {
                wp_set_object_terms($post_id, $term_slug, 'hb_product_category');
                update_post_meta($post_id, '_hb_sku', $sku);
                update_post_meta($post_id, '_hb_unit', $unit);
                update_post_meta($post_id, '_hb_lead_time', $lead_time);
                update_post_meta($post_id, '_hb_package', $unit);
                update_post_meta($post_id, '_hb_featured', '1');
            }
        }
    }

    $front = get_page_by_path('anasayfa');
    if (!$front) {
        $front_id = wp_insert_post([
            'post_title'   => 'Ana Sayfa',
            'post_name'    => 'anasayfa',
            'post_content' => '',
            'post_status'  => 'publish',
            'post_type'    => 'page',
        ]);
        if (!is_wp_error($front_id)) {
            update_option('show_on_front', 'page');
            update_option('page_on_front', $front_id);
        }
    }

    hbtedarik_create_default_menus();
    update_option('hbtedarik_starter_content_created', 1);
}

function hbtedarik_create_default_menus(): void
{
    $locations = get_theme_mod('nav_menu_locations', []);
    $primary_id = wp_create_nav_menu('HB Tedarik Ana Menü');
    if (!is_wp_error($primary_id)) {
        $items = ['Ana Sayfa' => home_url('/'), 'Hakkımızda' => home_url('/hakkimizda/'), 'Ürünler' => get_post_type_archive_link('hb_product'), 'Hizmetler' => home_url('/hizmetler/'), 'Sektörler' => home_url('/sektorler/'), 'İletişim' => home_url('/iletisim/')];
        foreach ($items as $title => $url) {
            wp_update_nav_menu_item($primary_id, 0, ['menu-item-title' => $title, 'menu-item-url' => $url, 'menu-item-status' => 'publish', 'menu-item-type' => 'custom']);
        }
        $locations['primary'] = $primary_id;
    }

    $footer_id = wp_create_nav_menu('HB Tedarik Footer Menü');
    if (!is_wp_error($footer_id)) {
        $items = ['Kalite Politikamız' => home_url('/kalite/'), 'Sık Sorulan Sorular' => home_url('/sss/'), 'Katalog' => home_url('/katalog/'), 'İletişim' => home_url('/iletisim/')];
        foreach ($items as $title => $url) {
            wp_update_nav_menu_item($footer_id, 0, ['menu-item-title' => $title, 'menu-item-url' => $url, 'menu-item-status' => 'publish', 'menu-item-type' => 'custom']);
        }
        $locations['footer'] = $footer_id;
    }

    set_theme_mod('nav_menu_locations', $locations);
}
