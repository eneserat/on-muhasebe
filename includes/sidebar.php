<aside class="fixed left-0 top-0 h-full w-64 bg-gradient-to-b from-gray-800 to-gray-900 text-white shadow-2xl">
    <div class="p-6">
        <div class="flex items-center mb-8">
            <div class="bg-gradient-to-r from-purple-600 to-blue-600 w-12 h-12 rounded-lg flex items-center justify-center mr-3">
                <i class="fas fa-calculator text-white text-xl"></i>
            </div>
            <div>
                <h2 class="text-lg font-bold">Ön Muhasebe</h2>
                <p class="text-xs text-gray-400">Otomasyon Sistemi</p>
            </div>
        </div>

        <nav class="space-y-2">
            <a href="index.php" class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-700 transition-all <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'bg-gray-700' : ''; ?>">
                <i class="fas fa-home w-5 mr-3"></i>
                <span>Dashboard</span>
            </a>

            <a href="products.php" class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-700 transition-all <?php echo basename($_SERVER['PHP_SELF']) == 'products.php' ? 'bg-gray-700' : ''; ?>">
                <i class="fas fa-box w-5 mr-3"></i>
                <span>Stok Yönetimi</span>
            </a>

            <a href="customers.php" class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-700 transition-all <?php echo basename($_SERVER['PHP_SELF']) == 'customers.php' ? 'bg-gray-700' : ''; ?>">
                <i class="fas fa-users w-5 mr-3"></i>
                <span>Müşteriler</span>
            </a>

            <a href="suppliers.php" class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-700 transition-all <?php echo basename($_SERVER['PHP_SELF']) == 'suppliers.php' ? 'bg-gray-700' : ''; ?>">
                <i class="fas fa-truck w-5 mr-3"></i>
                <span>Tedarikçiler</span>
            </a>

            <a href="sales-invoice.php" class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-700 transition-all <?php echo basename($_SERVER['PHP_SELF']) == 'sales-invoice.php' ? 'bg-gray-700' : ''; ?>">
                <i class="fas fa-file-invoice-dollar w-5 mr-3"></i>
                <span>Satış Faturası</span>
            </a>

            <a href="purchase-invoice.php" class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-700 transition-all <?php echo basename($_SERVER['PHP_SELF']) == 'purchase-invoice.php' ? 'bg-gray-700' : ''; ?>">
                <i class="fas fa-file-invoice w-5 mr-3"></i>
                <span>Alış Faturası</span>
            </a>

            <a href="cash.php" class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-700 transition-all <?php echo basename($_SERVER['PHP_SELF']) == 'cash.php' ? 'bg-gray-700' : ''; ?>">
                <i class="fas fa-wallet w-5 mr-3"></i>
                <span>Kasa İşlemleri</span>
            </a>

            <a href="reports.php" class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-700 transition-all <?php echo basename($_SERVER['PHP_SELF']) == 'reports.php' ? 'bg-gray-700' : ''; ?>">
                <i class="fas fa-chart-bar w-5 mr-3"></i>
                <span>Raporlar</span>
            </a>
        </nav>
    </div>

    <div class="absolute bottom-0 w-full p-6 border-t border-gray-700">
        <div class="flex items-center mb-4">
            <div class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center mr-3">
                <i class="fas fa-user"></i>
            </div>
            <div class="flex-1">
                <p class="text-sm font-semibold"><?php echo htmlspecialchars($_SESSION['full_name'] ?? 'Kullanıcı'); ?></p>
                <p class="text-xs text-gray-400"><?php echo htmlspecialchars($_SESSION['user_role'] ?? 'rol'); ?></p>
            </div>
        </div>
        <a href="api/auth.php?action=logout" class="block w-full text-center bg-red-600 hover:bg-red-700 py-2 px-4 rounded-lg transition-all">
            <i class="fas fa-sign-out-alt mr-2"></i>Çıkış Yap
        </a>
    </div>
</aside>

