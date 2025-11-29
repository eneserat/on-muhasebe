-- Örnek Veriler (Seed Data)
USE `on_muhasebe`;

-- Kullanıcılar (şifre: 123456 - hash: password_hash('123456', PASSWORD_DEFAULT))
INSERT INTO `users` (`username`, `email`, `password`, `full_name`, `role`, `status`) VALUES
('admin', 'admin@muhasebe.com', '$2y$10$1pOQ55HivHeXjgez.aeltO28Y1rQVleZgOGgVwkBkDtkLIOM1Ii0K', 'Admin Kullanıcı', 'admin', 1),
('muhasebe', 'muhasebe@muhasebe.com', '$2y$10$1pOQ55HivHeXjgez.aeltO28Y1rQVleZgOGgVwkBkDtkLIOM1Ii0K', 'Muhasebe Sorumlusu', 'muhasebe', 1),
('depo', 'depo@muhasebe.com', '$2y$10$1pOQ55HivHeXjgez.aeltO28Y1rQVleZgOGgVwkBkDtkLIOM1Ii0K', 'Depo Sorumlusu', 'depo', 1),
('satis', 'satis@muhasebe.com', '$2y$10$1pOQ55HivHeXjgez.aeltO28Y1rQVleZgOGgVwkBkDtkLIOM1Ii0K', 'Satış Temsilcisi', 'satis', 1);

-- Kategoriler
INSERT INTO `categories` (`name`, `description`) VALUES
('Elektronik', 'Elektronik ürünler'),
('Gıda', 'Gıda ürünleri'),
('Temizlik', 'Temizlik malzemeleri'),
('Ofis', 'Ofis malzemeleri'),
('Tekstil', 'Tekstil ürünleri');

-- Tedarikçiler
INSERT INTO `suppliers` (`name`, `tax_number`, `tax_office`, `phone`, `email`, `address`, `balance`) VALUES
('ABC Tedarik Ltd.', '1234567890', 'Kadıköy', '0216 123 45 67', 'info@abctedarik.com', 'İstanbul, Kadıköy', 5000.00),
('XYZ Gıda A.Ş.', '9876543210', 'Şişli', '0212 987 65 43', 'info@xyzgida.com', 'İstanbul, Şişli', 0.00),
('DEF Elektronik', '5555555555', 'Beşiktaş', '0212 555 55 55', 'info@defelektronik.com', 'İstanbul, Beşiktaş', 2500.00);

-- Müşteriler
INSERT INTO `customers` (`name`, `tax_number`, `tax_office`, `phone`, `email`, `address`, `balance`) VALUES
('Örnek Mağaza A.Ş.', '1111111111', 'Kadıköy', '0216 111 11 11', 'info@ornekmagaza.com', 'İstanbul, Kadıköy', 1500.00),
('Test Ticaret Ltd.', '2222222222', 'Şişli', '0212 222 22 22', 'info@testticaret.com', 'İstanbul, Şişli', 0.00),
('Demo Firma', '3333333333', 'Beşiktaş', '0212 333 33 33', 'info@demofirma.com', 'İstanbul, Beşiktaş', -500.00);

-- Ürünler
INSERT INTO `products` (`barcode`, `name`, `category_id`, `supplier_id`, `unit`, `purchase_price`, `sale_price`, `stock_quantity`, `min_stock_level`, `status`) VALUES
('8690123456789', 'Laptop Bilgisayar', 1, 3, 'adet', 8000.00, 12000.00, 5, 2, 1),
('8690123456790', 'Klavye', 1, 3, 'adet', 150.00, 250.00, 25, 10, 1),
('8690123456791', 'Mouse', 1, 3, 'adet', 50.00, 100.00, 50, 20, 1),
('8690123456792', 'Pirinç 5kg', 2, 2, 'adet', 45.00, 65.00, 100, 30, 1),
('8690123456793', 'Makarna 500g', 2, 2, 'adet', 8.00, 12.00, 200, 50, 1),
('8690123456794', 'Deterjan 2kg', 3, 1, 'adet', 35.00, 55.00, 15, 10, 1),
('8690123456795', 'Yumuşatıcı 1L', 3, 1, 'adet', 25.00, 40.00, 8, 5, 1),
('8690123456796', 'A4 Kağıt', 4, 1, 'paket', 45.00, 70.00, 30, 15, 1),
('8690123456797', 'Kalem Seti', 4, 1, 'adet', 15.00, 25.00, 75, 30, 1),
('8690123456798', 'Tişört', 5, 1, 'adet', 50.00, 90.00, 40, 15, 1);

-- Banka Hesapları
INSERT INTO `bank_accounts` (`bank_name`, `account_name`, `account_number`, `iban`, `balance`, `status`) VALUES
('Ziraat Bankası', 'Ana Hesap', '1234567890', 'TR330001001234567891234567', 50000.00, 1),
('İş Bankası', 'Ticari Hesap', '9876543210', 'TR640006400987654321098765', 25000.00, 1);

-- Örnek Satış Faturası
INSERT INTO `sales_invoices` (`invoice_number`, `customer_id`, `invoice_date`, `due_date`, `subtotal`, `tax_rate`, `tax_amount`, `discount`, `total`, `paid_amount`, `status`, `created_by`) VALUES
('SAT-2024-001', 1, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 30 DAY), 12500.00, 18.00, 2250.00, 0.00, 14750.00, 0.00, 'pending', 1);

INSERT INTO `sales_invoice_items` (`invoice_id`, `product_id`, `quantity`, `unit_price`, `discount`, `total`) VALUES
(1, 1, 1, 12000.00, 0.00, 12000.00),
(1, 2, 2, 250.00, 0.00, 500.00);

-- Örnek Alış Faturası
INSERT INTO `purchase_invoices` (`invoice_number`, `supplier_id`, `invoice_date`, `due_date`, `subtotal`, `tax_rate`, `tax_amount`, `discount`, `total`, `paid_amount`, `status`, `created_by`) VALUES
('ALIS-2024-001', 1, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 30 DAY), 500.00, 18.00, 90.00, 0.00, 590.00, 0.00, 'pending', 1);

INSERT INTO `purchase_invoice_items` (`invoice_id`, `product_id`, `quantity`, `unit_price`, `discount`, `total`) VALUES
(1, 4, 10, 45.00, 0.00, 450.00),
(1, 5, 20, 8.00, 0.00, 160.00);

-- Örnek Kasa Hareketleri
INSERT INTO `cash_transactions` (`transaction_type`, `category`, `amount`, `description`, `reference_type`, `created_by`) VALUES
('income', 'Satış', 14750.00, 'Satış faturası ödemesi', 'invoice', 1),
('expense', 'Gider', 500.00, 'Ofis kirası', 'other', 1);

-- Örnek Banka Hareketleri
INSERT INTO `bank_transactions` (`bank_account_id`, `transaction_type`, `amount`, `description`, `reference_type`, `created_by`) VALUES
(1, 'income', 5000.00, 'Müşteri ödemesi', 'payment', 1),
(1, 'expense', 2000.00, 'Tedarikçi ödemesi', 'payment', 1);

