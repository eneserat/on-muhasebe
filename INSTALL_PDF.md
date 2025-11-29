# PDF İndirme Özelliği Kurulumu

## mPDF Kütüphanesi Kurulumu (Önerilen)

### Yöntem 1: Composer ile (Önerilen)

1. Composer'ın yüklü olduğundan emin olun
2. Proje klasöründe terminal açın
3. Şu komutu çalıştırın:
   ```bash
   composer require mpdf/mpdf
   ```

### Yöntem 2: Manuel Kurulum

1. [mPDF GitHub](https://github.com/mpdf/mpdf) sayfasından son sürümü indirin
2. `vendor` klasörü oluşturun
3. İndirdiğiniz dosyaları `vendor/mpdf` klasörüne kopyalayın

## Kullanım

### Otomatik PDF (mPDF ile)

Eğer mPDF yüklüyse, `api/invoice-pdf-mpdf.php` dosyası kullanılır ve gerçek PDF dosyası oluşturulur.

### Basit HTML PDF (mPDF yoksa)

Eğer mPDF yüklü değilse, `api/invoice-pdf.php` dosyası HTML formatında faturayı gösterir. Tarayıcıdan "Yazdır" > "PDF olarak kaydet" ile PDF'e dönüştürebilirsiniz.

## Test

1. Bir fatura oluşturun
2. Fatura listesinde PDF butonuna tıklayın
3. PDF dosyası indirilecektir

## Notlar

- mPDF yüklü değilse, HTML formatında gösterilir
- Tarayıcıdan PDF'e dönüştürmek için: Ctrl+P > Hedef: PDF olarak kaydet
- mPDF ile gerçek PDF dosyası oluşturulur ve otomatik indirilir

