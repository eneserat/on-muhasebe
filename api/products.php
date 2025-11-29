<?php
require_once '../config/config.php';
checkAuth();

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';
$id = $_GET['id'] ?? null;

$db = new Database();
$conn = $db->getConnection();

switch ($method) {
    case 'GET':
        if ($id) {
            // Tek ürün getir
            $stmt = $conn->prepare("
                SELECT p.*, c.name as category_name, s.name as supplier_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                LEFT JOIN suppliers s ON p.supplier_id = s.id 
                WHERE p.id = ?
            ");
            $stmt->execute([$id]);
            $product = $stmt->fetch();
            
            if ($product) {
                successResponse('Ürün bulundu', $product);
            } else {
                errorResponse('Ürün bulunamadı', 404);
            }
        } else {
            // Tüm ürünler
            $search = $_GET['search'] ?? '';
            $category_id = $_GET['category_id'] ?? '';
            $low_stock = $_GET['low_stock'] ?? '';
            
            $sql = "
                SELECT p.*, c.name as category_name, s.name as supplier_name,
                CASE 
                    WHEN p.stock_quantity <= 0 THEN 'red'
                    WHEN p.stock_quantity <= p.min_stock_level THEN 'orange'
                    ELSE 'green'
                END as stock_color
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                LEFT JOIN suppliers s ON p.supplier_id = s.id 
                WHERE 1=1
            ";
            $params = [];
            
            if ($search) {
                $sql .= " AND (p.name LIKE ? OR p.barcode LIKE ?)";
                $params[] = "%$search%";
                $params[] = "%$search%";
            }
            
            if ($category_id) {
                $sql .= " AND p.category_id = ?";
                $params[] = $category_id;
            }
            
            if ($low_stock === '1') {
                $sql .= " AND p.stock_quantity <= p.min_stock_level";
            }
            
            $sql .= " ORDER BY p.name";
            
            $stmt = $conn->prepare($sql);
            $stmt->execute($params);
            $products = $stmt->fetchAll();
            
            successResponse('Ürünler listelendi', $products);
        }
        break;
        
    case 'POST':
        checkPermission('depo');
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        $barcode = clean($data['barcode'] ?? '');
        $name = clean($data['name'] ?? '');
        $category_id = $data['category_id'] ?? null;
        $supplier_id = $data['supplier_id'] ?? null;
        $unit = clean($data['unit'] ?? 'adet');
        $purchase_price = floatval($data['purchase_price'] ?? 0);
        $sale_price = floatval($data['sale_price'] ?? 0);
        $stock_quantity = floatval($data['stock_quantity'] ?? 0);
        $min_stock_level = floatval($data['min_stock_level'] ?? 0);
        
        if (empty($name)) {
            errorResponse('Ürün adı gereklidir');
        }
        
        // Barkod kontrolü
        if ($barcode) {
            $stmt = $conn->prepare("SELECT id FROM products WHERE barcode = ?");
            $stmt->execute([$barcode]);
            if ($stmt->fetch()) {
                errorResponse('Bu barkod zaten kullanılıyor');
            }
        }
        
        $stmt = $conn->prepare("
            INSERT INTO products (barcode, name, category_id, supplier_id, unit, purchase_price, sale_price, stock_quantity, min_stock_level)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        if ($stmt->execute([$barcode ?: null, $name, $category_id, $supplier_id, $unit, $purchase_price, $sale_price, $stock_quantity, $min_stock_level])) {
            $product_id = $conn->lastInsertId();
            successResponse('Ürün eklendi', ['id' => $product_id]);
        } else {
            errorResponse('Ürün eklenirken hata oluştu');
        }
        break;
        
    case 'PUT':
        checkPermission('depo');
        
        if (!$id) {
            errorResponse('Ürün ID gereklidir');
        }
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        $name = clean($data['name'] ?? '');
        $category_id = $data['category_id'] ?? null;
        $supplier_id = $data['supplier_id'] ?? null;
        $unit = clean($data['unit'] ?? 'adet');
        $purchase_price = floatval($data['purchase_price'] ?? 0);
        $sale_price = floatval($data['sale_price'] ?? 0);
        $stock_quantity = floatval($data['stock_quantity'] ?? 0);
        $min_stock_level = floatval($data['min_stock_level'] ?? 0);
        $status = intval($data['status'] ?? 1);
        
        $stmt = $conn->prepare("
            UPDATE products 
            SET name = ?, category_id = ?, supplier_id = ?, unit = ?, 
                purchase_price = ?, sale_price = ?, stock_quantity = ?, 
                min_stock_level = ?, status = ?
            WHERE id = ?
        ");
        
        if ($stmt->execute([$name, $category_id, $supplier_id, $unit, $purchase_price, $sale_price, $stock_quantity, $min_stock_level, $status, $id])) {
            successResponse('Ürün güncellendi');
        } else {
            errorResponse('Ürün güncellenirken hata oluştu');
        }
        break;
        
    case 'DELETE':
        checkPermission('depo');
        
        if (!$id) {
            errorResponse('Ürün ID gereklidir');
        }
        
        $stmt = $conn->prepare("UPDATE products SET status = 0 WHERE id = ?");
        if ($stmt->execute([$id])) {
            successResponse('Ürün silindi');
        } else {
            errorResponse('Ürün silinirken hata oluştu');
        }
        break;
        
    default:
        errorResponse('Geçersiz istek', 405);
}

