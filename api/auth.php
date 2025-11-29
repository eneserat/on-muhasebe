<?php
require_once '../config/config.php';

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

$db = new Database();
$conn = $db->getConnection();

switch ($method) {
    case 'POST':
        if ($action === 'login') {
            $data = json_decode(file_get_contents('php://input'), true);
            
            $username = clean($data['username'] ?? '');
            $password = $data['password'] ?? '';
            
            if (empty($username) || empty($password)) {
                errorResponse('Kullanıcı adı ve şifre gereklidir');
            }
            
            $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND status = 1");
            $stmt->execute([$username]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['user_role'] = $user['role'];
                $_SESSION['full_name'] = $user['full_name'];
                
                successResponse('Giriş başarılı', [
                    'user' => [
                        'id' => $user['id'],
                        'username' => $user['username'],
                        'full_name' => $user['full_name'],
                        'role' => $user['role']
                    ]
                ]);
            } else {
                errorResponse('Kullanıcı adı veya şifre hatalı', 401);
            }
        }
        break;
        
    case 'GET':
        if ($action === 'logout') {
            session_destroy();
            successResponse('Çıkış yapıldı');
        } elseif ($action === 'check') {
            if (isset($_SESSION['user_id'])) {
                successResponse('Oturum aktif', [
                    'user' => [
                        'id' => $_SESSION['user_id'],
                        'username' => $_SESSION['username'],
                        'full_name' => $_SESSION['full_name'],
                        'role' => $_SESSION['user_role']
                    ]
                ]);
            } else {
                errorResponse('Oturum bulunamadı', 401);
            }
        }
        break;
        
    default:
        errorResponse('Geçersiz istek', 405);
}

