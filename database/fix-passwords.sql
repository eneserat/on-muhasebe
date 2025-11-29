-- Şifreleri Düzelt
-- Tüm kullanıcıların şifresini "123456" olarak ayarla
-- Bu dosyayı phpMyAdmin'de çalıştırın veya komut satırından import edin

USE `on_muhasebe`;

-- Yeni şifre hash'i oluştur (123456 için)
-- Bu hash'i PHP'de password_hash('123456', PASSWORD_DEFAULT) ile oluşturduk
UPDATE `users` SET `password` = '$2y$10$1pOQ55HivHeXjgez.aeltO28Y1rQVleZgOGgVwkBkDtkLIOM1Ii0K' WHERE `username` = 'admin';
UPDATE `users` SET `password` = '$2y$10$1pOQ55HivHeXjgez.aeltO28Y1rQVleZgOGgVwkBkDtkLIOM1Ii0K' WHERE `username` = 'muhasebe';
UPDATE `users` SET `password` = '$2y$10$1pOQ55HivHeXjgez.aeltO28Y1rQVleZgOGgVwkBkDtkLIOM1Ii0K' WHERE `username` = 'depo';
UPDATE `users` SET `password` = '$2y$10$1pOQ55HivHeXjgez.aeltO28Y1rQVleZgOGgVwkBkDtkLIOM1Ii0K' WHERE `username` = 'satis';

-- Alternatif: Eğer yukarıdaki çalışmazsa, şifreleri düz metin olarak güncelleyin (geçici test için)
-- UPDATE `users` SET `password` = MD5('123456') WHERE `username` = 'admin';

