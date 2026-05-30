<?php
/** Admin onboarding and recommended plugins for HB Tedarik theme. */

if (!defined('ABSPATH')) {
    exit;
}

function hbtedarik_recommended_plugins(): array
{
    return [
        [
            'name'        => 'Rank Math SEO veya Yoast SEO',
            'purpose'     => 'Meta başlık/açıklama, sitemap ve schema yönetimi için önerilir.',
            'plugin_page' => admin_url('plugin-install.php?s=Rank%2520Math%2520SEO&tab=search&type=term'),
        ],
        [
            'name'        => 'LiteSpeed Cache veya WP Rocket',
            'purpose'     => 'Sayfa hızı, cache ve görsel optimizasyonu için önerilir.',
            'plugin_page' => admin_url('plugin-install.php?s=LiteSpeed%2520Cache&tab=search&type=term'),
        ],
        [
            'name'        => 'WP Mail SMTP',
            'purpose'     => 'Teklif/iletişim formlarının e-posta teslimatını güvenilir yapmak için önerilir.',
            'plugin_page' => admin_url('plugin-install.php?s=WP%2520Mail%2520SMTP&tab=search&type=term'),
        ],
        [
            'name'        => 'Wordfence Security',
            'purpose'     => 'WordPress güvenliği ve temel firewall koruması için önerilir.',
            'plugin_page' => admin_url('plugin-install.php?s=Wordfence&tab=search&type=term'),
        ],
    ];
}

function hbtedarik_add_admin_menu(): void
{
    add_theme_page(
        __('HB Tedarik Kurulum', 'hbtedarik'),
        __('HB Tedarik Kurulum', 'hbtedarik'),
        'manage_options',
        'hbtedarik-kurulum',
        'hbtedarik_render_setup_page'
    );
}
add_action('admin_menu', 'hbtedarik_add_admin_menu');

function hbtedarik_admin_notice(): void
{
    if (!current_user_can('manage_options')) {
        return;
    }

    $screen = function_exists('get_current_screen') ? get_current_screen() : null;
    if ($screen && $screen->id === 'appearance_page_hbtedarik-kurulum') {
        return;
    }

    echo '<div class="notice notice-info is-dismissible"><p><strong>HB Tedarik teması hazır.</strong> Kurulum adımları, ürün yönetimi ve önerilen eklentiler için <a href="' . esc_url(admin_url('themes.php?page=hbtedarik-kurulum')) . '">HB Tedarik Kurulum</a> sayfasını açın.</p></div>';
}
add_action('admin_notices', 'hbtedarik_admin_notice');

function hbtedarik_render_setup_page(): void
{
    if (!current_user_can('manage_options')) {
        return;
    }
    ?>
    <div class="wrap">
        <h1><?php esc_html_e('HB Tedarik Tema Kurulumu', 'hbtedarik'); ?></h1>
        <p><?php esc_html_e('Tema etkinleştirildiğinde demo sayfalar, ürün kategorileri ve örnek ürünler otomatik oluşturulur. Aşağıdaki kontrol listesini tamamlayarak siteyi yayına hazırlayabilirsiniz.', 'hbtedarik'); ?></p>

        <h2><?php esc_html_e('Kurulum Kontrol Listesi', 'hbtedarik'); ?></h2>
        <ol>
            <li><?php esc_html_e('Ayarlar > Kalıcı Bağlantılar ekranında değişiklik yapmadan Kaydet butonuna basın.', 'hbtedarik'); ?></li>
            <li><?php esc_html_e('Görünüm > Özelleştir > HB Tedarik İletişim Bilgileri alanından telefon, e-posta, WhatsApp, adres ve çalışma saatlerini düzenleyin.', 'hbtedarik'); ?></li>
            <li><?php esc_html_e('Ürün Kataloğu bölümünden gerçek ürünlerinizi, kategori ve öne çıkan görselleriyle girin.', 'hbtedarik'); ?></li>
            <li><?php esc_html_e('Görünüm > Menüler bölümünden Ana Menü ve Footer Menü konumlarını isteğinize göre düzenleyin.', 'hbtedarik'); ?></li>
            <li><?php esc_html_e('Aşağıdaki önerilen eklentileri ihtiyacınıza göre kurun ve etkinleştirin.', 'hbtedarik'); ?></li>
        </ol>

        <h2><?php esc_html_e('Önerilen Eklentiler', 'hbtedarik'); ?></h2>
        <table class="widefat striped" style="max-width:960px;">
            <thead><tr><th><?php esc_html_e('Eklenti', 'hbtedarik'); ?></th><th><?php esc_html_e('Amaç', 'hbtedarik'); ?></th><th><?php esc_html_e('Kurulum', 'hbtedarik'); ?></th></tr></thead>
            <tbody>
            <?php foreach (hbtedarik_recommended_plugins() as $plugin) : ?>
                <tr>
                    <td><strong><?php echo esc_html($plugin['name']); ?></strong></td>
                    <td><?php echo esc_html($plugin['purpose']); ?></td>
                    <td><a class="button button-secondary" href="<?php echo esc_url($plugin['plugin_page']); ?>"><?php esc_html_e('Eklenti ara', 'hbtedarik'); ?></a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

        <h2><?php esc_html_e('Kısa Kodlar', 'hbtedarik'); ?></h2>
        <p><code>[hb_contact_form]</code> <?php esc_html_e('iletişim ve teklif formunu herhangi bir sayfaya ekler.', 'hbtedarik'); ?></p>
    </div>
    <?php
}
