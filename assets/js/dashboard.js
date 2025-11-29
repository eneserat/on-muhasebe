// Dashboard JavaScript
document.addEventListener('DOMContentLoaded', async () => {
    try {
        const response = await fetch('api/reports.php?action=dashboard');
        const result = await response.json();
        
        if (result.success) {
            const data = result.data;
            
            // İstatistikleri güncelle
            document.getElementById('todaySales').textContent = formatMoney(data.today_sales);
            document.getElementById('monthSales').textContent = formatMoney(data.month_sales);
            document.getElementById('criticalStock').textContent = data.critical_stock_count;
            document.getElementById('cashBalance').textContent = formatMoney(data.cash_balance);
            document.getElementById('customerReceivables').textContent = formatMoney(data.customer_receivables);
            document.getElementById('supplierDebt').textContent = formatMoney(data.supplier_debt);
            
            // Satış grafiği
            const salesChart = document.getElementById('salesChart');
            if (salesChart) {
                new Chart(salesChart, {
                    type: 'line',
                    data: {
                        labels: data.sales_chart.map(item => new Date(item.date).toLocaleDateString('tr-TR')),
                        datasets: [{
                            label: 'Satış (₺)',
                            data: data.sales_chart.map(item => parseFloat(item.total)),
                            borderColor: 'rgb(99, 102, 241)',
                            backgroundColor: 'rgba(99, 102, 241, 0.1)',
                            tension: 0.4,
                            fill: true
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });
            }
            
            // Kritik stok listesi
            loadCriticalStock();
        }
    } catch (error) {
        console.error('Dashboard verileri yüklenirken hata:', error);
    }
});

async function loadCriticalStock() {
    try {
        const response = await fetch('api/products.php?low_stock=1');
        const result = await response.json();
        
        if (result.success && result.data.length > 0) {
            const listDiv = document.getElementById('criticalStockList');
            listDiv.innerHTML = result.data.slice(0, 5).map(product => `
                <div class="flex items-center justify-between p-3 bg-red-50 rounded-lg border-l-4 border-red-500">
                    <div>
                        <p class="font-semibold text-gray-800">${product.name}</p>
                        <p class="text-sm text-gray-600">Stok: ${product.stock_quantity} ${product.unit}</p>
                    </div>
                    <span class="px-3 py-1 bg-red-500 text-white rounded-full text-sm font-bold">
                        Kritik
                    </span>
                </div>
            `).join('');
        } else {
            document.getElementById('criticalStockList').innerHTML = 
                '<p class="text-gray-600 text-center py-4">Kritik stok bulunmuyor</p>';
        }
    } catch (error) {
        console.error('Kritik stok yüklenirken hata:', error);
    }
}

function formatMoney(amount) {
    return new Intl.NumberFormat('tr-TR', {
        style: 'currency',
        currency: 'TRY'
    }).format(amount);
}

