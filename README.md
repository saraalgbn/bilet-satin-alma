Bus Tickets – Çok Kullanıcılı Otobüs Bileti Satın Alma Platformu
Genel Bakış

Bus Tickets, PHP, SQLite ve Docker kullanılarak geliştirilmiş çok kullanıcılı bir otobüs bileti satın alma platformudur.
Sistem, rol tabanlı erişim kontrolü, sanal bakiye, kupon yönetimi, PDF bilet oluşturma ve modern yönlendirme yapısı gibi özellikler içerir.

1. Gereksinimler

Projeyi çalıştırmadan önce aşağıdaki yazılımların kurulu olması gerekir:

Docker
Docker Compose
Boşta bir 8080 portu

2. Kurulum ve Başlatma
2.1. Proje Dosyalarını Hazırlama

Proje dosyalarını yerel ortama klonlayın veya çıkarın ve terminalde proje dizinine gidin:

cd /Applications/MAMP/htdocs/bilet-satin-alma

2.2. Docker Ortamını Başlatma

Aşağıdaki komutu çalıştırarak konteyneri oluşturun ve başlatın:

docker-compose up --build -d


Bu işlem:

PHP, Apache ve SQLite tabanlı ortamı oluşturur.

Servisleri arka planda çalıştırır.

Örnek verilerle birlikte veritabanını otomatik olarak oluşturur.

2.3. Uygulamaya Erişim

Tarayıcı üzerinden aşağıdaki adrese gidin:

http://localhost:8080


Uygulama çalışmaya başladıktan sonra ana sayfa görüntülenecektir.

3. Demo Hesaplar
Rol	Kullanıcı Adı	Şifre	Açıklama
Yönetici (Admin)	admin	admin123	Tam sistem erişimi
Şirket Yöneticisi	metro_admin	company123	Metro Bus Lines yöneticisi
Şirket Yöneticisi	express_admin	company123	Express Transport yöneticisi
Kullanıcı	testuser	user123	Standart yolcu hesabı
4. Rol ve Yetki Sistemi
Rol	Yetkiler
Ziyaretçi	Sefer arayabilir, ancak bilet satın alamaz.
Kullanıcı (Yolcu)	Kayıt olabilir (100$ sanal bakiye ile başlar), bilet satın alabilir, iptal işlemi yapabilir, PDF bilet indirebilir, geçmiş işlemleri görüntüleyebilir.
Şirket Yöneticisi	Kendi şirketine ait seferleri yönetebilir (ekleme, silme, düzenleme) ve istatistikleri görüntüleyebilir.
Yönetici (Admin)	Tüm şirketleri yönetebilir, yeni şirket yöneticileri atayabilir, kuponları düzenleyebilir, sistem genelini denetleyebilir.
5. Yönlendirme (Routing) Sistemi

Uygulama, özel olarak tasarlanmış bir PHP yönlendirme sistemi kullanır.

Özellikler

Dinamik yönlendirmeler: /trip/{id}, /user/{id}/edit gibi parametreli yollar

HTTP metot desteği: GET, POST, PUT, DELETE, ANY

Grup yönlendirmeleri: Ortak ön ek veya middleware’e sahip yolların gruplandırılması

Middleware desteği: Kimlik doğrulama ve yetkilendirme kontrolü

Parametre ayrıştırma: URL parametrelerinin otomatik yakalanması

Örnek Kullanım
$router->get('/', 'templates/home.php');
$router->post('/login', 'src/includes/api_login.php');

$router->get('/trip/{id}', 'templates/trip_details.php');

$router->group('/api', function($router) {
    $router->post('/login', 'api_login.php');
    $router->get('/trips', 'api_trips.php');
}, ['cors', 'json_response']);

$router->get('/admin', 'templates/admin.php', ['auth', 'admin']);

6. Middleware Sistemi
Dahili Middleware’ler

auth: Oturum açmış kullanıcı gerektirir.

admin: Yalnızca yönetici erişimine izin verir.

company_admin: Sadece şirket yöneticileri erişebilir.

Ek middleware tanımlamaları src/config/middleware.php dosyasında yapılabilir.

7. Proje Yapısı
bilet-satin-alma/
├── docker/
│   └── apache.conf
├── public/
│   ├── index.php
│   └── .htaccess
├── src/
│   ├── config/
│   │   └── config.php
│   ├── classes/
│   │   ├── Database.php
│   │   ├── Auth.php
│   │   ├── Trip.php
│   │   ├── Ticket.php
│   │   └── Utils.php
│   └── includes/
│       └── api_*.php
├── templates/
│   ├── home.php
│   ├── login.php
│   ├── register.php
│   ├── search.php
│   ├── trip_details.php
│   ├── my_tickets.php
│   ├── company_admin.php
│   ├── admin.php
│   └── 404.php
├── assets/
│   ├── css/
│   └── js/
├── database/
├── tickets/
├── Dockerfile
└── docker-compose.yml

8. Veritabanı Şeması

Veritabanı SQLite tabanlı olup, sistem ilk çalıştırıldığında otomatik olarak oluşturulur.

Temel Tablolar

users: Kullanıcı bilgileri, rol, bakiye

companies: Otobüs şirketleri

trips: Sefer bilgileri

tickets: Satın alınan biletler

coupons: Kupon bilgileri

user_sessions: Oturum yönetimi

Özellikler

Yabancı anahtar kısıtlamaları

Performans için indeksleme

Otomatik zaman damgası

Veri doğrulama ve bütünlük kontrolleri

9. Kullanıcı Özellikleri

Kalkış, varış ve tarih bilgisine göre sefer arama

Gerçek zamanlı koltuk seçimi

Sanal bakiye ile güvenli ödeme

Kupon sistemi (yüzdelik veya sabit indirim)

PDF bilet indirme

İptal edilen biletlerde otomatik iade (en az 1 saat önceden)

Satın alma geçmişi görüntüleme

10. Güvenlik

Parolalar password_hash() ile şifrelenir.

Oturum tabanlı kimlik doğrulama uygulanır.

SQL enjeksiyonlarına karşı hazırlıklı sorgular (prepared statements) kullanılır.

XSS saldırılarına karşı girdi temizleme uygulanır.

CSRF koruması altyapısı bulunmaktadır.

11. Veritabanını Sıfırlama

Veritabanını sıfırlamak için aşağıdaki komut kullanılabilir:

rm database/bus_tickets.db
docker-compose restart


Yeni bir veritabanı dosyası otomatik olarak oluşturulacaktır.

12. Docker Olmadan Yerel Geliştirme
Gereksinimler

PHP 8.1+

Apache web sunucusu

PDO SQLite uzantısı etkin olmalı

Yapılandırma

Apache’de public/ klasörünü DocumentRoot olarak ayarlayın.

mod_rewrite modülünü etkinleştirin.

database/ ve tickets/ dizinlerine yazma izni verin:

chmod 777 database/ tickets/

13. Sorun Giderme
Sorun	Çözüm
Veritabanı izin hatası	chmod 777 database/ komutunu çalıştırın
PDF oluşturulamıyor	chmod 777 tickets/ komutunu çalıştırın
404 hatası	.htaccess dosyasını ve mod_rewrite modülünü kontrol edin
Docker başlatılamıyor	docker-compose logs ve docker-compose restart komutlarını kullanın
