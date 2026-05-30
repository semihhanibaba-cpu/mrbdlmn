<?php
/**
 * HB Tedarik WordPress theme functions.
 *
 * @package HBTedarik
 */

if (!defined('ABSPATH')) {
    exit;
}

define('HBTEDARIK_VERSION', '2.0.0');
define('HBTEDARIK_THEME_URI', get_template_directory_uri());
define('HBTEDARIK_THEME_DIR', get_template_directory());

require_once HBTEDARIK_THEME_DIR . '/inc/template-tags.php';
require_once HBTEDARIK_THEME_DIR . '/inc/contact-form.php';
require_once HBTEDARIK_THEME_DIR . '/inc/starter-content.php';
require_once HBTEDARIK_THEME_DIR . '/inc/recommended-plugins.php';
require_once HBTEDARIK_THEME_DIR . '/inc/admin-dashboard.php';

function hbtedarik_setup(): void
{
    load_theme_textdomain('hbtedarik', HBTEDARIK_THEME_DIR . '/languages');

    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', [
        'height'      => 120,
        'width'       => 320,
        'flex-height' => true,
        'flex-width'  => true,
    ]);
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);
    add_theme_support('automatic-feed-links');
    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');

    register_nav_menus([
        'primary' => __('Ana Menü', 'hbtedarik'),
        'footer'  => __('Footer Menü', 'hbtedarik'),
    ]);

    add_image_size('hbtedarik-card', 720, 520, true);
    add_image_size('hbtedarik-hero', 1600, 900, true);
}
add_action('after_setup_theme', 'hbtedarik_setup');

function hbtedarik_enqueue_assets(): void
{
    wp_enqueue_style('hbtedarik-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Montserrat:wght@600;700;800&display=swap', [], null);
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css', [], '6.4.0');
    wp_enqueue_style('hbtedarik-style', get_stylesheet_uri(), ['hbtedarik-fonts', 'font-awesome'], HBTEDARIK_VERSION);

    wp_enqueue_script('hbtedarik-main', HBTEDARIK_THEME_URI . '/assets/js/main.js', [], HBTEDARIK_VERSION, true);
    wp_localize_script('hbtedarik-main', 'hbTedarik', [
        'productArchiveUrl' => get_post_type_archive_link('hb_product'),
    ]);
}
add_action('wp_enqueue_scripts', 'hbtedarik_enqueue_assets');

function hbtedarik_register_product_content(): void
{
    register_post_type('hb_product', [
        'labels' => [
            'name'               => __('Ürünler', 'hbtedarik'),
            'singular_name'      => __('Ürün', 'hbtedarik'),
            'add_new_item'       => __('Yeni Ürün Ekle', 'hbtedarik'),
            'edit_item'          => __('Ürünü Düzenle', 'hbtedarik'),
            'new_item'           => __('Yeni Ürün', 'hbtedarik'),
            'view_item'          => __('Ürünü Görüntüle', 'hbtedarik'),
            'search_items'       => __('Ürün Ara', 'hbtedarik'),
            'not_found'          => __('Ürün bulunamadı', 'hbtedarik'),
            'menu_name'          => __('Ürün Kataloğu', 'hbtedarik'),
        ],
        'public'       => true,
        'has_archive'  => 'urunler',
        'rewrite'      => ['slug' => 'urun'],
        'menu_icon'    => 'dashicons-products',
        'supports'     => ['title', 'editor', 'excerpt', 'thumbnail', 'custom-fields', 'page-attributes'],
        'show_in_rest' => true,
    ]);

    register_taxonomy('hb_product_category', ['hb_product'], [
        'labels' => [
            'name'          => __('Ürün Kategorileri', 'hbtedarik'),
            'singular_name' => __('Ürün Kategorisi', 'hbtedarik'),
            'menu_name'     => __('Kategoriler', 'hbtedarik'),
        ],
        'public'            => true,
        'hierarchical'      => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'rewrite'           => ['slug' => 'kategori'],
    ]);
}
add_action('init', 'hbtedarik_register_product_content');

function hbtedarik_register_meta(): void
{
    $fields = [
        '_hb_sku'      => 'string',
        '_hb_unit'     => 'string',
        '_hb_featured' => 'boolean',
        '_hb_lead_time' => 'string',
        '_hb_package'  => 'string',
    ];

    foreach ($fields as $key => $type) {
        register_post_meta('hb_product', $key, [
            'type'              => $type,
            'single'            => true,
            'show_in_rest'      => true,
            'sanitize_callback' => $type === 'boolean' ? 'rest_sanitize_boolean' : 'sanitize_text_field',
            'auth_callback'     => static fn() => current_user_can('edit_posts'),
        ]);
    }
}
add_action('init', 'hbtedarik_register_meta');

function hbtedarik_add_product_metabox(): void
{
    add_meta_box('hb_product_details', __('Ürün Detayları', 'hbtedarik'), 'hbtedarik_product_metabox_markup', 'hb_product', 'side');
}
add_action('add_meta_boxes', 'hbtedarik_add_product_metabox');

function hbtedarik_product_metabox_markup(WP_Post $post): void
{
    wp_nonce_field('hb_product_details', 'hb_product_details_nonce');
    $sku      = get_post_meta($post->ID, '_hb_sku', true);
    $unit     = get_post_meta($post->ID, '_hb_unit', true);
    $featured = (bool) get_post_meta($post->ID, '_hb_featured', true);
    ?>
    <p><label for="hb_sku"><strong><?php esc_html_e('Ürün Kodu', 'hbtedarik'); ?></strong></label></p>
    <input class="widefat" type="text" id="hb_sku" name="hb_sku" value="<?php echo esc_attr($sku); ?>">
    <p><label for="hb_unit"><strong><?php esc_html_e('Birim', 'hbtedarik'); ?></strong></label></p>
    <input class="widefat" type="text" id="hb_unit" name="hb_unit" value="<?php echo esc_attr($unit); ?>" placeholder="Koli, paket, adet">
    <?php $lead_time = get_post_meta($post->ID, '_hb_lead_time', true); $package = get_post_meta($post->ID, '_hb_package', true); ?>
    <p><label for="hb_lead_time"><strong><?php esc_html_e('Termin', 'hbtedarik'); ?></strong></label></p>
    <input class="widefat" type="text" id="hb_lead_time" name="hb_lead_time" value="<?php echo esc_attr($lead_time); ?>" placeholder="24-48 saat">
    <p><label for="hb_package"><strong><?php esc_html_e('Paketleme', 'hbtedarik'); ?></strong></label></p>
    <input class="widefat" type="text" id="hb_package" name="hb_package" value="<?php echo esc_attr($package); ?>" placeholder="Koli / paket / palet">
    <p><label><input type="checkbox" name="hb_featured" value="1" <?php checked($featured); ?>> <?php esc_html_e('Ana sayfada öne çıkar', 'hbtedarik'); ?></label></p>
    <?php
}

function hbtedarik_save_product_metabox(int $post_id): void
{
    if (!isset($_POST['hb_product_details_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['hb_product_details_nonce'])), 'hb_product_details')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    update_post_meta($post_id, '_hb_sku', isset($_POST['hb_sku']) ? sanitize_text_field(wp_unslash($_POST['hb_sku'])) : '');
    update_post_meta($post_id, '_hb_unit', isset($_POST['hb_unit']) ? sanitize_text_field(wp_unslash($_POST['hb_unit'])) : '');
    update_post_meta($post_id, '_hb_featured', isset($_POST['hb_featured']) ? '1' : '0');
    update_post_meta($post_id, '_hb_lead_time', isset($_POST['hb_lead_time']) ? sanitize_text_field(wp_unslash($_POST['hb_lead_time'])) : '');
    update_post_meta($post_id, '_hb_package', isset($_POST['hb_package']) ? sanitize_text_field(wp_unslash($_POST['hb_package'])) : '');
}
add_action('save_post_hb_product', 'hbtedarik_save_product_metabox');

function hbtedarik_customize_register(WP_Customize_Manager $wp_customize): void
{
    $wp_customize->add_section('hb_contact', [
        'title'    => __('HB Tedarik İletişim Bilgileri', 'hbtedarik'),
        'priority' => 35,
    ]);

    $settings = [
        'phone'    => ['+90 545 715 32 77', __('Telefon', 'hbtedarik')],
        'email'    => ['info@hbtedarik.com', __('E-posta', 'hbtedarik')],
        'whatsapp' => ['905457153277', __('WhatsApp numarası', 'hbtedarik')],
        'address'  => ['Dilovası / Kocaeli', __('Adres', 'hbtedarik')],
        'hours'    => ['Pzt - Cmt: 08:00 - 18:00', __('Çalışma saatleri', 'hbtedarik')],
    ];

    foreach ($settings as $key => [$default, $label]) {
        $setting_id = "hbtedarik_{$key}";
        $wp_customize->add_setting($setting_id, [
            'default'           => $default,
            'sanitize_callback' => 'sanitize_text_field',
        ]);
        $wp_customize->add_control($setting_id, [
            'label'   => $label,
            'section' => 'hb_contact',
            'type'    => 'text',
        ]);
    }
}
add_action('customize_register', 'hbtedarik_customize_register');

function hbtedarik_activation(): void
{
    hbtedarik_register_product_content();
    hbtedarik_create_starter_content();
    flush_rewrite_rules();
}
add_action('after_switch_theme', 'hbtedarik_activation');

function hbtedarik_deactivation(): void
{
    flush_rewrite_rules();
}
add_action('switch_theme', 'hbtedarik_deactivation');
