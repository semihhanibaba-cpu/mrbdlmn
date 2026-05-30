<?php
/** Contact form shortcode and handler. */

if (!defined('ABSPATH')) {
    exit;
}

function hbtedarik_contact_form_shortcode(): string
{
    $sent = isset($_GET['hb_sent']) && $_GET['hb_sent'] === '1';
    $error = isset($_GET['hb_error']) && $_GET['hb_error'] === '1';

    ob_start();
    if ($sent) {
        echo '<div class="hb-alert success"><i class="fas fa-check-circle"></i> Mesajınız alındı. En kısa sürede size dönüş yapacağız.</div>';
    }
    if ($error) {
        echo '<div class="hb-alert error"><i class="fas fa-exclamation-circle"></i> Lütfen zorunlu alanları eksiksiz doldurun.</div>';
    }
    ?>
    <form id="contactForm" class="hb-form contact-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
        <input type="hidden" name="action" value="hbtedarik_contact">
        <?php wp_nonce_field('hbtedarik_contact', 'hbtedarik_contact_nonce'); ?>
        <div class="form-row">
            <p><label>Ad Soyad <span class="required">*</span><input type="text" name="name" required></label></p>
            <p><label>Telefon <span class="required">*</span><input type="tel" name="phone" required></label></p>
            <p><label>E-posta <input type="email" name="email"></label></p>
            <p><label>Firma <input type="text" name="company"></label></p>
            <p class="full"><label>Konu <input type="text" name="subject" value="Teklif talebi"></label></p>
            <p class="full"><label>Mesajınız <span class="required">*</span><textarea name="message" required></textarea></label></p>
        </div>
        <button class="btn btn-primary" type="submit"><i class="fas fa-paper-plane"></i> Mesaj Gönder</button>
    </form>
    <?php
    return (string) ob_get_clean();
}
add_shortcode('hb_contact_form', 'hbtedarik_contact_form_shortcode');

function hbtedarik_handle_contact(): void
{
    if (!isset($_POST['hbtedarik_contact_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['hbtedarik_contact_nonce'])), 'hbtedarik_contact')) {
        wp_safe_redirect(add_query_arg('hb_error', '1', wp_get_referer() ?: home_url('/')));
        exit;
    }

    $name = isset($_POST['name']) ? sanitize_text_field(wp_unslash($_POST['name'])) : '';
    $phone = isset($_POST['phone']) ? sanitize_text_field(wp_unslash($_POST['phone'])) : '';
    $message = isset($_POST['message']) ? sanitize_textarea_field(wp_unslash($_POST['message'])) : '';

    if (!$name || !$phone || !$message) {
        wp_safe_redirect(add_query_arg('hb_error', '1', wp_get_referer() ?: home_url('/')));
        exit;
    }

    $email = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
    $company = isset($_POST['company']) ? sanitize_text_field(wp_unslash($_POST['company'])) : '';
    $subject = isset($_POST['subject']) ? sanitize_text_field(wp_unslash($_POST['subject'])) : __('Web sitesi iletişim formu', 'hbtedarik');

    $body = "Ad Soyad: {$name}\nTelefon: {$phone}\nE-posta: {$email}\nFirma: {$company}\n\nMesaj:\n{$message}";
    $headers = $email ? ['Reply-To: ' . $name . ' <' . $email . '>'] : [];
    wp_mail(get_option('admin_email'), '[HB Tedarik] ' . $subject, $body, $headers);

    wp_safe_redirect(add_query_arg('hb_sent', '1', remove_query_arg('hb_error', wp_get_referer() ?: home_url('/'))));
    exit;
}
add_action('admin_post_hbtedarik_contact', 'hbtedarik_handle_contact');
add_action('admin_post_nopriv_hbtedarik_contact', 'hbtedarik_handle_contact');
