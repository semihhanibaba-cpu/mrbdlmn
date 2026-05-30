<?php
/** Site header. */
if (!defined('ABSPATH')) {
    exit;
}
?><!doctype html>
<html <?php language_attributes(); ?> prefix="og: https://ogp.me/ns#">
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="screen-reader-text" href="#primary"><?php esc_html_e('İçeriğe geç', 'hbtedarik'); ?></a>
<div class="hb-topbar-pro">
    <div class="container hb-topbar-inner">
        <div class="hb-topbar-left">
            <span><i class="fas fa-location-dot"></i> <?php echo esc_html(hbtedarik_option('address', 'Dilovası / Kocaeli')); ?></span>
            <a href="mailto:<?php echo esc_attr(hbtedarik_option('email', 'info@hbtedarik.com')); ?>"><i class="fas fa-envelope"></i> <?php echo esc_html(hbtedarik_option('email', 'info@hbtedarik.com')); ?></a>
        </div>
        <div class="hb-topbar-right">
            <span><i class="fas fa-clock"></i> <?php echo esc_html(hbtedarik_option('hours', 'Pzt - Cmt: 08:00 - 18:00')); ?></span>
            <a href="tel:<?php echo esc_attr(hbtedarik_phone_href()); ?>"><i class="fas fa-phone"></i> <?php echo esc_html(hbtedarik_option('phone', '+90 545 715 32 77')); ?></a>
        </div>
    </div>
</div>
<header class="main-header hb-header-pro" id="mainHeader">
    <div class="container">
        <nav class="navbar hb-navbar-pro" aria-label="<?php esc_attr_e('Ana menü', 'hbtedarik'); ?>">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="logo hb-logo-pro" aria-label="<?php echo esc_attr(get_bloginfo('name')); ?>">
                <?php hbtedarik_logo(); ?>
            </a>
            <button class="hamburger" id="hamburger" aria-label="<?php esc_attr_e('Menüyü Aç/Kapat', 'hbtedarik'); ?>" aria-expanded="false"><span></span><span></span><span></span></button>
            <?php
            wp_nav_menu([
                'theme_location' => 'primary',
                'container'      => false,
                'menu_class'     => 'nav-menu hb-nav-menu-pro',
                'menu_id'        => 'navMenu',
                'fallback_cb'    => 'hbtedarik_fallback_menu',
            ]);
            ?>
            <a class="hb-header-cta" href="https://wa.me/<?php echo esc_attr(hbtedarik_whatsapp_href()); ?>" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i> Hızlı Teklif</a>
        </nav>
    </div>
</header>
