<?php

require_once 'config/config.php';

echo "<h2>Veritabanı Bağlantı Testi</h2>";

try {
    $db = new Database();
    $conn = $db->getConnection();
    echo "✅ Veritabanı bağlantısı başarılı!<br><br>";
    
   
    $stmt = $conn->query("SELECT id, username, email, role, status FROM users");
    $users = $stmt->fetchAll();
    
    echo "<h3>Veritabanındaki Kullanıcılar:</h3>";
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Kullanıcı Adı</th><th>E-posta</th><th>Rol</th><th>Durum</th></tr>";
    
    if (empty($users)) {
        echo "<tr><td colspan='5'>❌ Hiç kullanıcı bulunamadı! Veritabanını import etmeniz gerekiyor.</td></tr>";
    } else {
        foreach ($users as $user) {
            echo "<tr>";
            echo "<td>" . $user['id'] . "</td>";
            echo "<td>" . $user['username'] . "</td>";
            echo "<td>" . $user['email'] . "</td>";
            echo "<td>" . $user['role'] . "</td>";
            echo "<td>" . ($user['status'] ? 'Aktif' : 'Pasif') . "</td>";
            echo "</tr>";
        }
    }
    echo "</table><br>";
    
   
    echo "<h3>Şifre Testi:</h3>";
    $test_password = '123456';
    
    foreach ($users as $user) {
        $stmt = $conn->prepare("SELECT password FROM users WHERE username = ?");
        $stmt->execute([$user['username']]);
        $user_data = $stmt->fetch();
        
        if ($user_data) {
            $hash = $user_data['password'];
            $verify = password_verify($test_password, $hash);
            
            echo "Kullanıcı: <strong>" . $user['username'] . "</strong> - ";
            if ($verify) {
                echo "✅ Şifre doğru (123456)<br>";
            } else {
                echo "❌ Şifre yanlış! Hash: " . substr($hash, 0, 30) . "...<br>";
            }
        }
    }
    
    
    echo "<br><h3>Yeni Şifre Hash'i Oluştur:</h3>";
    $new_hash = password_hash('123456', PASSWORD_DEFAULT);
    echo "Yeni hash: <code>" . $new_hash . "</code><br>";
    echo "<br>Eğer şifreler çalışmıyorsa, aşağıdaki SQL'i çalıştırın:<br>";
    echo "<textarea style='width:100%; height:100px;'>";
    echo "UPDATE users SET password = '" . $new_hash . "' WHERE username = 'admin';";
    echo "UPDATE users SET password = '" . $new_hash . "' WHERE username = 'muhasebe';";
    echo "UPDATE users SET password = '" . $new_hash . "' WHERE username = 'depo';";
    echo "UPDATE users SET password = '" . $new_hash . "' WHERE username = 'satis';";
    echo "</textarea>";
    
} catch (Exception $e) {
    echo "❌ Hata: " . $e->getMessage() . "<br>";
    echo "<br><strong>Çözüm:</strong><br>";
    echo "1. MySQL servisinin çalıştığından emin olun<br>";
    echo "2. config/database.php dosyasındaki bilgileri kontrol edin<br>";
    echo "3. Veritabanının oluşturulduğundan emin olun<br>";
}

?>

<style>
body { font-family: Arial, sans-serif; padding: 20px; }
table { border-collapse: collapse; margin: 10px 0; }
th, td { padding: 8px; text-align: left; }
th { background-color: #4CAF50; color: white; }
code { background: #f4f4f4; padding: 2px 5px; border-radius: 3px; }
</style>

