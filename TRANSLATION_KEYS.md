# Translation Keys Quick Reference

## Navigation / Navigasyon
| Key | English | Turkish |
|-----|---------|---------|
| `home` | Home | Ana Sayfa |
| `search_trips` | Search Trips | Sefer Ara |
| `my_tickets` | My Tickets | Biletlerim |
| `company_admin` | Company Admin | Şirket Yöneticisi |
| `admin_panel` | Admin Panel | Yönetim Paneli |
| `login` | Login | Giriş Yap |
| `register` | Register | Kayıt Ol |
| `logout` | Logout | Çıkış Yap |

## Home Page / Ana Sayfa
| Key | English | Turkish |
|-----|---------|---------|
| `welcome` | Welcome | Hoş Geldiniz |
| `book_tickets_easily` | Book your bus tickets easily... | Otobüs biletlerinizi kolayca... |
| `quick_search` | Quick Search | Hızlı Arama |
| `from` | From | Nereden |
| `to` | To | Nereye |
| `travel_date` | Travel Date | Seyahat Tarihi |
| `search` | Search | Ara |
| `upcoming_trips` | Upcoming Trips | Yaklaşan Seferler |

## Trip & Booking / Sefer ve Rezervasyon
| Key | English | Turkish |
|-----|---------|---------|
| `view_details` | View Details | Detayları Gör |
| `trip_details` | Trip Details | Sefer Detayları |
| `select_seat` | Select Your Seat | Koltuğunuzu Seçin |
| `available` | Available | Müsait |
| `booked` | Booked | Dolu |
| `selected` | Selected | Seçili |
| `book_ticket` | Book Ticket | Bilet Al |
| `price` | Price | Fiyat |
| `seat_number` | Seat Number | Koltuk Numarası |

## Tickets / Biletler
| Key | English | Turkish |
|-----|---------|---------|
| `credit` | Credit | Kredi |
| `no_tickets_found` | No tickets found | Bilet bulunamadı |
| `no_tickets_message` | You haven't booked any tickets yet | Henüz hiç bilet almadınız |
| `download_pdf` | Download PDF | PDF İndir |
| `cancel_ticket` | Cancel Ticket | Bileti İptal Et |
| `cannot_cancel` | Cannot Cancel | İptal Edilemez |
| `active` | Active | Aktif |
| `cancelled` | Cancelled | İptal Edildi |
| `used` | Used | Kullanıldı |

## Authentication / Kimlik Doğrulama
| Key | English | Turkish |
|-----|---------|---------|
| `username` | Username | Kullanıcı Adı |
| `password` | Password | Şifre |
| `first_name` | First Name | Ad |
| `last_name` | Last Name | Soyad |
| `confirm_password` | Confirm Password | Şifreyi Onayla |
| `dont_have_account` | Don't have an account? | Hesabınız yok mu? |
| `register_now` | Register Now | Şimdi Kayıt Ol |

## Admin / Yönetim
| Key | English | Turkish |
|-----|---------|---------|
| `manage_companies` | Manage Companies | Şirketleri Yönet |
| `manage_coupons` | Manage Coupons | Kuponları Yönet |
| `add_company` | Add Company | Şirket Ekle |
| `add_coupon` | Add Coupon | Kupon Ekle |
| `save` | Save | Kaydet |
| `cancel` | Cancel | İptal |
| `edit` | Edit | Düzenle |
| `delete` | Delete | Sil |

## Usage Examples / Kullanım Örnekleri

### Basic Translation
```php
<h1><?php echo __('welcome'); ?></h1>
```

### In Buttons
```php
<button><?php echo __('book_ticket'); ?></button>
```

### In Links
```php
<a href="#"><?php echo __('my_tickets'); ?></a>
```

### In Forms
```php
<label><?php echo __('username'); ?></label>
<input type="text" placeholder="<?php echo __('username'); ?>">
```

### Check Current Language
```php
<?php if (getCurrentLanguage() === 'tr'): ?>
    <!-- Turkish content -->
<?php else: ?>
    <!-- English content -->
<?php endif; ?>
```
