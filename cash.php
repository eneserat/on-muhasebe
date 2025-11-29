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
    <title>Kasa İşlemleri - Ön Muhasebe Otomasyonu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="ml-64 p-6">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Kasa İşlemleri</h1>
                <p class="text-gray-600">Kasa giriş ve çıkış işlemlerini yönetin</p>
            </div>
            <button onclick="openTransactionModal()" class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-6 py-3 rounded-lg hover:from-blue-700 hover:to-purple-700 transition-all shadow-lg">
                <i class="fas fa-plus mr-2"></i>Yeni İşlem
            </button>
        </div>

       
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <div class="bg-gradient-to-r from-green-500 to-green-600 text-white rounded-lg shadow-md p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm opacity-90">Toplam Giriş</p>
                        <p class="text-2xl font-bold" id="totalIncome">0 ₺</p>
                    </div>
                    <i class="fas fa-arrow-up text-3xl opacity-75"></i>
                </div>
            </div>
            <div class="bg-gradient-to-r from-red-500 to-red-600 text-white rounded-lg shadow-md p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm opacity-90">Toplam Çıkış</p>
                        <p class="text-2xl font-bold" id="totalExpense">0 ₺</p>
                    </div>
                    <i class="fas fa-arrow-down text-3xl opacity-75"></i>
                </div>
            </div>
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg shadow-md p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm opacity-90">Kasa Bakiyesi</p>
                        <p class="text-2xl font-bold" id="cashBalance">0 ₺</p>
                    </div>
                    <i class="fas fa-wallet text-3xl opacity-75"></i>
                </div>
            </div>
        </div>

        
        <div class="bg-white rounded-lg shadow-md p-4 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <select id="typeFilter" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 outline-none">
                    <option value="">Tüm İşlemler</option>
                    <option value="income">Giriş</option>
                    <option value="expense">Çıkış</option>
                </select>
                <input type="date" id="dateFrom" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 outline-none">
                <input type="date" id="dateTo" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 outline-none">
            </div>
        </div>

        
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Tarih</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Tip</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Kategori</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Açıklama</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Tutar</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">İşlemler</th>
                        </tr>
                    </thead>
                    <tbody id="transactionsTable" class="divide-y divide-gray-200">
                        
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    
    <div id="transactionModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-2xl w-full max-w-md m-4">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-800">Yeni İşlem</h2>
                    <button onclick="closeTransactionModal()" class="text-gray-500 hover:text-gray-700">
                        <i class="fas fa-times text-2xl"></i>
                    </button>
                </div>

                <form id="transactionForm" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">İşlem Tipi *</label>
                        <select id="transactionType" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 outline-none">
                            <option value="">Seçin</option>
                            <option value="income">Giriş</option>
                            <option value="expense">Çıkış</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kategori *</label>
                        <input type="text" id="category" required placeholder="Örn: Satış, Gider, vb." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tutar (₺) *</label>
                        <input type="number" step="0.01" id="amount" required min="0.01" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Açıklama</label>
                        <textarea id="description" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 outline-none"></textarea>
                    </div>

                    <div class="flex justify-end space-x-4 pt-4">
                        <button type="button" onclick="closeTransactionModal()" class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition-all">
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
            loadTransactions();
            document.getElementById('typeFilter').addEventListener('change', loadTransactions);
            document.getElementById('dateFrom').addEventListener('change', loadTransactions);
            document.getElementById('dateTo').addEventListener('change', loadTransactions);
            document.getElementById('transactionForm').addEventListener('submit', saveTransaction);
        });

        async function loadTransactions() {
            try {
                const type = document.getElementById('typeFilter').value;
                const dateFrom = document.getElementById('dateFrom').value;
                const dateTo = document.getElementById('dateTo').value;
                
                let url = 'api/cash.php?';
                if (type) url += `type=${type}&`;
                if (dateFrom) url += `date_from=${dateFrom}&`;
                if (dateTo) url += `date_to=${dateTo}&`;
                
                const response = await fetch(url);
                const result = await response.json();
                
                if (result.success) {
                    displayTransactions(result.data.transactions);
                    updateBalance(result.data.balance);
                }
            } catch (error) {
                console.error('İşlemler yüklenirken hata:', error);
            }
        }

        function displayTransactions(transactions) {
            const tbody = document.getElementById('transactionsTable');
            
            if (transactions.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" class="px-6 py-8 text-center text-gray-500">İşlem bulunamadı</td></tr>';
                return;
            }
            
            let totalIncome = 0;
            let totalExpense = 0;
            
            tbody.innerHTML = transactions.map(transaction => {
                const isIncome = transaction.transaction_type === 'income';
                if (isIncome) totalIncome += parseFloat(transaction.amount);
                else totalExpense += parseFloat(transaction.amount);
                
                return `
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">${new Date(transaction.created_at).toLocaleDateString('tr-TR')}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded-full text-xs font-semibold ${isIncome ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}">
                                ${isIncome ? 'Giriş' : 'Çıkış'}
                            </span>
                        </td>
                        <td class="px-6 py-4">${transaction.category}</td>
                        <td class="px-6 py-4">${transaction.description || '-'}</td>
                        <td class="px-6 py-4 font-semibold ${isIncome ? 'text-green-600' : 'text-red-600'}">
                            ${isIncome ? '+' : '-'}${formatMoney(transaction.amount)}
                        </td>
                        <td class="px-6 py-4">
                            <button onclick="deleteTransaction(${transaction.id})" class="text-red-600 hover:text-red-800">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
            }).join('');
            
            document.getElementById('totalIncome').textContent = formatMoney(totalIncome);
            document.getElementById('totalExpense').textContent = formatMoney(totalExpense);
        }

        function updateBalance(balance) {
            document.getElementById('cashBalance').textContent = formatMoney(balance);
        }

        function openTransactionModal() {
            document.getElementById('transactionModal').classList.remove('hidden');
        }

        function closeTransactionModal() {
            document.getElementById('transactionModal').classList.add('hidden');
            document.getElementById('transactionForm').reset();
        }

        async function saveTransaction(e) {
            e.preventDefault();
            
            const data = {
                transaction_type: document.getElementById('transactionType').value,
                category: document.getElementById('category').value,
                amount: parseFloat(document.getElementById('amount').value),
                description: document.getElementById('description').value
            };
            
            try {
                const response = await fetch('api/cash.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });
                
                const result = await response.json();
                
                if (result.success) {
                    closeTransactionModal();
                    loadTransactions();
                    alert('İşlem kaydedildi');
                } else {
                    alert('Hata: ' + result.message);
                }
            } catch (error) {
                console.error('İşlem kaydedilirken hata:', error);
            }
        }

        async function deleteTransaction(id) {
            if (!confirm('Bu işlemi silmek istediğinize emin misiniz?')) return;
            
            try {
                const response = await fetch(`api/cash.php?id=${id}`, {
                    method: 'DELETE'
                });
                
                const result = await response.json();
                
                if (result.success) {
                    loadTransactions();
                    alert('İşlem silindi');
                } else {
                    alert('Hata: ' + result.message);
                }
            } catch (error) {
                console.error('İşlem silinirken hata:', error);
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

