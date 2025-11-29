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
    <title>Raporlar - Ön Muhasebe Otomasyonu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="ml-64 p-6">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Raporlar</h1>

        
        <div class="bg-white rounded-lg shadow-md p-4 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Başlangıç Tarihi</label>
                    <input type="date" id="dateFrom" value="<?php echo date('Y-m-01'); ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Bitiş Tarihi</label>
                    <input type="date" id="dateTo" value="<?php echo date('Y-m-d'); ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 outline-none">
                </div>
                <div class="flex items-end">
                    <button onclick="loadReports()" class="w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white px-4 py-2 rounded-lg hover:from-blue-700 hover:to-purple-700 transition-all">
                        <i class="fas fa-search mr-2"></i>Raporu Yükle
                    </button>
                </div>
            </div>
        </div>

        
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Kar-Zarar Raporu</h2>
            <div id="profitLossReport" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                
            </div>
        </div>

       
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Ürün Bazlı Satış Raporu</h2>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Ürün</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Toplam Miktar</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Fatura Sayısı</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Toplam Tutar</th>
                        </tr>
                    </thead>
                    <tbody id="salesReportTable" class="divide-y divide-gray-200">
                        
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            loadReports();
        });

        async function loadReports() {
            const dateFrom = document.getElementById('dateFrom').value;
            const dateTo = document.getElementById('dateTo').value;
            
            
            try {
                const response = await fetch(`api/reports.php?action=profit_loss&date_from=${dateFrom}&date_to=${dateTo}`);
                const result = await response.json();
                
                if (result.success) {
                    displayProfitLoss(result.data);
                }
            } catch (error) {
                console.error('Kar-zarar raporu yüklenirken hata:', error);
            }
            
            
            try {
                const response = await fetch(`api/reports.php?action=sales_report&date_from=${dateFrom}&date_to=${dateTo}`);
                const result = await response.json();
                
                if (result.success) {
                    displaySalesReport(result.data);
                }
            } catch (error) {
                console.error('Satış raporu yüklenirken hata:', error);
            }
        }

        function displayProfitLoss(data) {
            const div = document.getElementById('profitLossReport');
            const profitClass = data.profit >= 0 ? 'text-green-600' : 'text-red-600';
            
            div.innerHTML = `
                <div class="bg-blue-50 p-4 rounded-lg">
                    <p class="text-sm text-gray-600 mb-1">Toplam Gelir</p>
                    <p class="text-2xl font-bold text-blue-600">${formatMoney(data.income)}</p>
                </div>
                <div class="bg-red-50 p-4 rounded-lg">
                    <p class="text-sm text-gray-600 mb-1">Toplam Gider</p>
                    <p class="text-2xl font-bold text-red-600">${formatMoney(data.expense)}</p>
                </div>
                <div class="bg-green-50 p-4 rounded-lg">
                    <p class="text-sm text-gray-600 mb-1">Net Kar/Zarar</p>
                    <p class="text-2xl font-bold ${profitClass}">${formatMoney(data.profit)}</p>
                </div>
                <div class="bg-purple-50 p-4 rounded-lg">
                    <p class="text-sm text-gray-600 mb-1">Kar Marjı</p>
                    <p class="text-2xl font-bold text-purple-600">${data.profit_rate.toFixed(2)}%</p>
                </div>
            `;
        }

        function displaySalesReport(data) {
            const tbody = document.getElementById('salesReportTable');
            
            if (data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="4" class="px-6 py-8 text-center text-gray-500">Veri bulunamadı</td></tr>';
                return;
            }
            
            tbody.innerHTML = data.map(item => `
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 font-medium">${item.name}</td>
                    <td class="px-6 py-4">${item.total_quantity}</td>
                    <td class="px-6 py-4">${item.invoice_count}</td>
                    <td class="px-6 py-4 font-semibold text-green-600">${formatMoney(item.total_amount)}</td>
                </tr>
            `).join('');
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

