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
    <title>Tedarikçiler - Ön Muhasebe Otomasyonu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="ml-64 p-6">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Tedarikçi Yönetimi</h1>
                <p class="text-gray-600">Tedarikçi bilgilerini yönetin</p>
            </div>
            <button onclick="openSupplierModal()" class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-6 py-3 rounded-lg hover:from-blue-700 hover:to-purple-700 transition-all shadow-lg">
                <i class="fas fa-plus mr-2"></i>Yeni Tedarikçi Ekle
            </button>
        </div>

        <div class="bg-white rounded-lg shadow-md p-4 mb-6">
            <input type="text" id="searchInput" placeholder="Tedarikçi ara..." 
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 outline-none">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="suppliersGrid">
            
        </div>
    </div>

    
    <div id="supplierModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto m-4">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-800" id="modalTitle">Yeni Tedarikçi Ekle</h2>
                    <button onclick="closeSupplierModal()" class="text-gray-500 hover:text-gray-700">
                        <i class="fas fa-times text-2xl"></i>
                    </button>
                </div>

                <form id="supplierForm" class="space-y-4">
                    <input type="hidden" id="supplierId">
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tedarikçi Adı *</label>
                            <input type="text" id="name" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Vergi No</label>
                            <input type="text" id="taxNumber" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Vergi Dairesi</label>
                            <input type="text" id="taxOffice" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Telefon</label>
                            <input type="text" id="phone" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">E-posta</label>
                        <input type="email" id="email" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Adres</label>
                        <textarea id="address" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 outline-none"></textarea>
                    </div>

                    <div class="flex justify-end space-x-4 pt-4">
                        <button type="button" onclick="closeSupplierModal()" class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition-all">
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

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            loadSuppliers();
            document.getElementById('searchInput').addEventListener('input', loadSuppliers);
            document.getElementById('supplierForm').addEventListener('submit', saveSupplier);
        });

        async function loadSuppliers() {
            try {
                const search = document.getElementById('searchInput').value;
                const url = search ? `api/suppliers.php?search=${encodeURIComponent(search)}` : 'api/suppliers.php';
                
                const response = await fetch(url);
                const result = await response.json();
                
                if (result.success) {
                    displaySuppliers(result.data);
                }
            } catch (error) {
                console.error('Tedarikçiler yüklenirken hata:', error);
            }
        }

        function displaySuppliers(suppliers) {
            const grid = document.getElementById('suppliersGrid');
            
            if (suppliers.length === 0) {
                grid.innerHTML = '<div class="col-span-full text-center text-gray-500 py-8">Tedarikçi bulunamadı</div>';
                return;
            }
            
            grid.innerHTML = suppliers.map(supplier => {
                const balance = parseFloat(supplier.balance);
                const balanceClass = balance > 0 ? 'text-red-600' : balance < 0 ? 'text-green-600' : 'text-gray-600';
                const balanceIcon = balance > 0 ? 'fa-arrow-down' : balance < 0 ? 'fa-arrow-up' : 'fa-equals';
                
                return `
                    <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-all">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h3 class="text-xl font-bold text-gray-800">${supplier.name}</h3>
                                <p class="text-sm text-gray-600">${supplier.tax_number || 'Vergi No: -'}</p>
                            </div>
                            <div class="flex space-x-2">
                                <button onclick="editSupplier(${supplier.id})" class="text-blue-600 hover:text-blue-800">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button onclick="deleteSupplier(${supplier.id})" class="text-red-600 hover:text-red-800">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="space-y-2 text-sm">
                            <p><i class="fas fa-phone mr-2 text-gray-400"></i>${supplier.phone || '-'}</p>
                            <p><i class="fas fa-envelope mr-2 text-gray-400"></i>${supplier.email || '-'}</p>
                        </div>
                        
                        <div class="mt-4 pt-4 border-t border-gray-200">
                            <p class="text-sm text-gray-600 mb-1">Bakiye (Borç)</p>
                            <p class="text-lg font-bold ${balanceClass}">
                                <i class="fas ${balanceIcon} mr-2"></i>${formatMoney(Math.abs(balance))}
                            </p>
                        </div>
                    </div>
                `;
            }).join('');
        }

        function openSupplierModal(id = null) {
            document.getElementById('supplierModal').classList.remove('hidden');
            document.getElementById('supplierId').value = id || '';
            document.getElementById('modalTitle').textContent = id ? 'Tedarikçi Düzenle' : 'Yeni Tedarikçi Ekle';
            
            if (id) {
                loadSupplier(id);
            } else {
                document.getElementById('supplierForm').reset();
            }
        }

        function closeSupplierModal() {
            document.getElementById('supplierModal').classList.add('hidden');
            document.getElementById('supplierForm').reset();
        }

        async function loadSupplier(id) {
            try {
                const response = await fetch(`api/suppliers.php?id=${id}`);
                const result = await response.json();
                
                if (result.success) {
                    const s = result.data;
                    document.getElementById('supplierId').value = s.id;
                    document.getElementById('name').value = s.name;
                    document.getElementById('taxNumber').value = s.tax_number || '';
                    document.getElementById('taxOffice').value = s.tax_office || '';
                    document.getElementById('phone').value = s.phone || '';
                    document.getElementById('email').value = s.email || '';
                    document.getElementById('address').value = s.address || '';
                }
            } catch (error) {
                console.error('Tedarikçi yüklenirken hata:', error);
            }
        }

        async function saveSupplier(e) {
            e.preventDefault();
            
            const id = document.getElementById('supplierId').value;
            const data = {
                name: document.getElementById('name').value,
                tax_number: document.getElementById('taxNumber').value,
                tax_office: document.getElementById('taxOffice').value,
                phone: document.getElementById('phone').value,
                email: document.getElementById('email').value,
                address: document.getElementById('address').value
            };
            
            try {
                const url = id ? `api/suppliers.php?id=${id}` : 'api/suppliers.php';
                const method = id ? 'PUT' : 'POST';
                
                const response = await fetch(url, {
                    method: method,
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });
                
                const result = await response.json();
                
                if (result.success) {
                    closeSupplierModal();
                    loadSuppliers();
                    alert('Tedarikçi kaydedildi');
                } else {
                    alert('Hata: ' + result.message);
                }
            } catch (error) {
                console.error('Tedarikçi kaydedilirken hata:', error);
            }
        }

        async function editSupplier(id) {
            openSupplierModal(id);
        }

        async function deleteSupplier(id) {
            if (!confirm('Bu tedarikçiyi silmek istediğinize emin misiniz?')) return;
            
            try {
                const response = await fetch(`api/suppliers.php?id=${id}`, {
                    method: 'DELETE'
                });
                
                const result = await response.json();
                
                if (result.success) {
                    loadSuppliers();
                    alert('Tedarikçi silindi');
                } else {
                    alert('Hata: ' + result.message);
                }
            } catch (error) {
                console.error('Tedarikçi silinirken hata:', error);
            }
        }

        function formatMoney(amount) {
            return new Intl.NumberFormat('tr-TR', {
                style: 'currency',
                currency: 'TRY'
            }).format(amount);
        }
    </script>
</body>
</html>

