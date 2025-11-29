# Ön Muhasebe Otomasyonu

Modern, dokunmatik ekran dostu, full işlevsel bir ön muhasebe otomasyon sistemi. PHP + MySQL backend ve modern UI/UX tasarımı ile geliştirilmiştir.

## 🎯 Özellikler

### 1. Stok ve Ürün Yönetimi
- ✅ Ürün ekleme, düzenleme, silme
- ✅ Barkod, kategori, tedarikçi takibi
- ✅ Kritik stok uyarısı (renk kodlamalı)
- ✅ Stok seviyesi görsel göstergeleri
- ✅ Stok raporları

### 2. Cari Hesap Yönetimi
- ✅ Müşteri ve tedarikçi kartları
- ✅ Borç-alacak takibi
- ✅ Ödeme geçmişi
- ✅ Bakiye uyarıları (renkli göstergeler)

### 3. Fatura Yönetimi
- ✅ Satış faturası oluşturma
- ✅ Alış faturası oluşturma
- ✅ Otomatik stok güncelleme
- ✅ KDV hesaplama
- ✅ İndirim desteği
- ✅ Fatura listesi ve detay görüntüleme

### 4. Kasa Modülü
- ✅ Kasa giriş-çıkış hareketleri
- ✅ Kategori bazlı takip
- ✅ Bakiye hesaplama
- ✅ Tarih bazlı filtreleme

### 5. Raporlama
- ✅ Dashboard özet istatistikleri
- ✅ Kar-zarar analizi
- ✅ Ürün bazlı satış raporu
- ✅ Grafikler ve görselleştirmeler
- ✅ Tarih aralığı filtreleme

### 6. Kullanıcı ve Yetki Yönetimi
- ✅ Admin, muhasebe, depo, satış rolleri
- ✅ Rol bazlı erişim kontrolü
- ✅ Güvenli oturum yönetimi

### 7. Modern UI/UX
- ✅ Tailwind CSS ile modern tasarım
- ✅ Dokunmatik ekran dostu
- ✅ Animasyonlu butonlar
- ✅ Renkli uyarılar ve göstergeler
- ✅ Responsive tasarım
- ✅ İnteraktif grafikler

## 📋 Gereksinimler

- PHP 7.4 veya üzeri
- MySQL 5.7 veya üzeri
- Apache/Nginx web sunucusu
- XAMPP, LAMP, WAMP veya benzeri ortam

## 🚀 Kurulum

### 1. Dosyaları İndirin

Proje dosyalarını web sunucunuzun root dizinine kopyalayın:
- XAMPP için: `C:\xampp\htdocs\on-muhasebe\`
- LAMP için: `/var/www/html/on-muhasebe/`

### 2. Veritabanını Oluşturun

#### Yöntem 1: phpMyAdmin ile
1. phpMyAdmin'i açın (`http://localhost/phpmyadmin`)
2. Yeni bir veritabanı oluşturun: `on_muhasebe`
3. `database/schema.sql` dosyasını import edin
4. `database/seed.sql` dosyasını import edin

#### Yöntem 2: Komut satırı ile
```bash
mysql -u root -p < database/schema.sql
mysql -u root -p on_muhasebe < database/seed.sql
```

### 3. Veritabanı Ayarlarını Yapılandırın

`config/database.php` dosyasını düzenleyin:
```php
private $host = 'localhost';
private $db_name = 'on_muhasebe';
private $username = 'root';
private $password = ''; // Şifrenizi buraya yazın
```

### 4. Web Sunucusunu Başlatın

- XAMPP: Apache ve MySQL servislerini başlatın
- LAMP: `sudo systemctl start apache2 mysql`

### 5. Projeyi Açın

Tarayıcınızda şu adresi açın:
```
http://localhost/on-muhasebe/
```

### 6. Giriş Yapın

Varsayılan kullanıcı bilgileri:
- **Kullanıcı Adı:** `admin`
- **Şifre:** `123456`

## 📁 Proje Yapısı

```
on-muhasebe/
├── api/                    # API endpoint'leri
│   ├── auth.php           # Kimlik doğrulama
│   ├── products.php      # Ürün işlemleri
│   ├── invoices.php       # Fatura işlemleri
│   ├── customers.php      # Müşteri işlemleri
│   ├── suppliers.php      # Tedarikçi işlemleri
│   ├── cash.php           # Kasa işlemleri
│   ├── reports.php        # Raporlar
│   └── categories.php     # Kategori işlemleri
├── assets/                # Statik dosyalar
│   └── js/               # JavaScript dosyaları
├── config/               # Yapılandırma dosyaları
│   ├── config.php        # Genel ayarlar
│   └── database.php      # Veritabanı bağlantısı
├── database/             # Veritabanı dosyaları
│   ├── schema.sql        # Tablo yapısı
│   └── seed.sql          # Örnek veriler
├── includes/             # Ortak dosyalar
│   ├── sidebar.php       # Yan menü
│   └── functions.php     # Yardımcı fonksiyonlar
├── index.php             # Dashboard
├── login.php             # Giriş sayfası
├── products.php          # Stok yönetimi
├── customers.php         # Müşteri yönetimi
├── suppliers.php         # Tedarikçi yönetimi
├── sales-invoice.php     # Satış faturası
├── purchase-invoice.php  # Alış faturası
├── cash.php              # Kasa işlemleri
├── reports.php           # Raporlar
└── README.md             # Bu dosya
```

## 🔐 Kullanıcı Rolleri

### Admin
- Tüm modüllere erişim
- Kullanıcı yönetimi

### Muhasebe
- Fatura işlemleri
- Kasa işlemleri
- Raporlar
- Cari hesap yönetimi

### Depo
- Stok yönetimi
- Ürün ekleme/düzenleme
- Kategori yönetimi

### Satış
- Satış faturası oluşturma
- Müşteri görüntüleme

## 🎨 Özellikler ve Kullanım

### Stok Yönetimi
- Ürünleri listeleyin, ekleyin, düzenleyin
- Kritik stok seviyelerini renk kodlamalı görün
- Barkod ile arama yapın
- Kategori ve tedarikçi bazlı filtreleme

### Fatura Oluşturma
1. Müşteri/Tedarikçi seçin
2. Ürünleri ekleyin
3. Miktar ve fiyatları girin
4. İndirim ve KDV ayarlarını yapın
5. Faturayı kaydedin
6. Stok otomatik güncellenir

### Kasa İşlemleri
- Giriş ve çıkış işlemleri ekleyin
- Kategori bazlı takip yapın
- Tarih aralığı ile filtreleyin
- Bakiye görüntüleyin

### Raporlar
- Kar-zarar analizi
- Ürün bazlı satış raporu
- Tarih aralığı seçimi
- Görsel grafikler

## 🛠️ Teknik Detaylar

### Backend
- **Dil:** PHP 7.4+
- **Veritabanı:** MySQL 5.7+
- **ORM:** PDO
- **Güvenlik:** Prepared statements, Session yönetimi

### Frontend
- **CSS Framework:** Tailwind CSS
- **JavaScript:** Vanilla JS (ES6+)
- **Grafikler:** Chart.js
- **İkonlar:** Font Awesome

### Veritabanı
- 13 tablo
- İlişkisel yapı
- Foreign key constraints
- Otomatik timestamp yönetimi

## 🔒 Güvenlik

- ✅ SQL Injection koruması (Prepared Statements)
- ✅ XSS koruması (htmlspecialchars)
- ✅ Session yönetimi
- ✅ Rol bazlı erişim kontrolü
- ✅ Şifre hashleme (password_hash)

## 📝 Notlar

- Tüm para birimi: Türk Lirası (₺)
- Tarih formatı: Türkçe (dd.mm.yyyy)
- Varsayılan KDV oranı: %18
- Şifre hash algoritması: bcrypt

## 🐛 Sorun Giderme

### Veritabanı bağlantı hatası
- MySQL servisinin çalıştığından emin olun
- `config/database.php` dosyasındaki bilgileri kontrol edin
- Veritabanının oluşturulduğundan emin olun

### Sayfa bulunamadı hatası
- `.htaccess` dosyası gerekebilir (Apache için)
- URL rewrite modülünün aktif olduğundan emin olun

### Session hatası
- PHP session dizininin yazılabilir olduğundan emin olun
- `config/config.php` dosyasında session başlatıldığından emin olun

## 📞 Destek

Sorularınız için:
- GitHub Issues kullanabilirsiniz
- Dokümantasyonu inceleyebilirsiniz

## 📄 Lisans

Bu proje eğitim amaçlı geliştirilmiştir.

## 🎉 Teşekkürler

Modern UI/UX tasarımı ve dokunmatik ekran desteği ile kullanıcı dostu bir deneyim sunmaktadır.

---

**Not:** Production ortamında kullanmadan önce:
- Güvenlik ayarlarını gözden geçirin
- Hata raporlamayı kapatın (`config/config.php`)
- HTTPS kullanın
- Düzenli yedek alın
- Şifreleri değiştirin

