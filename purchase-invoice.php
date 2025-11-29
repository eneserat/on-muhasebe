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
    <title>Alış Faturası - Ön Muhasebe Otomasyonu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="ml-64 p-6">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Alış Faturası</h1>
                <p class="text-gray-600">Yeni alış faturası oluşturun</p>
            </div>
            <button onclick="window.location.href='invoice-list.php?type=purchase'" class="bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition-all">
                <i class="fas fa-list mr-2"></i>Fatura Listesi
            </button>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tedarikçi *</label>
                    <select id="supplierId" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 outline-none">
                        <option value="">Tedarikçi Seçin</option>
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Fatura Tarihi</label>
                        <input type="date" id="invoiceDate" value="<?php echo date('Y-m-d'); ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Vade Tarihi</label>
                        <input type="date" id="dueDate" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 outline-none">
                    </div>
                </div>
            </div>
        </div>

        <!-- Ürün Ekleme -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Ürün Ekle</h2>
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Ürün</label>
                    <select id="productSelect" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 outline-none">
                        <option value="">Ürün Seçin</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Miktar</label>
                    <input type="number" step="0.01" id="quantity" value="1" min="0.01" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Birim Fiyat</label>
                    <input type="number" step="0.01" id="unitPrice" min="0" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 outline-none">
                </div>
                <div class="flex items-end">
                    <button onclick="addProductToInvoice()" class="w-full bg-gradient-to-r from-green-600 to-blue-600 text-white px-4 py-2 rounded-lg hover:from-green-700 hover:to-blue-700 transition-all">
                        <i class="fas fa-plus mr-2"></i>Ekle
                    </button>
                </div>
            </div>
        </div>

        <!-- Fatura Kalemleri -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Fatura Kalemleri</h2>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Ürün</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Miktar</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Birim Fiyat</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">İndirim</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">Toplam</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase">İşlem</th>
                        </tr>
                    </thead>
                    <tbody id="invoiceItems" class="divide-y divide-gray-200">
                       
                    </tbody>
                    <tfoot class="bg-gray-50">
                        <tr>
                            <td colspan="4" class="px-4 py-3 text-right font-bold">Ara Toplam:</td>
                            <td class="px-4 py-3 font-bold" id="subtotal">0.00 ₺</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td colspan="4" class="px-4 py-3 text-right">
                                <label class="block text-sm font-medium text-gray-700 mb-2">İndirim:</label>
                                <input type="number" step="0.01" id="discount" value="0" min="0" onchange="calculateTotal()" class="w-32 px-2 py-1 border border-gray-300 rounded">
                            </td>
                            <td class="px-4 py-3 font-bold" id="discountAmount">0.00 ₺</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td colspan="4" class="px-4 py-3 text-right">
                                <label class="block text-sm font-medium text-gray-700 mb-2">KDV Oranı (%):</label>
                                <input type="number" step="0.01" id="taxRate" value="18" min="0" onchange="calculateTotal()" class="w-32 px-2 py-1 border border-gray-300 rounded">
                            </td>
                            <td class="px-4 py-3 font-bold" id="taxAmount">0.00 ₺</td>
                            <td></td>
                        </tr>
                        <tr class="bg-blue-50">
                            <td colspan="4" class="px-4 py-3 text-right font-bold text-lg">Genel Toplam:</td>
                            <td class="px-4 py-3 font-bold text-lg text-blue-600" id="total">0.00 ₺</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="flex justify-end space-x-4">
            <button onclick="clearInvoice()" class="px-6 py-3 border border-gray-300 rounded-lg hover:bg-gray-50 transition-all">
                Temizle
            </button>
            <button onclick="saveInvoice()" class="px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-lg hover:from-blue-700 hover:to-purple-700 transition-all shadow-lg">
                <i class="fas fa-save mr-2"></i>Faturayı Kaydet
            </button>
        </div>
    </div>

    <script>
        let invoiceItems = [];
        let products = [];

        document.addEventListener('DOMContentLoaded', () => {
            loadSuppliers();
            loadProducts();
        });

        async function loadSuppliers() {
            try {
                const response = await fetch('api/suppliers.php');
                const result = await response.json();
                
                if (result.success) {
                    const select = document.getElementById('supplierId');
                    result.data.forEach(supplier => {
                        select.innerHTML += `<option value="${supplier.id}">${supplier.name}</option>`;
                    });
                }
            } catch (error) {
                console.error('Tedarikçiler yüklenirken hata:', error);
            }
        }

        async function loadProducts() {
            try {
                const response = await fetch('api/products.php');
                const result = await response.json();
                
                if (result.success) {
                    products = result.data;
                    const select = document.getElementById('productSelect');
                    result.data.forEach(product => {
                        select.innerHTML += `<option value="${product.id}" data-price="${product.purchase_price}">${product.name} - ${product.purchase_price} ₺</option>`;
                    });
                }
            } catch (error) {
                console.error('Ürünler yüklenirken hata:', error);
            }
        }

        document.getElementById('productSelect').addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const price = selectedOption.getAttribute('data-price');
            if (price) {
                document.getElementById('unitPrice').value = price;
            }
        });

        function addProductToInvoice() {
            const productId = document.getElementById('productSelect').value;
            const quantity = parseFloat(document.getElementById('quantity').value);
            const unitPrice = parseFloat(document.getElementById('unitPrice').value);
            
            if (!productId || quantity <= 0 || unitPrice <= 0) {
                alert('Lütfen tüm alanları doldurun');
                return;
            }
            
            const product = products.find(p => p.id == productId);
            if (!product) return;
            
            const item = {
                product_id: parseInt(productId),
                product_name: product.name,
                quantity: quantity,
                unit_price: unitPrice,
                discount: 0,
                total: quantity * unitPrice
            };
            
            invoiceItems.push(item);
            updateInvoiceItems();
            
            
            document.getElementById('productSelect').value = '';
            document.getElementById('quantity').value = 1;
            document.getElementById('unitPrice').value = '';
        }

        function removeItem(index) {
            invoiceItems.splice(index, 1);
            updateInvoiceItems();
        }

        function updateInvoiceItems() {
            const tbody = document.getElementById('invoiceItems');
            
            if (invoiceItems.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">Henüz ürün eklenmedi</td></tr>';
                calculateTotal();
                return;
            }
            
            tbody.innerHTML = invoiceItems.map((item, index) => `
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">${item.product_name}</td>
                    <td class="px-4 py-3">${item.quantity}</td>
                    <td class="px-4 py-3">${formatMoney(item.unit_price)}</td>
                    <td class="px-4 py-3">
                        <input type="number" step="0.01" value="${item.discount}" min="0" 
                            onchange="updateItemDiscount(${index}, this.value)" 
                            class="w-24 px-2 py-1 border border-gray-300 rounded">
                    </td>
                    <td class="px-4 py-3 font-semibold">${formatMoney(item.total)}</td>
                    <td class="px-4 py-3">
                        <button onclick="removeItem(${index})" class="text-red-600 hover:text-red-800">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `).join('');
            
            calculateTotal();
        }

        function updateItemDiscount(index, discount) {
            invoiceItems[index].discount = parseFloat(discount) || 0;
            invoiceItems[index].total = (invoiceItems[index].quantity * invoiceItems[index].unit_price) - invoiceItems[index].discount;
            updateInvoiceItems();
        }

        function calculateTotal() {
            const subtotal = invoiceItems.reduce((sum, item) => sum + item.total, 0);
            const discount = parseFloat(document.getElementById('discount').value) || 0;
            const taxRate = parseFloat(document.getElementById('taxRate').value) || 0;
            
            const afterDiscount = subtotal - discount;
            const taxAmount = afterDiscount * (taxRate / 100);
            const total = afterDiscount + taxAmount;
            
            document.getElementById('subtotal').textContent = formatMoney(subtotal);
            document.getElementById('discountAmount').textContent = formatMoney(discount);
            document.getElementById('taxAmount').textContent = formatMoney(taxAmount);
            document.getElementById('total').textContent = formatMoney(total);
        }

        async function saveInvoice() {
            const supplierId = document.getElementById('supplierId').value;
            const invoiceDate = document.getElementById('invoiceDate').value;
            const dueDate = document.getElementById('dueDate').value;
            
            if (!supplierId) {
                alert('Lütfen tedarikçi seçin');
                return;
            }
            
            if (invoiceItems.length === 0) {
                alert('Lütfen en az bir ürün ekleyin');
                return;
            }
            
            const data = {
                supplier_id: parseInt(supplierId),
                invoice_date: invoiceDate,
                due_date: dueDate || null,
                items: invoiceItems,
                discount: parseFloat(document.getElementById('discount').value) || 0,
                tax_rate: parseFloat(document.getElementById('taxRate').value) || 18
            };
            
            try {
                const response = await fetch('api/invoices.php?type=purchase', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });
                
                const result = await response.json();
                
                if (result.success) {
                    alert('Fatura başarıyla oluşturuldu: ' + result.data.invoice_number);
                    clearInvoice();
                } else {
                    alert('Hata: ' + result.message);
                }
            } catch (error) {
                console.error('Fatura kaydedilirken hata:', error);
                alert('Fatura kaydedilirken hata oluştu');
            }
        }

        function clearInvoice() {
            invoiceItems = [];
            document.getElementById('supplierId').value = '';
            document.getElementById('invoiceDate').value = '<?php echo date('Y-m-d'); ?>';
            document.getElementById('dueDate').value = '';
            document.getElementById('discount').value = 0;
            document.getElementById('taxRate').value = 18;
            updateInvoiceItems();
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

