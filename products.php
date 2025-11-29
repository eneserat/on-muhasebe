<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stok Yönetimi - Ön Muhasebe Otomasyonu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .stock-red { background-color: #fee2e2; border-left: 4px solid #ef4444; }
        .stock-orange { background-color: #fed7aa; border-left: 4px solid #f97316; }
        .stock-green { background-color: #dcfce7; border-left: 4px solid #22c55e; }
    </style>
</head>
<body class="bg-gray-50">
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="ml-64 p-6">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Stok Yönetimi</h1>
                <p class="text-gray-600">Ürünleri görüntüleyin, ekleyin ve düzenleyin</p>
            </div>
            <button onclick="openProductModal()" class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-6 py-3 rounded-lg hover:from-blue-700 hover:to-purple-700 transition-all shadow-lg">
                <i class="fas fa-plus mr-2"></i>Yeni Ürün Ekle
            </button>
        </div>

       
        <div class="bg-white rounded-lg shadow-md p-4 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <input type="text" id="searchInput" placeholder="Ürün adı veya barkod ara..." 
                    class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 outline-none">
                <select id="categoryFilter" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 outline-none">
                    <option value="">Tüm Kategoriler</option>
                </select>
                <label class="flex items-center">
                    <input type="checkbox" id="lowStockFilter" class="mr-2">
                    <span>Sadece kritik stok</span>
                </label>
            </div>
        </div>

        
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Barkod</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Ürün Adı</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Kategori</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Stok</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Alış Fiyatı</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Satış Fiyatı</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">İşlemler</th>
                        </tr>
                    </thead>
                    <tbody id="productsTable" class="divide-y divide-gray-200">
                       
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    
    <div id="productModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto m-4">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-800" id="modalTitle">Yeni Ürün Ekle</h2>
                    <button onclick="closeProductModal()" class="text-gray-500 hover:text-gray-700">
                        <i class="fas fa-times text-2xl"></i>
                    </button>
                </div>

                <form id="productForm" class="space-y-4">
                    <input type="hidden" id="productId">
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Barkod</label>
                            <input type="text" id="barcode" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Ürün Adı *</label>
                            <input type="text" id="name" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                            <select id="categoryId" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 outline-none">
                                <option value="">Kategori Seçin</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tedarikçi</label>
                            <select id="supplierId" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 outline-none">
                                <option value="">Tedarikçi Seçin</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Birim</label>
                            <input type="text" id="unit" value="adet" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Stok Miktarı</label>
                            <input type="number" step="0.01" id="stockQuantity" value="0" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Minimum Stok Seviyesi</label>
                            <input type="number" step="0.01" id="minStockLevel" value="0" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Alış Fiyatı (₺)</label>
                            <input type="number" step="0.01" id="purchasePrice" value="0" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Satış Fiyatı (₺)</label>
                        <input type="number" step="0.01" id="salePrice" value="0" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 outline-none">
                    </div>

                    <div class="flex justify-end space-x-4 pt-4">
                        <button type="button" onclick="closeProductModal()" class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition-all">
                            İptal
                        </button>
                        <button type="submit" class="px-6 py-2 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-lg hover:from-blue-700 hover:to-purple-700 transition-all">
                            Kaydet
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="assets/js/products.js"></script>
</body>
</html>

