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
            $stmt = $conn->prepare("SELECT * FROM suppliers WHERE id = ?");
            $stmt->execute([$id]);
            $supplier = $stmt->fetch();
            
            if ($supplier) {
                successResponse('Tedarikçi bulundu', $supplier);
            } else {
                errorResponse('Tedarikçi bulunamadı', 404);
            }
        } else {
            $search = $_GET['search'] ?? '';
            
            $sql = "SELECT * FROM suppliers WHERE 1=1";
            $params = [];
            
            if ($search) {
                $sql .= " AND (name LIKE ? OR tax_number LIKE ?)";
                $searchParam = "%$search%";
                $params = [$searchParam, $searchParam];
            }
            
            $sql .= " ORDER BY name";
            
            $stmt = $conn->prepare($sql);
            $stmt->execute($params);
            $suppliers = $stmt->fetchAll();
            
            successResponse('Tedarikçiler listelendi', $suppliers);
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
            errorResponse('Tedarikçi adı gereklidir');
        }
        
        $stmt = $conn->prepare("
            INSERT INTO suppliers (name, tax_number, tax_office, phone, email, address)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        
        if ($stmt->execute([$name, $tax_number, $tax_office, $phone, $email, $address])) {
            $supplier_id = $conn->lastInsertId();
            successResponse('Tedarikçi eklendi', ['id' => $supplier_id]);
        } else {
            errorResponse('Tedarikçi eklenirken hata oluştu');
        }
        break;
        
    case 'PUT':
        checkPermission('muhasebe');
        
        if (!$id) {
            errorResponse('Tedarikçi ID gereklidir');
        }
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        $name = clean($data['name'] ?? '');
        $tax_number = clean($data['tax_number'] ?? '');
        $tax_office = clean($data['tax_office'] ?? '');
        $phone = clean($data['phone'] ?? '');
        $email = clean($data['email'] ?? '');
        $address = clean($data['address'] ?? '');
        
        $stmt = $conn->prepare("
            UPDATE suppliers 
            SET name = ?, tax_number = ?, tax_office = ?, phone = ?, email = ?, address = ?
            WHERE id = ?
        ");
        
        if ($stmt->execute([$name, $tax_number, $tax_office, $phone, $email, $address, $id])) {
            successResponse('Tedarikçi güncellendi');
        } else {
            errorResponse('Tedarikçi güncellenirken hata oluştu');
        }
        break;
        
    case 'DELETE':
        checkPermission('muhasebe');
        
        if (!$id) {
            errorResponse('Tedarikçi ID gereklidir');
        }
        
        $stmt = $conn->prepare("DELETE FROM suppliers WHERE id = ?");
        if ($stmt->execute([$id])) {
            successResponse('Tedarikçi silindi');
        } else {
            errorResponse('Tedarikçi silinirken hata oluştu');
        }
        break;
        
    default:
        errorResponse('Geçersiz istek', 405);
}

