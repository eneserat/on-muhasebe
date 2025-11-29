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
            $stmt = $conn->prepare("SELECT * FROM categories WHERE id = ?");
            $stmt->execute([$id]);
            $category = $stmt->fetch();
            
            if ($category) {
                successResponse('Kategori bulundu', $category);
            } else {
                errorResponse('Kategori bulunamadı', 404);
            }
        } else {
            $stmt = $conn->query("SELECT * FROM categories ORDER BY name");
            $categories = $stmt->fetchAll();
            successResponse('Kategoriler listelendi', $categories);
        }
        break;
        
    case 'POST':
        checkPermission('depo');
        
        $data = json_decode(file_get_contents('php://input'), true);
        $name = clean($data['name'] ?? '');
        $description = clean($data['description'] ?? '');
        
        if (empty($name)) {
            errorResponse('Kategori adı gereklidir');
        }
        
        $stmt = $conn->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
        
        if ($stmt->execute([$name, $description])) {
            $category_id = $conn->lastInsertId();
            successResponse('Kategori eklendi', ['id' => $category_id]);
        } else {
            errorResponse('Kategori eklenirken hata oluştu');
        }
        break;
        
    case 'PUT':
        checkPermission('depo');
        
        if (!$id) {
            errorResponse('Kategori ID gereklidir');
        }
        
        $data = json_decode(file_get_contents('php://input'), true);
        $name = clean($data['name'] ?? '');
        $description = clean($data['description'] ?? '');
        
        $stmt = $conn->prepare("UPDATE categories SET name = ?, description = ? WHERE id = ?");
        
        if ($stmt->execute([$name, $description, $id])) {
            successResponse('Kategori güncellendi');
        } else {
            errorResponse('Kategori güncellenirken hata oluştu');
        }
        break;
        
    case 'DELETE':
        checkPermission('depo');
        
        if (!$id) {
            errorResponse('Kategori ID gereklidir');
        }
        
        // Kategori kullanılıyor mu kontrol et
        $stmt = $conn->prepare("SELECT COUNT(*) as count FROM products WHERE category_id = ?");
        $stmt->execute([$id]);
        if ($stmt->fetch()['count'] > 0) {
            errorResponse('Bu kategori kullanılıyor, silinemez');
        }
        
        $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
        if ($stmt->execute([$id])) {
            successResponse('Kategori silindi');
        } else {
            errorResponse('Kategori silinirken hata oluştu');
        }
        break;
        
    default:
        errorResponse('Geçersiz istek', 405);
}

