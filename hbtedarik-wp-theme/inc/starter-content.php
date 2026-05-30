<?php
/** Starter content for one-click theme setup. */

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
            'content' => '<p>Hanibaba Gıda Sanayi ve Tic. Ltd. Şti. olarak 20 yılı aşkın saha tecrübemizle Kocaeli ve çevresindeki fabrikalara, hastanelere, kamu kurumlarına ve zincir işletmelere güvenilir tedarik çözümleri sunuyoruz.</p><p>Gıda, ambalaj, temizlik, hırdavat ve medikal ürün gruplarında hızlı teklif, düzenli sevkiyat ve sürdürülebilir iş ortaklığı yaklaşımıyla çalışıyoruz.</p>',
        ],
        'hizmetler' => [
            'title'   => 'Hizmetler',
            'content' => '<h2>Kurumsal Tedarik Yönetimi</h2><p>İhtiyaç analizinden tekliflendirmeye, stok planlamadan teslimata kadar uçtan uca tedarik süreci yönetiyoruz.</p><h2>Düzenli Sevkiyat</h2><p>İşletmenizin tüketim ritmine uygun periyodik sevkiyat planları oluşturuyoruz.</p>',
        ],
        'iletisim' => [
            'title'   => 'İletişim',
            'content' => '<p>Teklif almak veya ürün kataloğu hakkında bilgi istemek için formu doldurun.</p>[hb_contact_form]',
        ],
        'katalog' => [
            'title'   => 'Katalog',
            'content' => '<p>Ürün kataloğumuz ve kurumsal tedarik çözümlerimiz hakkında detaylı bilgi için bizimle iletişime geçebilirsiniz.</p>',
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
        'Gıda Ürünleri'      => 'gida-urunleri',
        'Ambalaj Ürünleri'   => 'ambalaj-urunleri',
        'Temizlik Ürünleri'  => 'temizlik-urunleri',
        'Hırdavat Ürünleri'  => 'hirdavat-urunleri',
        'Medikal Malzemeler' => 'medikal-malzemeler',
    ];

    foreach ($terms as $name => $slug) {
        if (!term_exists($slug, 'hb_product_category')) {
            wp_insert_term($name, 'hb_product_category', ['slug' => $slug]);
        }
    }

    if (!get_posts(['post_type' => 'hb_product', 'posts_per_page' => 1, 'fields' => 'ids'])) {
        $products = [
            ['Endüstriyel Gıda Tedariki', 'gida-urunleri', 'Toplu tüketim ve kurumsal mutfak ihtiyaçları için güvenilir gıda ürünleri.', 'GIDA-001'],
            ['Koli ve Ambalaj Çözümleri', 'ambalaj-urunleri', 'Sevkiyat, depolama ve üretim hatları için ambalaj ürünleri.', 'AMB-001'],
            ['Profesyonel Temizlik Sarfı', 'temizlik-urunleri', 'Fabrika, hastane ve ofis alanları için sarf temizlik ürünleri.', 'TEM-001'],
            ['İşletme Hırdavat Ürünleri', 'hirdavat-urunleri', 'Bakım-onarım süreçleri için temel hırdavat ve yardımcı malzemeler.', 'HIR-001'],
            ['Medikal Sarf Malzemeler', 'medikal-malzemeler', 'Kurumların günlük kullanımına uygun medikal sarf ürünleri.', 'MED-001'],
        ];

        foreach ($products as [$title, $term_slug, $excerpt, $sku]) {
            $post_id = wp_insert_post([
                'post_title'   => $title,
                'post_content' => '<p>' . esc_html($excerpt) . '</p><p>Detaylı fiyat, termin ve sevkiyat bilgisi için teklif isteyebilirsiniz.</p>',
                'post_excerpt' => $excerpt,
                'post_status'  => 'publish',
                'post_type'    => 'hb_product',
            ]);
            if (!is_wp_error($post_id)) {
                wp_set_object_terms($post_id, $term_slug, 'hb_product_category');
                update_post_meta($post_id, '_hb_sku', $sku);
                update_post_meta($post_id, '_hb_unit', 'Teklif ile');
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

    update_option('hbtedarik_starter_content_created', 1);
}
