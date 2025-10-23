# Translation System Documentation - Bus Tickets

## 🌍 Overview
The Bus Tickets application now supports **bilingual** interface:
- **English (EN)** - Default language
- **Turkish (TR)** - Full Turkish translation

## 📁 Files Added/Modified

### New Files Created:
1. **`src/includes/translations.php`** - Main translation system
   - Translator class with singleton pattern
   - Translation arrays for EN and TR
   - Helper functions: `__()`, `getCurrentLanguage()`, `setLanguage()`

### Modified Files:
1. **`public/index.php`** - Added translation system initialization and language detection
2. **`templates/header.php`** - Added language switcher dropdown and translated navigation
3. **`templates/footer.php`** - Translated footer links and text
4. **`templates/my_tickets.php`** - Translated page content
5. **`src/config/routes.php`** - Added language switching route

## 🚀 How to Use

### For Users:
1. Click on the **language dropdown** in the navigation bar (🌍 icon)
2. Select **English** or **Türkçe**
3. The entire site will be translated instantly
4. Language preference is saved in the session

### For Developers:

#### Using Translations in Templates:
```php
// Simple translation
<h1><?php echo __('welcome'); ?></h1>

// Translation with parameters
<p><?php echo __('greeting', ['name' => 'John']); ?></p>

// In buttons
<button><?php echo __('save'); ?></button>

// In forms
<label><?php echo __('username'); ?></label>
```

#### Getting Current Language:
```php
$currentLang = getCurrentLanguage(); // Returns 'en' or 'tr'
```

#### Setting Language Programmatically:
```php
setLanguage('tr'); // Switch to Turkish
setLanguage('en'); // Switch to English
```

## 📝 Translation Keys Available

### Navigation (Navigasyon)
- `home` - Home / Ana Sayfa
- `search_trips` - Search Trips / Sefer Ara
- `my_tickets` - My Tickets / Biletlerim
- `company_admin` - Company Admin / Şirket Yöneticisi
- `admin_panel` - Admin Panel / Yönetim Paneli
- `login` - Login / Giriş Yap
- `register` - Register / Kayıt Ol
- `logout` - Logout / Çıkış Yap

### Home Page (Ana Sayfa)
- `welcome` - Welcome / Hoş Geldiniz
- `book_tickets_easily` - Book your bus tickets easily... / Otobüs biletlerinizi kolayca...
- `quick_search` - Quick Search / Hızlı Arama
- `from` - From / Nereden
- `to` - To / Nereye
- `travel_date` - Travel Date / Seyahat Tarihi
- `search` - Search / Ara
- `upcoming_trips` - Upcoming Trips / Yaklaşan Seferler

### Trip Details (Sefer Detayları)
- `view_details` - View Details / Detayları Gör
- `trip_details` - Trip Details / Sefer Detayları
- `company_information` - Company Information / Şirket Bilgileri
- `trip_information` - Trip Information / Sefer Bilgileri
- `bus_number` - Bus Number / Otobüs Numarası
- `total_seats` - Total Seats / Toplam Koltuk
- `available_seats` - Available Seats / Müsait Koltuk
- `departure` - Departure / Kalkış
- `arrival` - Arrival / Varış
- `price` - Price / Fiyat

### Booking (Rezervasyon)
- `select_seat` - Select Your Seat / Koltuğunuzu Seçin
- `available` - Available / Müsait
- `booked` - Booked / Dolu
- `selected` - Selected / Seçili
- `booking_summary` - Booking Summary / Rezervasyon Özeti
- `seat_number` - Seat Number / Koltuk Numarası
- `coupon_code` - Coupon Code / Kupon Kodu
- `apply` - Apply / Uygula
- `discount` - Discount / İndirim
- `final_price` - Final Price / Toplam Fiyat
- `book_ticket` - Book Ticket / Bilet Al

### My Tickets (Biletlerim)
- `credit` - Credit / Kredi
- `no_tickets_found` - No tickets found / Bilet bulunamadı
- `no_tickets_message` - You haven't booked any tickets yet / Henüz hiç bilet almadınız
- `download_pdf` - Download PDF / PDF İndir
- `cancel_ticket` - Cancel Ticket / Bileti İptal Et
- `cannot_cancel` - Cannot Cancel / İptal Edilemez

### Status (Durum)
- `active` - Active / Aktif
- `cancelled` - Cancelled / İptal Edildi
- `used` - Used / Kullanıldı

### Authentication (Kimlik Doğrulama)
- `username` - Username / Kullanıcı Adı
- `password` - Password / Şifre
- `first_name` - First Name / Ad
- `last_name` - Last Name / Soyad
- `confirm_password` - Confirm Password / Şifreyi Onayla
- `dont_have_account` - Don't have an account? / Hesabınız yok mu?
- `register_now` - Register Now / Şimdi Kayıt Ol

### Admin (Yönetim)
- `manage_companies` - Manage Companies / Şirketleri Yönet
- `manage_coupons` - Manage Coupons / Kuponları Yönet
- `add_company` - Add Company / Şirket Ekle
- `add_coupon` - Add Coupon / Kupon Ekle
- `save` - Save / Kaydet
- `cancel` - Cancel / İptal
- `edit` - Edit / Düzenle
- `delete` - Delete / Sil

## 🔧 Technical Details

### Architecture:
- **Singleton Pattern** - Only one translator instance
- **Session Storage** - Language preference stored in `$_SESSION['language']`
- **Browser Detection** - Auto-detects language from `Accept-Language` header
- **Fallback System** - Falls back to English if translation missing

### Language Detection Priority:
1. URL parameter: `?lang=tr`
2. Session variable: `$_SESSION['language']`
3. Browser language: `$_SERVER['HTTP_ACCEPT_LANGUAGE']`
4. Default: English

### Adding New Translations:
Edit `src/includes/translations.php` and add to both arrays:

```php
'en' => [
    'new_key' => 'English Text',
],
'tr' => [
    'new_key' => 'Türkçe Metin',
]
```

## 🌐 Language Switcher UI

The language switcher appears in the navigation bar as a dropdown:
- **Icon**: 🌍 Globe icon
- **Current Language**: Shows EN or TR
- **Options**: 
  - 🇬🇧 English
  - 🇹🇷 Türkçe

## ✅ Benefits

1. **User-Friendly** - Easy language switching without page reload
2. **SEO-Ready** - Can be extended for SEO-friendly URLs
3. **Maintainable** - Centralized translation management
4. **Scalable** - Easy to add more languages (Arabic, French, etc.)
5. **Persistent** - Language choice saved across sessions

## 🎯 Future Enhancements

Potential improvements:
- Add more languages (Arabic, German, French)
- Database-driven translations for admin control
- RTL (Right-to-Left) support for Arabic
- Translation caching for performance
- Export/Import translation files
- Professional translation service integration

## 📞 Usage Examples

### Example 1: Translate Button
```php
<button class="btn btn-primary">
    <?php echo __('book_ticket'); ?>
</button>
```

### Example 2: Translate Form Label
```php
<label for="username">
    <?php echo __('username'); ?>
</label>
```

### Example 3: Translate with Dynamic Content
```php
<h2><?php echo __('welcome'); ?>, <?php echo $userName; ?>!</h2>
```

### Example 4: Check Current Language
```php
<?php if (getCurrentLanguage() === 'tr'): ?>
    <p>Türkçe içerik</p>
<?php else: ?>
    <p>English content</p>
<?php endif; ?>
```

## 🔒 Security Notes

- Language parameter is validated (only 'en' or 'tr' accepted)
- No SQL injection risk (no database queries)
- Session-based storage is secure
- XSS prevention through proper escaping

---

**Last Updated**: October 11, 2025
**Version**: 1.0
**Languages Supported**: English (EN), Turkish (TR)
