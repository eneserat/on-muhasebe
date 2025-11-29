<?php
require_once '../config/config.php';
checkAuth();

header('Content-Type: application/json; charset=utf-8');

$action = $_GET['action'] ?? '';

$db = new Database();
$conn = $db->getConnection();

switch ($action) {
    case 'dashboard':
        // Dashboard özet verileri
        $stats = [];
        
        // Toplam stok değeri
        $stmt = $conn->query("SELECT SUM(stock_quantity * purchase_price) as total FROM products WHERE status = 1");
        $stats['total_stock_value'] = floatval($stmt->fetch()['total'] ?? 0);
        
        // Kritik stok sayısı
        $stmt = $conn->query("SELECT COUNT(*) as count FROM products WHERE stock_quantity <= min_stock_level AND status = 1");
        $stats['critical_stock_count'] = intval($stmt->fetch()['count'] ?? 0);
        
        // Bugünkü satışlar
        $stmt = $conn->query("SELECT SUM(total) as total FROM sales_invoices WHERE DATE(invoice_date) = CURDATE()");
        $stats['today_sales'] = floatval($stmt->fetch()['total'] ?? 0);
        
        // Bu ay satışlar
        $stmt = $conn->query("SELECT SUM(total) as total FROM sales_invoices WHERE MONTH(invoice_date) = MONTH(CURDATE()) AND YEAR(invoice_date) = YEAR(CURDATE())");
        $stats['month_sales'] = floatval($stmt->fetch()['total'] ?? 0);
        
        // Toplam müşteri alacağı
        $stmt = $conn->query("SELECT SUM(balance) as total FROM customers WHERE balance > 0");
        $stats['customer_receivables'] = floatval($stmt->fetch()['total'] ?? 0);
        
        // Toplam tedarikçi borcu
        $stmt = $conn->query("SELECT SUM(balance) as total FROM suppliers WHERE balance > 0");
        $stats['supplier_debt'] = floatval($stmt->fetch()['total'] ?? 0);
        
        // Kasa bakiyesi
        $stmt = $conn->query("
            SELECT 
                SUM(CASE WHEN transaction_type = 'income' THEN amount ELSE 0 END) - 
                SUM(CASE WHEN transaction_type = 'expense' THEN amount ELSE 0 END) as balance
            FROM cash_transactions
        ");
        $stats['cash_balance'] = floatval($stmt->fetch()['balance'] ?? 0);
        
        // Son 7 gün satış grafiği
        $stmt = $conn->query("
            SELECT DATE(invoice_date) as date, SUM(total) as total
            FROM sales_invoices
            WHERE invoice_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
            GROUP BY DATE(invoice_date)
            ORDER BY date
        ");
        $stats['sales_chart'] = $stmt->fetchAll();
        
        successResponse('Dashboard verileri', $stats);
        break;
        
    case 'sales_report':
        $date_from = $_GET['date_from'] ?? date('Y-m-01');
        $date_to = $_GET['date_to'] ?? date('Y-m-d');
        
        // Ürün bazlı satış raporu
        $stmt = $conn->prepare("
            SELECT 
                p.id, p.name, p.barcode,
                SUM(si.quantity) as total_quantity,
                SUM(si.total) as total_amount,
                COUNT(DISTINCT si.invoice_id) as invoice_count
            FROM sales_invoice_items si
            JOIN products p ON si.product_id = p.id
            JOIN sales_invoices inv ON si.invoice_id = inv.id
            WHERE inv.invoice_date BETWEEN ? AND ?
            GROUP BY p.id, p.name, p.barcode
            ORDER BY total_amount DESC
        ");
        $stmt->execute([$date_from, $date_to]);
        $report = $stmt->fetchAll();
        
        successResponse('Satış raporu', $report);
        break;
        
    case 'profit_loss':
        $date_from = $_GET['date_from'] ?? date('Y-m-01');
        $date_to = $_GET['date_to'] ?? date('Y-m-d');
        
        // Gelir
        $stmt = $conn->prepare("SELECT SUM(total) as total FROM sales_invoices WHERE invoice_date BETWEEN ? AND ?");
        $stmt->execute([$date_from, $date_to]);
        $income = floatval($stmt->fetch()['total'] ?? 0);
        
        // Gider (alış faturaları)
        $stmt = $conn->prepare("SELECT SUM(total) as total FROM purchase_invoices WHERE invoice_date BETWEEN ? AND ?");
        $stmt->execute([$date_from, $date_to]);
        $expense = floatval($stmt->fetch()['total'] ?? 0);
        
        // Kasa giderleri
        $stmt = $conn->prepare("SELECT SUM(amount) as total FROM cash_transactions WHERE transaction_type = 'expense' AND DATE(created_at) BETWEEN ? AND ?");
        $stmt->execute([$date_from, $date_to]);
        $cash_expense = floatval($stmt->fetch()['total'] ?? 0);
        
        $profit = $income - $expense - $cash_expense;
        
        successResponse('Kar-zarar raporu', [
            'income' => $income,
            'expense' => $expense + $cash_expense,
            'profit' => $profit,
            'profit_rate' => $income > 0 ? ($profit / $income) * 100 : 0
        ]);
        break;
        
    default:
        errorResponse('Geçersiz rapor tipi', 400);
}

