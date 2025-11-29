<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

$step = $_GET['step'] ?? 1;
$error = '';
$success = '';


$db_host = $_POST['db_host'] ?? 'localhost';
$db_name = $_POST['db_name'] ?? 'on_muhasebe';
$db_user = $_POST['db_user'] ?? 'root';
$db_pass = $_POST['db_pass'] ?? '';

?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kurulum - Ön Muhasebe Otomasyonu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-purple-600 to-blue-600 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl p-8">
        <div class="text-center mb-8">
            <div class="bg-gradient-to-r from-purple-600 to-blue-600 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-calculator text-white text-3xl"></i>
            </div>
            <h1 class="text-3xl font-bold text-gray-800">Kurulum</h1>
            <p class="text-gray-600 mt-2">Ön Muhasebe Otomasyonu</p>
        </div>

        <?php if ($step == 1): ?>
            <form method="POST" action="?step=2" class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Veritabanı Sunucusu</label>
                    <input type="text" name="db_host" value="<?php echo htmlspecialchars($db_host); ?>" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-600 outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Veritabanı Adı</label>
                    <input type="text" name="db_name" value="<?php echo htmlspecialchars($db_name); ?>" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-600 outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kullanıcı Adı</label>
                    <input type="text" name="db_user" value="<?php echo htmlspecialchars($db_user); ?>" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-600 outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Şifre</label>
                    <input type="password" name="db_pass" value="<?php echo htmlspecialchars($db_pass); ?>"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-600 outline-none">
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-purple-600 to-blue-600 text-white font-bold py-3 px-4 rounded-lg hover:from-purple-700 hover:to-blue-700 transition-all">
                    <i class="fas fa-arrow-right mr-2"></i>Devam Et
                </button>
            </form>

        <?php elseif ($step == 2): ?>
            <?php
            try {
                
                $conn = new PDO("mysql:host=$db_host;charset=utf8mb4", $db_user, $db_pass);
                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            
                $conn->exec("CREATE DATABASE IF NOT EXISTS `$db_name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                $conn->exec("USE `$db_name`");

              
                $schema = file_get_contents('database/schema.sql');
               
                $schema = preg_replace('/USE\s+`[^`]+`;/i', '', $schema);
                
              
                $statements = array_filter(array_map('trim', explode(';', $schema)));
                foreach ($statements as $statement) {
                    if (!empty($statement)) {
                        $conn->exec($statement);
                    }
                }

               
                $seed = file_get_contents('database/seed.sql');
                $seed = preg_replace('/USE\s+`[^`]+`;/i', '', $seed);
                
                $statements = array_filter(array_map('trim', explode(';', $seed)));
                foreach ($statements as $statement) {
                    if (!empty($statement)) {
                        $conn->exec($statement);
                    }
                }

                $config_content = file_get_contents('config/database.php');
                $config_content = str_replace("private \$host = 'localhost';", "private \$host = '$db_host';", $config_content);
                $config_content = str_replace("private \$db_name = 'on_muhasebe';", "private \$db_name = '$db_name';", $config_content);
                $config_content = str_replace("private \$username = 'root';", "private \$username = '$db_user';", $config_content);
                $config_content = str_replace("private \$password = '';", "private \$password = '$db_pass';", $config_content);
                file_put_contents('config/database.php', $config_content);

                $success = 'Kurulum başarıyla tamamlandı!';
            } catch (Exception $e) {
                $error = 'Hata: ' . $e->getMessage();
            }
            ?>

            <?php if ($error): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
                    <i class="fas fa-exclamation-circle mr-2"></i><?php echo htmlspecialchars($error); ?>
                </div>
                <a href="?step=1" class="block w-full text-center bg-gray-600 text-white font-bold py-3 px-4 rounded-lg hover:bg-gray-700 transition-all">
                    <i class="fas fa-arrow-left mr-2"></i>Geri Dön
                </a>
            <?php else: ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
                    <i class="fas fa-check-circle mr-2"></i><?php echo htmlspecialchars($success); ?>
                </div>
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                    <p class="text-sm text-gray-700 mb-2"><strong>Varsayılan Giriş Bilgileri:</strong></p>
                    <p class="text-sm text-gray-600">Kullanıcı Adı: <strong>admin</strong></p>
                    <p class="text-sm text-gray-600">Şifre: <strong>123456</strong></p>
                </div>
                <a href="login.php" class="block w-full text-center bg-gradient-to-r from-purple-600 to-blue-600 text-white font-bold py-3 px-4 rounded-lg hover:from-purple-700 hover:to-blue-700 transition-all">
                    <i class="fas fa-sign-in-alt mr-2"></i>Giriş Sayfasına Git
                </a>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</body>
</html>

