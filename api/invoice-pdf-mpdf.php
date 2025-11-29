<?php
/**
 * PDF Fatura Oluşturma (mPDF ile)
 * mPDF kütüphanesi gereklidir: composer require mpdf/mpdf
 */

require_once '../config/config.php';
checkAuth();

// mPDF kontrolü
if (!class_exists('Mpdf\Mpdf')) {
    // mPDF yoksa basit HTML göster
    header('Location: invoice-pdf.php?' . $_SERVER['QUERY_STRING']);
    exit;
}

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
include 'invoice-pdf-template.php';
$html = ob_get_clean();

// mPDF ile PDF oluştur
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
    $mpdf->Output($filename, 'D'); // D = Download, I = Inline
} catch (Exception $e) {
    die('PDF oluşturma hatası: ' . $e->getMessage());
}

