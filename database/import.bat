@echo off
echo Veritabanı import işlemi başlatılıyor...
echo.

REM MySQL kullanıcı adı ve şifresini buraya girin
set DB_USER=root
set DB_PASS=
set DB_NAME=on_muhasebe

echo 1. Veritabanı oluşturuluyor...
mysql -u %DB_USER% -p%DB_PASS% -e "CREATE DATABASE IF NOT EXISTS %DB_NAME% CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

echo 2. Schema (tablo yapıları) import ediliyor...
mysql -u %DB_USER% -p%DB_PASS% %DB_NAME% < schema.sql

echo 3. Seed (örnek veriler) import ediliyor...
mysql -u %DB_USER% -p%DB_PASS% %DB_NAME% < seed.sql

echo.
echo Import işlemi tamamlandı!
pause

