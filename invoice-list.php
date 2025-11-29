<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$type = $_GET['type'] ?? 'sales'; 
$invoice_type_name = $type === 'sales' ? 'Satış' : 'Alış';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $invoice_type_name; ?> Fatura Listesi - Ön Muhasebe Otomasyonu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="ml-64 p-6">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-800"><?php echo $invoice_type_name; ?> Fatura Listesi</h1>
                <p class="text-gray-600">Tüm faturaları görüntüleyin ve yönetin</p>
            </div>
            <div class="flex space-x-3">
                <a href="<?php echo $type === 'sales' ? 'sales-invoice.php' : 'purchase-invoice.php'; ?>" 
                   class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-6 py-3 rounded-lg hover:from-blue-700 hover:to-purple-700 transition-all shadow-lg">
                    <i class="fas fa-plus mr-2"></i>Yeni Fatura
                </a>
                <button onclick="window.print()" class="bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition-all">
                    <i class="fas fa-print mr-2"></i>Yazdır
                </button>
            </div>
        </div>

       
        <div class="bg-white rounded-lg shadow-md p-4 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Durum</label>
                    <select id="statusFilter" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 outline-none">
                        <option value="">Tümü</option>
                        <option value="pending">Beklemede</option>
                        <option value="paid">Ödendi</option>
                        <option value="partial">Kısmi Ödendi</option>
                        <option value="cancelled">İptal</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Başlangıç Tarihi</label>
                    <input type="date" id="dateFrom" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Bitiş Tarihi</label>
                    <input type="date" id="dateTo" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 outline-none">
                </div>
                <div class="flex items-end">
                    <button onclick="loadInvoices()" class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-all">
                        <i class="fas fa-search mr-2"></i>Filtrele
                    </button>
                </div>
            </div>
        </div>

        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
            <div class="bg-white rounded-lg shadow-md p-4">
                <p class="text-sm text-gray-600">Toplam Fatura</p>
                <p class="text-2xl font-bold text-gray-800" id="totalInvoices">0</p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-4">
                <p class="text-sm text-gray-600">Toplam Tutar</p>
                <p class="text-2xl font-bold text-green-600" id="totalAmount">0 ₺</p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-4">
                <p class="text-sm text-gray-600">Ödenen</p>
                <p class="text-2xl font-bold text-blue-600" id="paidAmount">0 ₺</p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-4">
                <p class="text-sm text-gray-600">Kalan</p>
                <p class="text-2xl font-bold text-orange-600" id="remainingAmount">0 ₺</p>
            </div>
        </div>

        
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Fatura No</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase"><?php echo $type === 'sales' ? 'Müşteri' : 'Tedarikçi'; ?></th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Tarih</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Vade</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Tutar</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Ödenen</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Durum</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">İşlemler</th>
                        </tr>
                    </thead>
                    <tbody id="invoicesTable" class="divide-y divide-gray-200">
                        <tr>
                            <td colspan="8" class="px-6 py-8 text-center text-gray-500">
                                <i class="fas fa-spinner fa-spin text-2xl mb-2"></i>
                                <p>Yükleniyor...</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    
    <div id="invoiceModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-lg shadow-2xl w-full max-w-4xl max-h-[90vh] overflow-y-auto">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-800" id="modalTitle">Fatura Detayı</h2>
                    <button onclick="closeInvoiceModal()" class="text-gray-500 hover:text-gray-700">
                        <i class="fas fa-times text-2xl"></i>
                    </button>
                </div>
                 <div id="invoiceDetails">
                    <!-- Dinamik olarak doldurulacak -->
                 </div>
                 <div class="flex justify-end space-x-3 mt-6 pt-6 border-t border-gray-200">
                     <button onclick="downloadPDFFromModal()" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-all">
                         <i class="fas fa-file-pdf mr-2"></i>PDF İndir
                     </button>
                     <button onclick="printFromModal()" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-all">
                         <i class="fas fa-print mr-2"></i>Yazdır
                     </button>
                 </div>
            </div>
        </div>
    </div>

    <script>
        const invoiceType = '<?php echo $type; ?>';
        
        document.addEventListener('DOMContentLoaded', () => {
            loadInvoices();
            document.getElementById('statusFilter').addEventListener('change', loadInvoices);
        });

        async function loadInvoices() {
            try {
                const status = document.getElementById('statusFilter').value;
                const dateFrom = document.getElementById('dateFrom').value;
                const dateTo = document.getElementById('dateTo').value;
                
                let url = `api/invoices.php?type=${invoiceType}`;
                if (status) url += `&status=${status}`;
                if (dateFrom) url += `&date_from=${dateFrom}`;
                if (dateTo) url += `&date_to=${dateTo}`;
                
                const response = await fetch(url);
                const result = await response.json();
                
                if (result.success) {
                    displayInvoices(result.data);
                    updateStatistics(result.data);
                } else {
                    document.getElementById('invoicesTable').innerHTML = 
                        '<tr><td colspan="8" class="px-6 py-8 text-center text-red-500">Hata: ' + result.message + '</td></tr>';
                }
            } catch (error) {
                console.error('Faturalar yüklenirken hata:', error);
                document.getElementById('invoicesTable').innerHTML = 
                    '<tr><td colspan="8" class="px-6 py-8 text-center text-red-500">Bağlantı hatası oluştu</td></tr>';
            }
        }

        function displayInvoices(invoices) {
            const tbody = document.getElementById('invoicesTable');
            
            if (invoices.length === 0) {
                tbody.innerHTML = '<tr><td colspan="8" class="px-6 py-8 text-center text-gray-500">Fatura bulunamadı</td></tr>';
                return;
            }
            
            tbody.innerHTML = invoices.map(invoice => {
                const statusColors = {
                    'pending': 'bg-yellow-100 text-yellow-800',
                    'paid': 'bg-green-100 text-green-800',
                    'partial': 'bg-blue-100 text-blue-800',
                    'cancelled': 'bg-red-100 text-red-800'
                };
                
                const statusTexts = {
                    'pending': 'Beklemede',
                    'paid': 'Ödendi',
                    'partial': 'Kısmi',
                    'cancelled': 'İptal'
                };
                
                const remaining = parseFloat(invoice.total) - parseFloat(invoice.paid_amount);
                const statusClass = statusColors[invoice.status] || 'bg-gray-100 text-gray-800';
                const statusText = statusTexts[invoice.status] || invoice.status;
                
                return `
                    <tr class="hover:bg-gray-50 transition-all">
                        <td class="px-6 py-4 font-medium">${invoice.invoice_number}</td>
                        <td class="px-6 py-4">${invoice.relation_name || '-'}</td>
                        <td class="px-6 py-4">${formatDate(invoice.invoice_date)}</td>
                        <td class="px-6 py-4">${invoice.due_date ? formatDate(invoice.due_date) : '-'}</td>
                        <td class="px-6 py-4 font-semibold">${formatMoney(invoice.total)}</td>
                        <td class="px-6 py-4">${formatMoney(invoice.paid_amount)}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded-full text-xs font-semibold ${statusClass}">
                                ${statusText}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex space-x-2">
                                <button onclick="viewInvoice(${invoice.id})" class="text-blue-600 hover:text-blue-800" title="Görüntüle">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button onclick="downloadPDF(${invoice.id})" class="text-red-600 hover:text-red-800" title="PDF İndir">
                                    <i class="fas fa-file-pdf"></i>
                                </button>
                                <button onclick="printInvoice(${invoice.id})" class="text-green-600 hover:text-green-800" title="Yazdır">
                                    <i class="fas fa-print"></i>
                                </button>
                                ${invoice.status !== 'cancelled' && remaining > 0 ? `
                                    <button onclick="updatePayment(${invoice.id})" class="text-purple-600 hover:text-purple-800" title="Ödeme">
                                        <i class="fas fa-money-bill"></i>
                                    </button>
                                ` : ''}
                            </div>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        function updateStatistics(invoices) {
            const total = invoices.length;
            const totalAmount = invoices.reduce((sum, inv) => sum + parseFloat(inv.total), 0);
            const paidAmount = invoices.reduce((sum, inv) => sum + parseFloat(inv.paid_amount), 0);
            const remainingAmount = totalAmount - paidAmount;
            
            document.getElementById('totalInvoices').textContent = total;
            document.getElementById('totalAmount').textContent = formatMoney(totalAmount);
            document.getElementById('paidAmount').textContent = formatMoney(paidAmount);
            document.getElementById('remainingAmount').textContent = formatMoney(remainingAmount);
        }

        let currentInvoiceId = null;

        async function viewInvoice(id) {
            currentInvoiceId = id;
            try {
                const response = await fetch(`api/invoices.php?type=${invoiceType}&id=${id}`);
                const result = await response.json();
                
                if (result.success) {
                    displayInvoiceDetails(result.data);
                    document.getElementById('invoiceModal').classList.remove('hidden');
                } else {
                    alert('Fatura yüklenirken hata: ' + result.message);
                }
            } catch (error) {
                console.error('Fatura yüklenirken hata:', error);
                alert('Fatura yüklenirken hata oluştu');
            }
        }

        function downloadPDFFromModal() {
            if (currentInvoiceId) {
                downloadPDF(currentInvoiceId);
            }
        }

        function printFromModal() {
            if (currentInvoiceId) {
                printInvoice(currentInvoiceId);
            }
        }

        function displayInvoiceDetails(invoice) {
            const detailsDiv = document.getElementById('invoiceDetails');
            
            const statusColors = {
                'pending': 'bg-yellow-100 text-yellow-800',
                'paid': 'bg-green-100 text-green-800',
                'partial': 'bg-blue-100 text-blue-800',
                'cancelled': 'bg-red-100 text-red-800'
            };
            
            const statusTexts = {
                'pending': 'Beklemede',
                'paid': 'Ödendi',
                'partial': 'Kısmi Ödendi',
                'cancelled': 'İptal'
            };
            
            detailsDiv.innerHTML = `
                <div class="grid grid-cols-2 gap-6 mb-6">
                    <div>
                        <p class="text-sm text-gray-600">Fatura No</p>
                        <p class="text-lg font-bold">${invoice.invoice_number}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Durum</p>
                        <span class="px-3 py-1 rounded-full text-sm font-semibold ${statusColors[invoice.status]}">
                            ${statusTexts[invoice.status]}
                        </span>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">${invoiceType === 'sales' ? 'Müşteri' : 'Tedarikçi'}</p>
                        <p class="text-lg font-semibold">${invoice.relation_name || '-'}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Fatura Tarihi</p>
                        <p class="text-lg">${formatDate(invoice.invoice_date)}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Vade Tarihi</p>
                        <p class="text-lg">${invoice.due_date ? formatDate(invoice.due_date) : '-'}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Oluşturan</p>
                        <p class="text-lg">${invoice.created_by_name || '-'}</p>
                    </div>
                </div>
                
                <div class="mb-6">
                    <h3 class="text-lg font-bold mb-3">Fatura Kalemleri</h3>
                    <table class="w-full border-collapse">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border px-4 py-2 text-left">Ürün</th>
                                <th class="border px-4 py-2 text-left">Miktar</th>
                                <th class="border px-4 py-2 text-left">Birim Fiyat</th>
                                <th class="border px-4 py-2 text-left">İndirim</th>
                                <th class="border px-4 py-2 text-left">Toplam</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${invoice.items.map(item => `
                                <tr>
                                    <td class="border px-4 py-2">${item.product_name}</td>
                                    <td class="border px-4 py-2">${item.quantity}</td>
                                    <td class="border px-4 py-2">${formatMoney(item.unit_price)}</td>
                                    <td class="border px-4 py-2">${formatMoney(item.discount)}</td>
                                    <td class="border px-4 py-2 font-semibold">${formatMoney(item.total)}</td>
                                </tr>
                            `).join('')}
                        </tbody>
                        <tfoot class="bg-gray-50">
                            <tr>
                                <td colspan="4" class="border px-4 py-2 text-right font-bold">Ara Toplam:</td>
                                <td class="border px-4 py-2 font-bold">${formatMoney(invoice.subtotal)}</td>
                            </tr>
                            <tr>
                                <td colspan="4" class="border px-4 py-2 text-right font-bold">İndirim:</td>
                                <td class="border px-4 py-2 font-bold">${formatMoney(invoice.discount)}</td>
                            </tr>
                            <tr>
                                <td colspan="4" class="border px-4 py-2 text-right font-bold">KDV (${invoice.tax_rate}%):</td>
                                <td class="border px-4 py-2 font-bold">${formatMoney(invoice.tax_amount)}</td>
                            </tr>
                            <tr class="bg-blue-50">
                                <td colspan="4" class="border px-4 py-2 text-right font-bold text-lg">Genel Toplam:</td>
                                <td class="border px-4 py-2 font-bold text-lg text-blue-600">${formatMoney(invoice.total)}</td>
                            </tr>
                            <tr>
                                <td colspan="4" class="border px-4 py-2 text-right font-bold">Ödenen:</td>
                                <td class="border px-4 py-2 font-bold text-green-600">${formatMoney(invoice.paid_amount)}</td>
                            </tr>
                            <tr>
                                <td colspan="4" class="border px-4 py-2 text-right font-bold">Kalan:</td>
                                <td class="border px-4 py-2 font-bold text-orange-600">${formatMoney(parseFloat(invoice.total) - parseFloat(invoice.paid_amount))}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                
                ${invoice.notes ? `
                    <div class="mb-4">
                        <p class="text-sm text-gray-600 mb-1">Notlar</p>
                        <p class="bg-gray-50 p-3 rounded">${invoice.notes}</p>
                    </div>
                ` : ''}
            `;
        }

        function closeInvoiceModal() {
            document.getElementById('invoiceModal').classList.add('hidden');
        }

        function downloadPDF(id) {
            // PDF'i yeni sekmede aç veya indir
            window.open(`api/invoice-pdf.php?type=${invoiceType}&id=${id}`, '_blank');
        }

        function printInvoice(id) {
            // PDF'i aç ve yazdır
            const pdfWindow = window.open(`api/invoice-pdf.php?type=${invoiceType}&id=${id}`, '_blank');
            pdfWindow.onload = function() {
                setTimeout(() => {
                    pdfWindow.print();
                }, 500);
            };
        }

        async function updatePayment(id) {
            const currentInvoice = await fetch(`api/invoices.php?type=${invoiceType}&id=${id}`)
                .then(r => r.json())
                .then(d => d.data);
            
            const remaining = parseFloat(currentInvoice.total) - parseFloat(currentInvoice.paid_amount);
            const paidAmount = prompt(`Ödeme Tutarı (Kalan: ${formatMoney(remaining)}):`, remaining);
            
            if (paidAmount && !isNaN(paidAmount)) {
                const newPaid = parseFloat(currentInvoice.paid_amount) + parseFloat(paidAmount);
                const newStatus = newPaid >= parseFloat(currentInvoice.total) ? 'paid' : 
                                 newPaid > 0 ? 'partial' : 'pending';
                
                try {
                    const response = await fetch(`api/invoices.php?type=${invoiceType}&id=${id}`, {
                        method: 'PUT',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({
                            paid_amount: newPaid,
                            status: newStatus
                        })
                    });
                    
                    const result = await response.json();
                    
                    if (result.success) {
                        alert('Ödeme güncellendi');
                        loadInvoices();
                    } else {
                        alert('Hata: ' + result.message);
                    }
                } catch (error) {
                    console.error('Ödeme güncellenirken hata:', error);
                    alert('Ödeme güncellenirken hata oluştu');
                }
            }
        }

        function formatDate(dateString) {
            if (!dateString) return '-';
            const date = new Date(dateString);
            return date.toLocaleDateString('tr-TR');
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

