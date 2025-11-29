<?php


require_once 'config/config.php';

echo "<h2>Şifre Düzeltme İşlemi</h2>";

try {
    $db = new Database();
    $conn = $db->getConnection();
    
    $new_password = '123456';
    $new_hash = password_hash($new_password, PASSWORD_DEFAULT);
    
    echo "Yeni hash oluşturuldu: <code>" . substr($new_hash, 0, 50) . "...</code><br><br>";
 
    $users = ['admin', 'muhasebe', 'depo', 'satis'];
    
    $stmt = $conn->prepare("UPDATE users SET password = ? WHERE username = ?");
    
    foreach ($users as $username) {
        $stmt->execute([$new_hash, $username]);
        echo "✅ <strong>$username</strong> kullanıcısının şifresi güncellendi<br>";
    }
    
    echo "<br><h3>✅ Tüm şifreler başarıyla güncellendi!</h3>";
    echo "<p>Artık şu bilgilerle giriş yapabilirsiniz:</p>";
    echo "<ul>";
    echo "<li>Kullanıcı: <strong>admin</strong> - Şifre: <strong>123456</strong></li>";
    echo "<li>Kullanıcı: <strong>muhasebe</strong> - Şifre: <strong>123456</strong></li>";
    echo "<li>Kullanıcı: <strong>depo</strong> - Şifre: <strong>123456</strong></li>";
    echo "<li>Kullanıcı: <strong>satis</strong> - Şifre: <strong>123456</strong></li>";
    echo "</ul>";
    
    echo "<p><a href='login.php' style='background: #4CAF50; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Giriş Sayfasına Git</a></p>";
    
} catch (Exception $e) {
    echo "❌ Hata: " . $e->getMessage() . "<br>";
    echo "<p>Lütfen:</p>";
    echo "<ol>";
    echo "<li>Veritabanı bağlantısını kontrol edin (config/database.php)</li>";
    echo "<li>MySQL servisinin çalıştığından emin olun</li>";
    echo "<li>Veritabanının oluşturulduğundan emin olun</li>";
    echo "</ol>";
}

?>

<style>
body { font-family: Arial, sans-serif; padding: 40px; background: #f5f5f5; }
h2 { color: #333; }
h3 { color: #4CAF50; }
code { background: #f4f4f4; padding: 2px 5px; border-radius: 3px; }
ul { background: white; padding: 20px; border-radius: 5px; }
li { margin: 10px 0; }
</style>

