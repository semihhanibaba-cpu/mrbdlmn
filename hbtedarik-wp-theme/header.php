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
<div class="topbar">
    <div class="container">
        <div class="topbar-inner">
            <div class="topbar-left">
                <a href="tel:<?php echo esc_attr(hbtedarik_phone_href()); ?>"><i class="fas fa-phone"></i> <?php echo esc_html(hbtedarik_option('phone', '+90 545 715 32 77')); ?></a>
                <a href="mailto:<?php echo esc_attr(hbtedarik_option('email', 'info@hbtedarik.com')); ?>"><i class="fas fa-envelope"></i> <?php echo esc_html(hbtedarik_option('email', 'info@hbtedarik.com')); ?></a>
            </div>
            <div class="topbar-right">
                <span><i class="fas fa-clock"></i> <?php echo esc_html(hbtedarik_option('hours', 'Pzt - Cmt: 08:00 - 18:00')); ?></span>
                <a href="https://wa.me/<?php echo esc_attr(hbtedarik_whatsapp_href()); ?>" target="_blank" rel="noopener" class="whatsapp-link"><i class="fab fa-whatsapp"></i> WhatsApp</a>
            </div>
        </div>
    </div>
</div>
<header class="main-header" id="mainHeader">
    <div class="container">
        <nav class="navbar" aria-label="<?php esc_attr_e('Ana menü', 'hbtedarik'); ?>">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="logo" aria-label="<?php echo esc_attr(get_bloginfo('name')); ?>">
                <?php hbtedarik_logo(); ?>
            </a>
            <button class="hamburger" id="hamburger" aria-label="<?php esc_attr_e('Menüyü Aç/Kapat', 'hbtedarik'); ?>" aria-expanded="false"><span></span><span></span><span></span></button>
            <?php
            wp_nav_menu([
                'theme_location' => 'primary',
                'container'      => false,
                'menu_class'     => 'nav-menu',
                'menu_id'        => 'navMenu',
                'fallback_cb'    => 'hbtedarik_fallback_menu',
            ]);
            ?>
        </nav>
    </div>
</header>
