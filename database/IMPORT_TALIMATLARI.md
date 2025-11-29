# Veritabanı Import Talimatları

## 📋 İki SQL Dosyası Var:

1. **`schema.sql`** → Tablo yapılarını oluşturur (ÖNCE BU)
2. **`seed.sql`** → Örnek verileri ekler (SONRA BU)

## 🚀 Yöntem 1: phpMyAdmin (En Kolay)

### Adım 1: Veritabanını Oluştur
1. `http://localhost/phpmyadmin` adresini açın
2. Sol menüden **"Yeni"** butonuna tıklayın
3. Veritabanı adı: `on_muhasebe`
4. Karakter seti: `utf8mb4_unicode_ci` seçin
5. **"Oluştur"** butonuna tıklayın

### Adım 2: İlk SQL Dosyasını Import Et (schema.sql)
1. Sol menüden `on_muhasebe` veritabanını seçin
2. Üst menüden **"İçe Aktar"** (Import) sekmesine tıklayın
3. **"Dosya Seç"** butonuna tıklayın
4. `database/schema.sql` dosyasını seçin
5. **"Git"** butonuna tıklayın
6. ✅ "İçe aktarma başarıyla tamamlandı" mesajını bekleyin

### Adım 3: İkinci SQL Dosyasını Import Et (seed.sql)
1. Aynı veritabanında (`on_muhasebe`) tekrar **"İçe Aktar"** sekmesine tıklayın
2. **"Dosya Seç"** butonuna tıklayın
3. `database/seed.sql` dosyasını seçin
4. **"Git"** butonuna tıklayın
5. ✅ "İçe aktarma başarıyla tamamlandı" mesajını bekleyin

### ✅ Kontrol
Sol menüde `on_muhasebe` veritabanını genişlettiğinizde şu tabloları görmelisiniz:
- users
- categories
- suppliers
- customers
- products
- sales_invoices
- sales_invoice_items
- purchase_invoices
- purchase_invoice_items
- cash_transactions
- bank_accounts
- bank_transactions
- payments

---

## 🖥️ Yöntem 2: Komut Satırı (Windows)

### XAMPP ile:
1. XAMPP Control Panel'den MySQL'i başlatın
2. Windows Komut İstemi (CMD) açın
3. `database` klasörüne gidin:
   ```cmd
   cd C:\xampp\htdocs\on-muhasebe\database
   ```
4. Şu komutları sırayla çalıştırın:
   ```cmd
   mysql -u root -e "CREATE DATABASE IF NOT EXISTS on_muhasebe CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   
   mysql -u root on_muhasebe < schema.sql
   
   mysql -u root on_muhasebe < seed.sql
   ```

**Not:** Eğer MySQL şifreniz varsa:
```cmd
mysql -u root -pŞİFRENİZ on_muhasebe < schema.sql
```

### Batch Dosyası ile (Daha Kolay):
1. `database/import.bat` dosyasını düzenleyin (şifre varsa ekleyin)
2. Dosyaya çift tıklayın
3. Otomatik olarak import edilecek

---

## 🐧 Yöntem 3: Komut Satırı (Linux/Mac)

1. Terminal açın
2. `database` klasörüne gidin:
   ```bash
   cd /var/www/html/on-muhasebe/database
   ```
3. Şu komutları sırayla çalıştırın:
   ```bash
   mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS on_muhasebe CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   
   mysql -u root -p on_muhasebe < schema.sql
   
   mysql -u root -p on_muhasebe < seed.sql
   ```

**Not:** `-p` parametresi şifre soracaktır.

### Shell Script ile:
1. `database/import.sh` dosyasını düzenleyin
2. Çalıştırılabilir yapın:
   ```bash
   chmod +x import.sh
   ```
3. Çalıştırın:
   ```bash
   ./import.sh
   ```

---

## ⚠️ Önemli Notlar:

1. **Sıra Önemli:** Önce `schema.sql`, sonra `seed.sql` import edilmeli
2. **Veritabanı Adı:** `on_muhasebe` (tire ile)
3. **Karakter Seti:** `utf8mb4_unicode_ci` (Türkçe karakter desteği için)
4. **Hata Alırsanız:** 
   - Veritabanının oluşturulduğundan emin olun
   - MySQL servisinin çalıştığından emin olun
   - Kullanıcı adı ve şifrenin doğru olduğundan emin olun

---

## 🔄 Alternatif: Otomatik Kurulum

Eğer yukarıdaki yöntemler zor geliyorsa:

1. Tarayıcıda `http://localhost/on-muhasebe/install.php` adresini açın
2. Veritabanı bilgilerini girin
3. "Devam Et" butonuna tıklayın
4. Otomatik olarak her şey kurulacak! ✅

---

## ✅ Başarı Kontrolü

Import işlemi başarılı olduysa:

1. phpMyAdmin'de `on_muhasebe` veritabanını açın
2. Sol menüde 13 tablo görünmeli
3. `users` tablosuna tıklayın → 4 kullanıcı olmalı
4. `products` tablosuna tıklayın → 10 ürün olmalı

Artık `http://localhost/on-muhasebe/login.php` adresinden giriş yapabilirsiniz!

**Giriş Bilgileri:**
- Kullanıcı: `admin`
- Şifre: `123456`

