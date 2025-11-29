<?php
require_once '../config/config.php';
checkAuth();

$type = $_GET['type'] ?? 'sales';
$id = $_GET['id'] ?? null;

if (!$id) {
    die('Fatura ID gereklidir');
}

$db = new Database();
$conn = $db->getConnection();

$invoice_table = $type === 'sales' ? 'sales_invoices' : 'purchase_invoices';
$invoice_items_table = $type === 'sales' ? 'sales_invoice_items' : 'purchase_invoice_items';
$relation_table = $type === 'sales' ? 'customers' : 'suppliers';
$relation_id = $type === 'sales' ? 'customer_id' : 'supplier_id';

// Fatura bilgilerini getir
$stmt = $conn->prepare("
    SELECT i.*, r.name as relation_name, r.tax_number as relation_tax_number, 
           r.tax_office as relation_tax_office, r.address as relation_address,
           r.phone as relation_phone, r.email as relation_email,
           u.full_name as created_by_name
    FROM $invoice_table i
    LEFT JOIN $relation_table r ON i.$relation_id = r.id
    LEFT JOIN users u ON i.created_by = u.id
    WHERE i.id = ?
");
$stmt->execute([$id]);
$invoice = $stmt->fetch();

if (!$invoice) {
    die('Fatura bulunamadı');
}

// Fatura kalemlerini getir
$stmt = $conn->prepare("
    SELECT it.*, p.name as product_name, p.barcode, p.unit
    FROM $invoice_items_table it
    JOIN products p ON it.product_id = p.id
    WHERE it.invoice_id = ?
");
$stmt->execute([$id]);
$items = $stmt->fetchAll();

// HTML içeriği oluştur
ob_start();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 12px;
            color: #000;
            background: #fff;
        }
        .invoice-container {
            max-width: 210mm;
            margin: 0 auto;
            padding: 20mm;
            background: #fff;
        }
        .header {
            border-bottom: 3px solid #000;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .header-top {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        .company-info {
            flex: 1;
        }
        .company-name {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .invoice-info {
            text-align: right;
        }
        .invoice-title {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .invoice-number {
            font-size: 16px;
            font-weight: bold;
        }
        .info-section {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
        }
        .info-box {
            flex: 1;
            padding: 15px;
            border: 1px solid #ddd;
            margin: 0 10px;
        }
        .info-box:first-child {
            margin-left: 0;
        }
        .info-box:last-child {
            margin-right: 0;
        }
        .info-box-title {
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 10px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .items-table th {
            background: #333;
            color: #fff;
            padding: 10px;
            text-align: left;
            font-weight: bold;
            border: 1px solid #000;
        }
        .items-table td {
            padding: 8px;
            border: 1px solid #ddd;
        }
        .items-table tr:nth-child(even) {
            background: #f9f9f9;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .totals-section {
            margin-top: 20px;
            margin-left: auto;
            width: 300px;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }
        .total-row.grand-total {
            font-size: 16px;
            font-weight: bold;
            border-top: 2px solid #000;
            border-bottom: 2px solid #000;
            padding: 12px;
            background: #f0f0f0;
        }
        .footer {
            margin-top: 50px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            font-size: 10px;
            color: #666;
        }
        .signature-section {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
        }
        .signature-box {
            width: 200px;
            text-align: center;
        }
        .signature-line {
            border-top: 1px solid #000;
            margin-top: 50px;
            padding-top: 5px;
        }
    </style>
</head>
<body>
    <div class="invoice-container">
        <!-- Header -->
        <div class="header">
            <div class="header-top">
                <div class="company-info">
                    <div class="company-name">ÖN MUHASEBE OTOMASYONU</div>
                    <div>Adres: İstanbul, Türkiye</div>
                    <div>Telefon: +90 (212) 123 45 67</div>
                    <div>E-posta: info@muhasebe.com</div>
                    <div>Vergi Dairesi: Örnek Vergi Dairesi</div>
                    <div>Vergi No: 1234567890</div>
                </div>
                <div class="invoice-info">
                    <div class="invoice-title"><?php echo $type === 'sales' ? 'SATIŞ' : 'ALIŞ'; ?> FATURASI</div>
                    <div class="invoice-number">Fatura No: <?php echo htmlspecialchars($invoice['invoice_number']); ?></div>
                    <div>Tarih: <?php echo date('d.m.Y', strtotime($invoice['invoice_date'])); ?></div>
                    <?php if ($invoice['due_date']): ?>
                    <div>Vade: <?php echo date('d.m.Y', strtotime($invoice['due_date'])); ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Bilgiler -->
        <div class="info-section">
            <div class="info-box">
                <div class="info-box-title"><?php echo $type === 'sales' ? 'MÜŞTERİ' : 'TEDARİKÇİ'; ?> BİLGİLERİ</div>
                <div><strong><?php echo htmlspecialchars($invoice['relation_name']); ?></strong></div>
                <?php if ($invoice['relation_tax_number']): ?>
                <div>Vergi No: <?php echo htmlspecialchars($invoice['relation_tax_number']); ?></div>
                <?php endif; ?>
                <?php if ($invoice['relation_tax_office']): ?>
                <div>Vergi Dairesi: <?php echo htmlspecialchars($invoice['relation_tax_office']); ?></div>
                <?php endif; ?>
                <?php if ($invoice['relation_address']): ?>
                <div>Adres: <?php echo htmlspecialchars($invoice['relation_address']); ?></div>
                <?php endif; ?>
                <?php if ($invoice['relation_phone']): ?>
                <div>Telefon: <?php echo htmlspecialchars($invoice['relation_phone']); ?></div>
                <?php endif; ?>
                <?php if ($invoice['relation_email']): ?>
                <div>E-posta: <?php echo htmlspecialchars($invoice['relation_email']); ?></div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Fatura Kalemleri -->
        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 5%;">#</th>
                    <th style="width: 35%;">Ürün Adı</th>
                    <th style="width: 10%;" class="text-center">Miktar</th>
                    <th style="width: 10%;" class="text-center">Birim</th>
                    <th style="width: 15%;" class="text-right">Birim Fiyat</th>
                    <th style="width: 10%;" class="text-right">İndirim</th>
                    <th style="width: 15%;" class="text-right">Toplam</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $counter = 1;
                foreach ($items as $item): 
                ?>
                <tr>
                    <td class="text-center"><?php echo $counter++; ?></td>
                    <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                    <td class="text-center"><?php echo number_format($item['quantity'], 2, ',', '.'); ?></td>
                    <td class="text-center"><?php echo htmlspecialchars($item['unit']); ?></td>
                    <td class="text-right"><?php echo number_format($item['unit_price'], 2, ',', '.'); ?> ₺</td>
                    <td class="text-right"><?php echo number_format($item['discount'], 2, ',', '.'); ?> ₺</td>
                    <td class="text-right"><strong><?php echo number_format($item['total'], 2, ',', '.'); ?> ₺</strong></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Toplamlar -->
        <div class="totals-section">
            <div class="total-row">
                <span>Ara Toplam:</span>
                <span><?php echo number_format($invoice['subtotal'], 2, ',', '.'); ?> ₺</span>
            </div>
            <?php if ($invoice['discount'] > 0): ?>
            <div class="total-row">
                <span>İndirim:</span>
                <span>-<?php echo number_format($invoice['discount'], 2, ',', '.'); ?> ₺</span>
            </div>
            <?php endif; ?>
            <div class="total-row">
                <span>KDV (%<?php echo $invoice['tax_rate']; ?>):</span>
                <span><?php echo number_format($invoice['tax_amount'], 2, ',', '.'); ?> ₺</span>
            </div>
            <div class="total-row grand-total">
                <span>GENEL TOPLAM:</span>
                <span><?php echo number_format($invoice['total'], 2, ',', '.'); ?> ₺</span>
            </div>
            <div class="total-row">
                <span>Ödenen:</span>
                <span><?php echo number_format($invoice['paid_amount'], 2, ',', '.'); ?> ₺</span>
            </div>
            <div class="total-row">
                <span>Kalan:</span>
                <span><strong><?php echo number_format($invoice['total'] - $invoice['paid_amount'], 2, ',', '.'); ?> ₺</strong></span>
            </div>
        </div>

        <?php if ($invoice['notes']): ?>
        <div style="margin-top: 30px; padding: 15px; background: #f9f9f9; border: 1px solid #ddd;">
            <strong>Notlar:</strong><br>
            <?php echo nl2br(htmlspecialchars($invoice['notes'])); ?>
        </div>
        <?php endif; ?>

        <!-- İmza -->
        <div class="signature-section">
            <div class="signature-box">
                <div class="signature-line">
                    <?php echo $type === 'sales' ? 'Müşteri İmzası' : 'Tedarikçi İmzası'; ?>
                </div>
            </div>
            <div class="signature-box">
                <div class="signature-line">
                    Firma İmzası
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <div style="text-align: center;">
                Bu belge elektronik ortamda oluşturulmuş olup, yasal geçerliliğe sahiptir.<br>
                Oluşturulma Tarihi: <?php echo date('d.m.Y H:i:s'); ?> | Oluşturan: <?php echo htmlspecialchars($invoice['created_by_name']); ?>
            </div>
        </div>
    </div>
</body>
</html>
<?php
$html = ob_get_clean();

// PDF oluşturma için mPDF veya basit HTML to PDF
// Eğer mPDF yüklü değilse, basit bir çözüm kullanacağız

// Basit PDF çözümü: HTML'i doğrudan göster ve tarayıcıdan PDF olarak kaydet
// Veya daha iyi bir çözüm için TCPDF/mPDF kullanılabilir

// mPDF kontrolü - eğer yüklüyse kullan
if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    require_once __DIR__ . '/../vendor/autoload.php';
    
    if (class_exists('Mpdf\Mpdf')) {
        try {
            $mpdf = new \Mpdf\Mpdf([
                'mode' => 'utf-8',
                'format' => 'A4',
                'orientation' => 'P',
                'margin_left' => 15,
                'margin_right' => 15,
                'margin_top' => 20,
                'margin_bottom' => 20,
            ]);
            
            $mpdf->WriteHTML($html);
            
            $filename = $invoice['invoice_number'] . '.pdf';
            $mpdf->Output($filename, 'D'); // D = Download
            exit;
        } catch (Exception $e) {
            // mPDF hatası varsa HTML göster
        }
    }
}

// mPDF yoksa HTML göster (tarayıcıdan PDF olarak kaydedilebilir)
header('Content-Type: text/html; charset=utf-8');

// HTML'e yazdır butonu ekle
$printButton = '<div style="position: fixed; top: 20px; right: 20px; z-index: 1000;" class="no-print">
    <button onclick="window.print()" style="background: #4CAF50; color: white; padding: 15px 30px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; box-shadow: 0 4px 6px rgba(0,0,0,0.3);">
        📄 Yazdır / PDF Olarak Kaydet
    </button>
</div>
<style>
@media print {
    .no-print { display: none !important; }
    body { margin: 0; }
}
</style>';

// HTML'in </body> etiketinden önce butonu ekle
$html = str_replace('</body>', $printButton . '</body>', $html);

echo $html;
?>

