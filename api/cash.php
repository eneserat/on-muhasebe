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
            $stmt = $conn->prepare("SELECT * FROM cash_transactions WHERE id = ?");
            $stmt->execute([$id]);
            $transaction = $stmt->fetch();
            
            if ($transaction) {
                successResponse('Kasa hareketi bulundu', $transaction);
            } else {
                errorResponse('Kasa hareketi bulunamadı', 404);
            }
        } else {
            $type = $_GET['type'] ?? '';
            $date_from = $_GET['date_from'] ?? '';
            $date_to = $_GET['date_to'] ?? '';
            
            $sql = "SELECT ct.*, u.full_name as created_by_name FROM cash_transactions ct LEFT JOIN users u ON ct.created_by = u.id WHERE 1=1";
            $params = [];
            
            if ($type) {
                $sql .= " AND ct.transaction_type = ?";
                $params[] = $type;
            }
            
            if ($date_from) {
                $sql .= " AND DATE(ct.created_at) >= ?";
                $params[] = $date_from;
            }
            
            if ($date_to) {
                $sql .= " AND DATE(ct.created_at) <= ?";
                $params[] = $date_to;
            }
            
            $sql .= " ORDER BY ct.created_at DESC";
            
            $stmt = $conn->prepare($sql);
            $stmt->execute($params);
            $transactions = $stmt->fetchAll();
            
            // Bakiye hesapla
            $stmt = $conn->query("
                SELECT 
                    SUM(CASE WHEN transaction_type = 'income' THEN amount ELSE 0 END) - 
                    SUM(CASE WHEN transaction_type = 'expense' THEN amount ELSE 0 END) as balance
                FROM cash_transactions
            ");
            $balance = floatval($stmt->fetch()['balance'] ?? 0);
            
            successResponse('Kasa hareketleri', [
                'transactions' => $transactions,
                'balance' => $balance
            ]);
        }
        break;
        
    case 'POST':
        checkPermission('muhasebe');
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        $transaction_type = $data['transaction_type'] ?? '';
        $category = clean($data['category'] ?? '');
        $amount = floatval($data['amount'] ?? 0);
        $description = clean($data['description'] ?? '');
        $reference_type = $data['reference_type'] ?? 'other';
        $reference_id = $data['reference_id'] ?? null;
        
        if (empty($transaction_type) || empty($category) || $amount <= 0) {
            errorResponse('Tüm alanlar gereklidir');
        }
        
        $stmt = $conn->prepare("
            INSERT INTO cash_transactions (transaction_type, category, amount, description, reference_type, reference_id, created_by)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        
        if ($stmt->execute([$transaction_type, $category, $amount, $description, $reference_type, $reference_id, $_SESSION['user_id']])) {
            $transaction_id = $conn->lastInsertId();
            successResponse('Kasa hareketi eklendi', ['id' => $transaction_id]);
        } else {
            errorResponse('Kasa hareketi eklenirken hata oluştu');
        }
        break;
        
    case 'DELETE':
        checkPermission('muhasebe');
        
        if (!$id) {
            errorResponse('Hareket ID gereklidir');
        }
        
        $stmt = $conn->prepare("DELETE FROM cash_transactions WHERE id = ?");
        if ($stmt->execute([$id])) {
            successResponse('Kasa hareketi silindi');
        } else {
            errorResponse('Kasa hareketi silinirken hata oluştu');
        }
        break;
        
    default:
        errorResponse('Geçersiz istek', 405);
}

