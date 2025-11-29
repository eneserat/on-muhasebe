<?php
/**
 * Helper Fonksiyonlar
 */

/**
 * Güvenli veri temizleme
 */
function clean($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * JSON response gönder
 */
function jsonResponse($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

/**
 * Başarılı response
 */
function successResponse($message, $data = null) {
    jsonResponse([
        'success' => true,
        'message' => $message,
        'data' => $data
    ]);
}

/**
 * Hata response
 */
function errorResponse($message, $status = 400) {
    jsonResponse([
        'success' => false,
        'message' => $message
    ], $status);
}

/**
 * Kullanıcı giriş kontrolü
 */
function checkAuth() {
    if (!isset($_SESSION['user_id'])) {
        errorResponse('Oturum açmanız gerekiyor', 401);
    }
}

/**
 * Yetki kontrolü
 */
function checkPermission($required_role) {
    checkAuth();
    $user_role = $_SESSION['user_role'] ?? '';
    
    $roles = [
        'admin' => ['admin'],
        'muhasebe' => ['admin', 'muhasebe'],
        'depo' => ['admin', 'depo', 'muhasebe'],
        'satis' => ['admin', 'satis', 'muhasebe']
    ];
    
    if (!in_array($user_role, $roles[$required_role] ?? [])) {
        errorResponse('Bu işlem için yetkiniz yok', 403);
    }
}

/**
 * Türkçe tarih formatı
 */
function turkishDate($date, $format = 'd.m.Y H:i') {
    $months = [
        'January' => 'Ocak', 'February' => 'Şubat', 'March' => 'Mart',
        'April' => 'Nisan', 'May' => 'Mayıs', 'June' => 'Haziran',
        'July' => 'Temmuz', 'August' => 'Ağustos', 'September' => 'Eylül',
        'October' => 'Ekim', 'November' => 'Kasım', 'December' => 'Aralık'
    ];
    
    $days = [
        'Monday' => 'Pazartesi', 'Tuesday' => 'Salı', 'Wednesday' => 'Çarşamba',
        'Thursday' => 'Perşembe', 'Friday' => 'Cuma', 'Saturday' => 'Cumartesi',
        'Sunday' => 'Pazar'
    ];
    
    $timestamp = is_numeric($date) ? $date : strtotime($date);
    $formatted = date($format, $timestamp);
    
    foreach ($months as $en => $tr) {
        $formatted = str_replace($en, $tr, $formatted);
    }
    
    foreach ($days as $en => $tr) {
        $formatted = str_replace($en, $tr, $formatted);
    }
    
    return $formatted;
}

/**
 * Para formatı
 */
function moneyFormat($amount) {
    return number_format($amount, 2, ',', '.') . ' ₺';
}

/**
 * Stok durumu renk kodu
 */
function getStockColor($current, $min) {
    if ($current <= 0) return 'red';
    if ($current <= $min) return 'orange';
    return 'green';
}

