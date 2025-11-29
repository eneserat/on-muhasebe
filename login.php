<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giriş - Ön Muhasebe Otomasyonu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    
    body {
        background: linear-gradient(135deg, #1E3A8A 0%, #374151 100%);
        font-family: 'Inter', sans-serif;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }

    .login-card {
        backdrop-filter: blur(12px);
        background: rgba(255, 255, 255, 0.9);
        padding: 40px;
        border-radius: 18px;
        width: 360px;
        max-width: 90%;
        box-shadow: 0 14px 30px rgba(0,0,0,0.18);
        transition: all 0.35s ease;
    }

  
    .login-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 18px 40px rgba(0,0,0,0.22);
    }


    .login-card h2 {
        margin: 0 0 24px 0;
        font-size: 2rem;
        font-weight: 700;
        color: #111827;
        text-align: center;
    }

  
    .login-card input[type="text"],
    .login-card input[type="password"] {
        width: 100%;
        padding: 14px 16px;
        margin-bottom: 18px;
        border: 1px solid #D1D5DB;
        border-radius: 10px;
        outline: none;
        font-size: 1rem;
        transition: all 0.3s ease;
        background-color: #F9FAFB;
        color: #111827;
        font-weight: 500;
    }

    /
    .login-card input.username::before {
        content: "Kullanıcı Adı";
        color: #6B7280;
    }

    .login-card input.password::before {
        content: "********";
        letter-spacing: 2px;
        color: #6B7280;
    }

    .login-card input:focus {
        border-color: #2563EB;
        box-shadow: 0 0 8px rgba(37, 99, 235, 0.4);
    }

    .login-card button {
        width: 100%;
        padding: 14px;
        border: none;
        border-radius: 12px;
        background-color: #2563EB;
        color: #fff;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .login-card button:hover {
        background-color: #1D4ED8;
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }

    .login-card p {
        font-size: 0.9rem;
        color: #6B7280;
        text-align: center;
        margin-top: 12px;
    }
</style>

</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="login-card rounded-2xl shadow-2xl p-8 w-full max-w-md">
        <div class="text-center mb-8">
            <div class="bg-gradient-to-r from-purple-600 to-blue-600 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-calculator text-white text-3xl"></i>
            </div>
            <h1 class="text-3xl font-bold text-gray-800">Ön Muhasebe Soft</h1>
            <p class="text-gray-600 mt-2">Otomasyon Sistemi</p>
        </div>

        <form id="loginForm" class="space-y-6">
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">
                    <i class="fas fa-user mr-2"></i>Kullanıcı Adı
                </label>
                <input type="text" id="username" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-600 focus:border-transparent outline-none transition-all">
            </div>

            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">
                    <i class="fas fa-lock mr-2"></i>Şifre
                </label>
                <input type="password" id="password" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-600 focus:border-transparent outline-none transition-all">
            </div>

            <div id="errorMessage" class="hidden bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg"></div>

            <button type="submit" 
                class="w-full bg-gradient-to-r from-purple-600 to-blue-600 text-white font-bold py-3 px-4 rounded-lg hover:from-purple-700 hover:to-blue-700 transition-all transform hover:scale-105 shadow-lg">
                <i class="fas fa-sign-in-alt mr-2"></i>Giriş Yap
            </button>
        </form>

        <div class="mt-6 text-center text-sm text-gray-600">
            <!-- <p>Demo: admin / 123456</p> -->
        </div>
    </div>

    <script>
        document.getElementById('loginForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            const errorDiv = document.getElementById('errorMessage');
            
            try {
                const response = await fetch('api/auth.php?action=login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ username, password })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    window.location.href = 'index.php';
                } else {
                    errorDiv.textContent = data.message;
                    errorDiv.classList.remove('hidden');
                }
            } catch (error) {
                errorDiv.textContent = 'Bağlantı hatası oluştu';
                errorDiv.classList.remove('hidden');
            }
        });
    </script>
</body>
</html>

