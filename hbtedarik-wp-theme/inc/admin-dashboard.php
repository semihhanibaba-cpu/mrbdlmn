<?php
/** Premium admin experience for HB Tedarik. */

if (!defined('ABSPATH')) {
    exit;
}

function hbtedarik_admin_assets(string $hook): void
{
    if (strpos($hook, 'hbtedarik') !== false || $hook === 'index.php' || get_post_type() === 'hb_product') {
        wp_enqueue_style('hbtedarik-admin', HBTEDARIK_THEME_URI . '/assets/css/admin.css', [], HBTEDARIK_VERSION);
    }
}
add_action('admin_enqueue_scripts', 'hbtedarik_admin_assets');

function hbtedarik_dashboard_widget(): void
{
    wp_add_dashboard_widget('hbtedarik_dashboard', __('HB Tedarik Operasyon Paneli', 'hbtedarik'), 'hbtedarik_dashboard_widget_markup');
}
add_action('wp_dashboard_setup', 'hbtedarik_dashboard_widget');

function hbtedarik_dashboard_widget_markup(): void
{
    $product_count = wp_count_posts('hb_product');
    $published = isset($product_count->publish) ? (int) $product_count->publish : 0;
    $terms = wp_count_terms(['taxonomy' => 'hb_product_category', 'hide_empty' => false]);
    $terms = is_wp_error($terms) ? 0 : (int) $terms;
    ?>
    <div class="hb-admin-widget">
        <div class="hb-admin-stat"><strong><?php echo esc_html((string) $published); ?></strong><span><?php esc_html_e('Yayındaki Ürün', 'hbtedarik'); ?></span></div>
        <div class="hb-admin-stat"><strong><?php echo esc_html((string) $terms); ?></strong><span><?php esc_html_e('Kategori', 'hbtedarik'); ?></span></div>
        <div class="hb-admin-actions"><a class="button button-primary" href="<?php echo esc_url(admin_url('post-new.php?post_type=hb_product')); ?>"><?php esc_html_e('Yeni Ürün Ekle', 'hbtedarik'); ?></a><a class="button" href="<?php echo esc_url(admin_url('themes.php?page=hbtedarik-kurulum')); ?>"><?php esc_html_e('Kurulum Paneli', 'hbtedarik'); ?></a></div>
    </div>
    <?php
}

function hbtedarik_product_columns(array $columns): array
{
    $new = [];
    foreach ($columns as $key => $label) {
        $new[$key] = $label;
        if ($key === 'title') {
            $new['hb_sku'] = __('Kod', 'hbtedarik');
            $new['hb_unit'] = __('Birim', 'hbtedarik');
            $new['hb_featured'] = __('Öne Çıkan', 'hbtedarik');
        }
    }
    return $new;
}
add_filter('manage_hb_product_posts_columns', 'hbtedarik_product_columns');

function hbtedarik_product_column_content(string $column, int $post_id): void
{
    if ($column === 'hb_sku') {
        echo esc_html(get_post_meta($post_id, '_hb_sku', true) ?: '—');
    }
    if ($column === 'hb_unit') {
        echo esc_html(get_post_meta($post_id, '_hb_unit', true) ?: '—');
    }
    if ($column === 'hb_featured') {
        echo get_post_meta($post_id, '_hb_featured', true) ? '<span class="hb-admin-pill">Evet</span>' : '—';
    }
}
add_action('manage_hb_product_posts_custom_column', 'hbtedarik_product_column_content', 10, 2);
