<?php
require_once '../config/config.php';
checkAuth();

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];
$id = $_GET['id'] ?? null;

$db = new Database();
$conn = $db->getConnection();

switch ($method) {
    case 'GET':
        if ($id) {
            $stmt = $conn->prepare("SELECT * FROM customers WHERE id = ?");
            $stmt->execute([$id]);
            $customer = $stmt->fetch();
            
            if ($customer) {
                // Son işlemler
                $stmt = $conn->prepare("
                    SELECT * FROM sales_invoices WHERE customer_id = ? 
                    ORDER BY invoice_date DESC LIMIT 10
                ");
                $stmt->execute([$id]);
                $customer['recent_invoices'] = $stmt->fetchAll();
                
                successResponse('Müşteri bulundu', $customer);
            } else {
                errorResponse('Müşteri bulunamadı', 404);
            }
        } else {
            $search = $_GET['search'] ?? '';
            
            $sql = "SELECT * FROM customers WHERE 1=1";
            $params = [];
            
            if ($search) {
                $sql .= " AND (name LIKE ? OR tax_number LIKE ? OR phone LIKE ?)";
                $searchParam = "%$search%";
                $params = [$searchParam, $searchParam, $searchParam];
            }
            
            $sql .= " ORDER BY name";
            
            $stmt = $conn->prepare($sql);
            $stmt->execute($params);
            $customers = $stmt->fetchAll();
            
            successResponse('Müşteriler listelendi', $customers);
        }
        break;
        
    case 'POST':
        checkPermission('muhasebe');
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        $name = clean($data['name'] ?? '');
        $tax_number = clean($data['tax_number'] ?? '');
        $tax_office = clean($data['tax_office'] ?? '');
        $phone = clean($data['phone'] ?? '');
        $email = clean($data['email'] ?? '');
        $address = clean($data['address'] ?? '');
        
        if (empty($name)) {
            errorResponse('Müşteri adı gereklidir');
        }
        
        $stmt = $conn->prepare("
            INSERT INTO customers (name, tax_number, tax_office, phone, email, address)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        
        if ($stmt->execute([$name, $tax_number, $tax_office, $phone, $email, $address])) {
            $customer_id = $conn->lastInsertId();
            successResponse('Müşteri eklendi', ['id' => $customer_id]);
        } else {
            errorResponse('Müşteri eklenirken hata oluştu');
        }
        break;
        
    case 'PUT':
        checkPermission('muhasebe');
        
        if (!$id) {
            errorResponse('Müşteri ID gereklidir');
        }
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        $name = clean($data['name'] ?? '');
        $tax_number = clean($data['tax_number'] ?? '');
        $tax_office = clean($data['tax_office'] ?? '');
        $phone = clean($data['phone'] ?? '');
        $email = clean($data['email'] ?? '');
        $address = clean($data['address'] ?? '');
        
        $stmt = $conn->prepare("
            UPDATE customers 
            SET name = ?, tax_number = ?, tax_office = ?, phone = ?, email = ?, address = ?
            WHERE id = ?
        ");
        
        if ($stmt->execute([$name, $tax_number, $tax_office, $phone, $email, $address, $id])) {
            successResponse('Müşteri güncellendi');
        } else {
            errorResponse('Müşteri güncellenirken hata oluştu');
        }
        break;
        
    case 'DELETE':
        checkPermission('muhasebe');
        
        if (!$id) {
            errorResponse('Müşteri ID gereklidir');
        }
        
        $stmt = $conn->prepare("DELETE FROM customers WHERE id = ?");
        if ($stmt->execute([$id])) {
            successResponse('Müşteri silindi');
        } else {
            errorResponse('Müşteri silinirken hata oluştu');
        }
        break;
        
    default:
        errorResponse('Geçersiz istek', 405);
}

