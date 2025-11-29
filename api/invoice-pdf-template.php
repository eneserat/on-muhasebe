<?php
// Bu dosya invoice-pdf.php'den include edilir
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
            font-size: 11px;
            color: #000;
            background: #fff;
        }
        .invoice-container {
            max-width: 100%;
            margin: 0 auto;
            padding: 10mm;
        }
        .header {
            border-bottom: 3px solid #000;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .header-top {
            display: table;
            width: 100%;
            margin-bottom: 15px;
        }
        .company-info {
            display: table-cell;
            width: 60%;
            vertical-align: top;
        }
        .invoice-info {
            display: table-cell;
            width: 40%;
            vertical-align: top;
            text-align: right;
        }
        .company-name {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 8px;
        }
        .invoice-title {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 8px;
        }
        .invoice-number {
            font-size: 14px;
            font-weight: bold;
        }
        .info-section {
            margin-bottom: 20px;
        }
        .info-box {
            padding: 12px;
            border: 1px solid #ddd;
            margin-bottom: 10px;
        }
        .info-box-title {
            font-weight: bold;
            font-size: 12px;
            margin-bottom: 8px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            font-size: 10px;
        }
        .items-table th {
            background: #333;
            color: #fff;
            padding: 8px 5px;
            text-align: left;
            font-weight: bold;
            border: 1px solid #000;
        }
        .items-table td {
            padding: 6px 5px;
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
            margin-top: 15px;
            margin-left: auto;
            width: 280px;
        }
        .total-row {
            display: table;
            width: 100%;
            margin-bottom: 5px;
        }
        .total-row > span {
            display: table-cell;
            padding: 6px;
            border-bottom: 1px solid #ddd;
        }
        .total-row > span:first-child {
            text-align: left;
            width: 60%;
        }
        .total-row > span:last-child {
            text-align: right;
            width: 40%;
        }
        .total-row.grand-total {
            font-size: 14px;
            font-weight: bold;
            border-top: 2px solid #000;
            border-bottom: 2px solid #000;
            padding: 10px 0;
            background: #f0f0f0;
        }
        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #ddd;
            font-size: 9px;
            color: #666;
            text-align: center;
        }
        .signature-section {
            margin-top: 30px;
            display: table;
            width: 100%;
        }
        .signature-box {
            display: table-cell;
            width: 50%;
            text-align: center;
        }
        .signature-line {
            border-top: 1px solid #000;
            margin-top: 40px;
            padding-top: 5px;
            font-size: 10px;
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
                    <div>Telefon: +90 (212) 123 45 67 | E-posta: info@muhasebe.com</div>
                    <div>Vergi Dairesi: Örnek Vergi Dairesi | Vergi No: 1234567890</div>
                </div>
                <div class="invoice-info">
                    <div class="invoice-title"><?php echo $type === 'sales' ? 'SATIŞ' : 'ALIŞ'; ?> FATURASI</div>
                    <div class="invoice-number">Fatura No: <?php echo htmlspecialchars($invoice['invoice_number']); ?></div>
                    <div>Tarih: <?php echo date('d.m.Y', strtotime($invoice['invoice_date'])); ?></div>
                    <?php if ($invoice['due_date']): ?>
                    <div>Vade: <?php echo date('d.m.Y', strtotime($invoice['due_date'])); ?></div>
                    <?php endif; ?>
                    <div>Durum: <?php 
                        $statusTexts = ['pending' => 'Beklemede', 'paid' => 'Ödendi', 'partial' => 'Kısmi', 'cancelled' => 'İptal'];
                        echo $statusTexts[$invoice['status']] ?? $invoice['status'];
                    ?></div>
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
        <div style="margin-top: 20px; padding: 12px; background: #f9f9f9; border: 1px solid #ddd; font-size: 10px;">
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
            Bu belge elektronik ortamda oluşturulmuş olup, yasal geçerliliğe sahiptir.<br>
            Oluşturulma: <?php echo date('d.m.Y H:i:s'); ?> | Oluşturan: <?php echo htmlspecialchars($invoice['created_by_name']); ?>
        </div>
    </div>
</body>
</html>

