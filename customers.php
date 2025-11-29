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
    <title>Müşteriler - Ön Muhasebe Otomasyonu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="ml-64 p-6">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Müşteri Yönetimi</h1>
                <p class="text-gray-600">Müşteri bilgilerini yönetin</p>
            </div>
            <button onclick="openCustomerModal()" class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-6 py-3 rounded-lg hover:from-blue-700 hover:to-purple-700 transition-all shadow-lg">
                <i class="fas fa-plus mr-2"></i>Yeni Müşteri Ekle
            </button>
        </div>

        <div class="bg-white rounded-lg shadow-md p-4 mb-6">
            <input type="text" id="searchInput" placeholder="Müşteri ara..." 
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 outline-none">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="customersGrid">
           
        </div>
    </div>

    
    <div id="customerModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto m-4">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-800" id="modalTitle">Yeni Müşteri Ekle</h2>
                    <button onclick="closeCustomerModal()" class="text-gray-500 hover:text-gray-700">
                        <i class="fas fa-times text-2xl"></i>
                    </button>
                </div>

                <form id="customerForm" class="space-y-4">
                    <input type="hidden" id="customerId">
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Müşteri Adı *</label>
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
                        <button type="button" onclick="closeCustomerModal()" class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition-all">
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
            loadCustomers();
            document.getElementById('searchInput').addEventListener('input', loadCustomers);
            document.getElementById('customerForm').addEventListener('submit', saveCustomer);
        });

        async function loadCustomers() {
            try {
                const search = document.getElementById('searchInput').value;
                const url = search ? `api/customers.php?search=${encodeURIComponent(search)}` : 'api/customers.php';
                
                const response = await fetch(url);
                const result = await response.json();
                
                if (result.success) {
                    displayCustomers(result.data);
                }
            } catch (error) {
                console.error('Müşteriler yüklenirken hata:', error);
            }
        }

        function displayCustomers(customers) {
            const grid = document.getElementById('customersGrid');
            
            if (customers.length === 0) {
                grid.innerHTML = '<div class="col-span-full text-center text-gray-500 py-8">Müşteri bulunamadı</div>';
                return;
            }
            
            grid.innerHTML = customers.map(customer => {
                const balance = parseFloat(customer.balance);
                const balanceClass = balance > 0 ? 'text-green-600' : balance < 0 ? 'text-red-600' : 'text-gray-600';
                const balanceIcon = balance > 0 ? 'fa-arrow-up' : balance < 0 ? 'fa-arrow-down' : 'fa-equals';
                
                return `
                    <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-all">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h3 class="text-xl font-bold text-gray-800">${customer.name}</h3>
                                <p class="text-sm text-gray-600">${customer.tax_number || 'Vergi No: -'}</p>
                            </div>
                            <div class="flex space-x-2">
                                <button onclick="editCustomer(${customer.id})" class="text-blue-600 hover:text-blue-800">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button onclick="deleteCustomer(${customer.id})" class="text-red-600 hover:text-red-800">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="space-y-2 text-sm">
                            <p><i class="fas fa-phone mr-2 text-gray-400"></i>${customer.phone || '-'}</p>
                            <p><i class="fas fa-envelope mr-2 text-gray-400"></i>${customer.email || '-'}</p>
                        </div>
                        
                        <div class="mt-4 pt-4 border-t border-gray-200">
                            <p class="text-sm text-gray-600 mb-1">Bakiye</p>
                            <p class="text-lg font-bold ${balanceClass}">
                                <i class="fas ${balanceIcon} mr-2"></i>${formatMoney(Math.abs(balance))}
                            </p>
                        </div>
                    </div>
                `;
            }).join('');
        }

        function openCustomerModal(id = null) {
            document.getElementById('customerModal').classList.remove('hidden');
            document.getElementById('customerId').value = id || '';
            document.getElementById('modalTitle').textContent = id ? 'Müşteri Düzenle' : 'Yeni Müşteri Ekle';
            
            if (id) {
                loadCustomer(id);
            } else {
                document.getElementById('customerForm').reset();
            }
        }

        function closeCustomerModal() {
            document.getElementById('customerModal').classList.add('hidden');
            document.getElementById('customerForm').reset();
        }

        async function loadCustomer(id) {
            try {
                const response = await fetch(`api/customers.php?id=${id}`);
                const result = await response.json();
                
                if (result.success) {
                    const c = result.data;
                    document.getElementById('customerId').value = c.id;
                    document.getElementById('name').value = c.name;
                    document.getElementById('taxNumber').value = c.tax_number || '';
                    document.getElementById('taxOffice').value = c.tax_office || '';
                    document.getElementById('phone').value = c.phone || '';
                    document.getElementById('email').value = c.email || '';
                    document.getElementById('address').value = c.address || '';
                }
            } catch (error) {
                console.error('Müşteri yüklenirken hata:', error);
            }
        }

        async function saveCustomer(e) {
            e.preventDefault();
            
            const id = document.getElementById('customerId').value;
            const data = {
                name: document.getElementById('name').value,
                tax_number: document.getElementById('taxNumber').value,
                tax_office: document.getElementById('taxOffice').value,
                phone: document.getElementById('phone').value,
                email: document.getElementById('email').value,
                address: document.getElementById('address').value
            };
            
            try {
                const url = id ? `api/customers.php?id=${id}` : 'api/customers.php';
                const method = id ? 'PUT' : 'POST';
                
                const response = await fetch(url, {
                    method: method,
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });
                
                const result = await response.json();
                
                if (result.success) {
                    closeCustomerModal();
                    loadCustomers();
                    alert('Müşteri kaydedildi');
                } else {
                    alert('Hata: ' + result.message);
                }
            } catch (error) {
                console.error('Müşteri kaydedilirken hata:', error);
            }
        }

        async function editCustomer(id) {
            openCustomerModal(id);
        }

        async function deleteCustomer(id) {
            if (!confirm('Bu müşteriyi silmek istediğinize emin misiniz?')) return;
            
            try {
                const response = await fetch(`api/customers.php?id=${id}`, {
                    method: 'DELETE'
                });
                
                const result = await response.json();
                
                if (result.success) {
                    loadCustomers();
                    alert('Müşteri silindi');
                } else {
                    alert('Hata: ' + result.message);
                }
            } catch (error) {
                console.error('Müşteri silinirken hata:', error);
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

