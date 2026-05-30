# HB Tedarik Kurumsal WordPress Teması

Bu klasör, mevcut HB Tedarik PHP sitesinin tasarım dili ve sayfa kurgusu incelenerek hazırlanmış bağımsız bir WordPress temasıdır.

## Kurulum

1. `hbtedarik-wp-theme` klasörünü `wp-content/themes/` içine yükleyin.
2. WordPress yönetim panelinde **Görünüm > Temalar** bölümünden **HB Tedarik Kurumsal** temasını etkinleştirin.
3. Etkinleştirme sırasında tema; ana sayfa, hakkımızda, hizmetler, iletişim, katalog sayfalarını ve örnek ürün/kategori içeriklerini otomatik oluşturur.
4. **Ayarlar > Kalıcı Bağlantılar** ekranını açıp kaydedin. Bu işlem ürün linklerini (`/urun/...`, `/urunler/`, `/kategori/...`) netleştirir.
5. **Görünüm > Özelleştir > HB Tedarik İletişim Bilgileri** bölümünden telefon, e-posta, WhatsApp, adres ve çalışma saatlerini güncelleyin.
6. Ürünleri **Ürün Kataloğu** menüsünden ekleyin. Ürün görseli için “Öne çıkan görsel”, kategori için “Ürün Kategorileri”, ürün kodu/birim/öne çıkarma için “Ürün Detayları” kutusunu kullanın.
7. **Görünüm > HB Tedarik Kurulum** sayfasındaki kontrol listesini takip edin. Bu sayfada önerilen eklenti bağlantıları da bulunur.

## Eklenti İhtiyacı

Tema iletişim formunu `[hb_contact_form]` kısa kodu ile kendi içinde sağlar; zorunlu eklenti gerektirmez. Yönetim panelindeki **Görünüm > HB Tedarik Kurulum** sayfasında SEO, cache, SMTP ve güvenlik için önerilen eklenti bağlantıları listelenir. SEO için Rank Math SEO veya Yoast SEO; cache için LiteSpeed Cache veya WP Rocket; form e-postaları için WP Mail SMTP; güvenlik için Wordfence Security önerilir.

## Dahil Olanlar

- WordPress tema başlığı ve kurulum uyumluluğu
- Responsive kurumsal ana sayfa
- Ürün katalog özel yazı tipi
- Ürün kategori taksonomisi
- Ürün detay meta alanları
- Teklif/iletişim formu kısa kodu
- Otomatik demo içerik oluşturma
- Mevcut tasarımdan uyarlanmış CSS/JS ve logo
- Yönetim panelinde kurulum kontrol listesi ve önerilen eklenti ekranı
