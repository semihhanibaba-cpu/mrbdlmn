<?php
/** Template helpers for HB Tedarik theme. */

if (!defined('ABSPATH')) {
    exit;
}

function hbtedarik_option(string $key, string $default = ''): string
{
    return (string) get_theme_mod('hbtedarik_' . $key, $default);
}

function hbtedarik_phone_href(): string
{
    return preg_replace('/[^0-9+]/', '', hbtedarik_option('phone', '+90 545 715 32 77'));
}

function hbtedarik_whatsapp_href(): string
{
    return preg_replace('/\D/', '', hbtedarik_option('whatsapp', '905457153277'));
}

function hbtedarik_logo(): void
{
    if (has_custom_logo()) {
        the_custom_logo();
        return;
    }

    printf(
        '<img src="%s" alt="%s" class="site-logo">',
        esc_url(HBTEDARIK_THEME_URI . '/assets/img/logo.png'),
        esc_attr(get_bloginfo('name'))
    );
}

function hbtedarik_product_terms(int $post_id = 0): string
{
    $terms = get_the_terms($post_id ?: get_the_ID(), 'hb_product_category');
    if (empty($terms) || is_wp_error($terms)) {
        return '';
    }

    return esc_html($terms[0]->name);
}

function hbtedarik_get_featured_products(int $limit = 8): WP_Query
{
    return new WP_Query([
        'post_type'      => 'hb_product',
        'posts_per_page' => $limit,
        'meta_key'       => '_hb_featured',
        'meta_value'     => '1',
        'orderby'        => ['menu_order' => 'ASC', 'title' => 'ASC'],
    ]);
}

function hbtedarik_section_header(string $eyebrow, string $title, string $description = ''): void
{
    ?>
    <div class="section-header" data-animate>
        <?php if ($eyebrow) : ?><span class="section-eyebrow"><?php echo esc_html($eyebrow); ?></span><?php endif; ?>
        <h2 class="section-title"><?php echo wp_kses_post($title); ?></h2>
        <?php if ($description) : ?><p class="section-desc"><?php echo esc_html($description); ?></p><?php endif; ?>
    </div>
    <?php
}

function hbtedarik_fallback_menu(): void
{
    $items = [
        home_url('/') => 'Ana Sayfa',
        home_url('/hakkimizda/') => 'Hakkımızda',
        get_post_type_archive_link('hb_product') => 'Ürünler',
        home_url('/hizmetler/') => 'Hizmetler',
        home_url('/iletisim/') => 'İletişim',
    ];
    echo '<ul class="nav-menu" id="navMenu">';
    foreach ($items as $url => $label) {
        printf('<li><a class="nav-link" href="%s">%s</a></li>', esc_url($url), esc_html($label));
    }
    echo '</ul>';
}

function hbtedarik_footer_fallback_menu(): void
{
    echo '<ul class="footer-links">';
    foreach (['Hakkımızda' => '/hakkimizda/', 'Ürünler' => '/urunler/', 'Hizmetler' => '/hizmetler/', 'İletişim' => '/iletisim/'] as $label => $path) {
        printf('<li><a href="%s">%s</a></li>', esc_url(home_url($path)), esc_html($label));
    }
    echo '</ul>';
}
