<?php
require_once '../config/config.php';
checkAuth();

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];
// PUT ve DELETE istekleri için method override kontrolü
if ($method === 'POST' && isset($_SERVER['HTTP_X_HTTP_METHOD_OVERRIDE'])) {
    $method = $_SERVER['HTTP_X_HTTP_METHOD_OVERRIDE'];
}
$action = $_GET['action'] ?? '';
$type = $_GET['type'] ?? 'sales'; // sales veya purchase
$id = $_GET['id'] ?? null;

$db = new Database();
$conn = $db->getConnection();

$invoice_table = $type === 'sales' ? 'sales_invoices' : 'purchase_invoices';
$invoice_items_table = $type === 'sales' ? 'sales_invoice_items' : 'purchase_invoice_items';
$relation_table = $type === 'sales' ? 'customers' : 'suppliers';
$relation_id = $type === 'sales' ? 'customer_id' : 'supplier_id';

switch ($method) {
    case 'GET':
        if ($id) {
            // Tek fatura getir
            $stmt = $conn->prepare("
                SELECT i.*, r.name as relation_name, u.full_name as created_by_name
                FROM $invoice_table i
                LEFT JOIN $relation_table r ON i.$relation_id = r.id
                LEFT JOIN users u ON i.created_by = u.id
                WHERE i.id = ?
            ");
            $stmt->execute([$id]);
            $invoice = $stmt->fetch();
            
            if ($invoice) {
                // Fatura kalemleri
                $stmt = $conn->prepare("
                    SELECT it.*, p.name as product_name, p.barcode
                    FROM $invoice_items_table it
                    JOIN products p ON it.product_id = p.id
                    WHERE it.invoice_id = ?
                ");
                $stmt->execute([$id]);
                $invoice['items'] = $stmt->fetchAll();
                
                successResponse('Fatura bulundu', $invoice);
            } else {
                errorResponse('Fatura bulunamadı', 404);
            }
        } else {
            // Fatura listesi
            $status = $_GET['status'] ?? '';
            $date_from = $_GET['date_from'] ?? '';
            $date_to = $_GET['date_to'] ?? '';
            
            $sql = "
                SELECT i.*, r.name as relation_name, u.full_name as created_by_name
                FROM $invoice_table i
                LEFT JOIN $relation_table r ON i.$relation_id = r.id
                LEFT JOIN users u ON i.created_by = u.id
                WHERE 1=1
            ";
            $params = [];
            
            if ($status) {
                $sql .= " AND i.status = ?";
                $params[] = $status;
            }
            
            if ($date_from) {
                $sql .= " AND i.invoice_date >= ?";
                $params[] = $date_from;
            }
            
            if ($date_to) {
                $sql .= " AND i.invoice_date <= ?";
                $params[] = $date_to;
            }
            
            $sql .= " ORDER BY i.invoice_date DESC, i.id DESC";
            
            $stmt = $conn->prepare($sql);
            $stmt->execute($params);
            $invoices = $stmt->fetchAll();
            
            successResponse('Faturalar listelendi', $invoices);
        }
        break;
        
    case 'POST':
        checkPermission('satis');
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        $relation_id_val = $data[$relation_id] ?? null;
        $invoice_date = $data['invoice_date'] ?? date('Y-m-d');
        $due_date = $data['due_date'] ?? null;
        $items = $data['items'] ?? [];
        $tax_rate = floatval($data['tax_rate'] ?? 18.00);
        $discount = floatval($data['discount'] ?? 0);
        $notes = clean($data['notes'] ?? '');
        
        if (empty($items)) {
            errorResponse('Fatura kalemleri gereklidir');
        }
        
        // Fatura numarası oluştur
        $prefix = $type === 'sales' ? 'SAT' : 'ALIS';
        $stmt = $conn->prepare("SELECT COUNT(*) as count FROM $invoice_table WHERE invoice_number LIKE ?");
        $stmt->execute(["$prefix-%"]);
        $count = $stmt->fetch()['count'] + 1;
        $invoice_number = $prefix . '-' . date('Y') . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
        
        // Toplam hesapla
        $subtotal = 0;
        foreach ($items as $item) {
            $quantity = floatval($item['quantity']);
            $unit_price = floatval($item['unit_price']);
            $item_discount = floatval($item['discount'] ?? 0);
            $subtotal += ($quantity * $unit_price) - $item_discount;
        }
        
        $tax_amount = ($subtotal - $discount) * ($tax_rate / 100);
        $total = $subtotal - $discount + $tax_amount;
        
        // Faturayı kaydet
        $conn->beginTransaction();
        
        try {
            $stmt = $conn->prepare("
                INSERT INTO $invoice_table 
                (invoice_number, $relation_id, invoice_date, due_date, subtotal, tax_rate, tax_amount, discount, total, notes, created_by)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([
                $invoice_number, $relation_id_val, $invoice_date, $due_date,
                $subtotal, $tax_rate, $tax_amount, $discount, $total, $notes,
                $_SESSION['user_id']
            ]);
            
            $invoice_id = $conn->lastInsertId();
            
            // Kalemleri kaydet ve stok güncelle
            foreach ($items as $item) {
                $product_id = intval($item['product_id']);
                $quantity = floatval($item['quantity']);
                $unit_price = floatval($item['unit_price']);
                $item_discount = floatval($item['discount'] ?? 0);
                $item_total = ($quantity * $unit_price) - $item_discount;
                
                $stmt = $conn->prepare("
                    INSERT INTO $invoice_items_table (invoice_id, product_id, quantity, unit_price, discount, total)
                    VALUES (?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([$invoice_id, $product_id, $quantity, $unit_price, $item_discount, $item_total]);
                
                // Stok güncelle
                if ($type === 'sales') {
                    // Satış: stok azalt
                    $stmt = $conn->prepare("UPDATE products SET stock_quantity = stock_quantity - ? WHERE id = ?");
                } else {
                    // Alış: stok artır
                    $stmt = $conn->prepare("UPDATE products SET stock_quantity = stock_quantity + ? WHERE id = ?");
                }
                $stmt->execute([$quantity, $product_id]);
            }
            
            // Cari hesap bakiyesini güncelle
            if ($relation_id_val) {
                if ($type === 'sales') {
                    // Müşteri alacağı artar
                    $stmt = $conn->prepare("UPDATE $relation_table SET balance = balance + ? WHERE id = ?");
                } else {
                    // Tedarikçi borcu artar
                    $stmt = $conn->prepare("UPDATE $relation_table SET balance = balance + ? WHERE id = ?");
                }
                $stmt->execute([$total, $relation_id_val]);
            }
            
            $conn->commit();
            successResponse('Fatura oluşturuldu', ['id' => $invoice_id, 'invoice_number' => $invoice_number]);
            
        } catch (Exception $e) {
            $conn->rollBack();
            errorResponse('Fatura oluşturulurken hata: ' . $e->getMessage());
        }
        break;
        
    case 'PUT':
        checkPermission('satis');
        
        if (!$id) {
            errorResponse('Fatura ID gereklidir');
        }
        
        $data = json_decode(file_get_contents('php://input'), true);
        $status = $data['status'] ?? '';
        $paid_amount = $data['paid_amount'] ?? null;
        
        if ($status) {
            $stmt = $conn->prepare("UPDATE $invoice_table SET status = ? WHERE id = ?");
            $stmt->execute([$status, $id]);
        }
        
        if ($paid_amount !== null) {
            $paid_amount = floatval($paid_amount);
            $stmt = $conn->prepare("UPDATE $invoice_table SET paid_amount = ? WHERE id = ?");
            $stmt->execute([$paid_amount, $id]);
        }
        
        successResponse('Fatura güncellendi');
        break;
        
    default:
        errorResponse('Geçersiz istek', 405);
}

