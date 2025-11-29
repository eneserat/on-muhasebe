// Products JavaScript
let categories = [];
let suppliers = [];

document.addEventListener('DOMContentLoaded', () => {
    loadCategories();
    loadSuppliers();
    loadProducts();
    
    document.getElementById('searchInput').addEventListener('input', loadProducts);
    document.getElementById('categoryFilter').addEventListener('change', loadProducts);
    document.getElementById('lowStockFilter').addEventListener('change', loadProducts);
    
    document.getElementById('productForm').addEventListener('submit', saveProduct);
});

async function loadCategories() {
    try {
        const response = await fetch('api/categories.php');
        const result = await response.json();
        
        if (result.success) {
            categories = result.data;
            const select = document.getElementById('categoryFilter');
            const modalSelect = document.getElementById('categoryId');
            
            categories.forEach(cat => {
                select.innerHTML += `<option value="${cat.id}">${cat.name}</option>`;
                modalSelect.innerHTML += `<option value="${cat.id}">${cat.name}</option>`;
            });
        }
    } catch (error) {
        console.error('Kategoriler yüklenirken hata:', error);
    }
}

async function loadSuppliers() {
    try {
        const response = await fetch('api/suppliers.php');
        const result = await response.json();
        
        if (result.success) {
            suppliers = result.data;
            const select = document.getElementById('supplierId');
            
            suppliers.forEach(sup => {
                select.innerHTML += `<option value="${sup.id}">${sup.name}</option>`;
            });
        }
    } catch (error) {
        console.error('Tedarikçiler yüklenirken hata:', error);
    }
}

async function loadProducts() {
    try {
        const search = document.getElementById('searchInput').value;
        const categoryId = document.getElementById('categoryFilter').value;
        const lowStock = document.getElementById('lowStockFilter').checked ? '1' : '';
        
        let url = 'api/products.php?';
        if (search) url += `search=${encodeURIComponent(search)}&`;
        if (categoryId) url += `category_id=${categoryId}&`;
        if (lowStock) url += `low_stock=1&`;
        
        const response = await fetch(url);
        const result = await response.json();
        
        if (result.success) {
            displayProducts(result.data);
        }
    } catch (error) {
        console.error('Ürünler yüklenirken hata:', error);
    }
}

function displayProducts(products) {
    const tbody = document.getElementById('productsTable');
    
    if (products.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" class="px-6 py-8 text-center text-gray-500">Ürün bulunamadı</td></tr>';
        return;
    }
    
    tbody.innerHTML = products.map(product => {
        const stockClass = product.stock_color === 'red' ? 'stock-red' : 
                          product.stock_color === 'orange' ? 'stock-orange' : 'stock-green';
        const stockText = product.stock_color === 'red' ? 'Kritik' : 
                         product.stock_color === 'orange' ? 'Düşük' : 'Yeterli';
        
        return `
            <tr class="hover:bg-gray-50 transition-all ${stockClass}">
                <td class="px-6 py-4 whitespace-nowrap">${product.barcode || '-'}</td>
                <td class="px-6 py-4 font-medium">${product.name}</td>
                <td class="px-6 py-4">${product.category_name || '-'}</td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 rounded-full text-xs font-semibold ${product.stock_color === 'red' ? 'bg-red-100 text-red-800' : product.stock_color === 'orange' ? 'bg-orange-100 text-orange-800' : 'bg-green-100 text-green-800'}">
                        ${product.stock_quantity} ${product.unit} - ${stockText}
                    </span>
                </td>
                <td class="px-6 py-4">${formatMoney(product.purchase_price)}</td>
                <td class="px-6 py-4 font-semibold text-green-600">${formatMoney(product.sale_price)}</td>
                <td class="px-6 py-4">
                    <button onclick="editProduct(${product.id})" class="text-blue-600 hover:text-blue-800 mr-3">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button onclick="deleteProduct(${product.id})" class="text-red-600 hover:text-red-800">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    }).join('');
}

function openProductModal(productId = null) {
    document.getElementById('productModal').classList.remove('hidden');
    document.getElementById('productId').value = productId || '';
    document.getElementById('modalTitle').textContent = productId ? 'Ürün Düzenle' : 'Yeni Ürün Ekle';
    
    if (productId) {
        loadProduct(productId);
    } else {
        document.getElementById('productForm').reset();
    }
}

function closeProductModal() {
    document.getElementById('productModal').classList.add('hidden');
    document.getElementById('productForm').reset();
}

async function loadProduct(id) {
    try {
        const response = await fetch(`api/products.php?id=${id}`);
        const result = await response.json();
        
        if (result.success) {
            const p = result.data;
            document.getElementById('productId').value = p.id;
            document.getElementById('barcode').value = p.barcode || '';
            document.getElementById('name').value = p.name;
            document.getElementById('categoryId').value = p.category_id || '';
            document.getElementById('supplierId').value = p.supplier_id || '';
            document.getElementById('unit').value = p.unit;
            document.getElementById('stockQuantity').value = p.stock_quantity;
            document.getElementById('minStockLevel').value = p.min_stock_level;
            document.getElementById('purchasePrice').value = p.purchase_price;
            document.getElementById('salePrice').value = p.sale_price;
        }
    } catch (error) {
        console.error('Ürün yüklenirken hata:', error);
        alert('Ürün yüklenirken hata oluştu');
    }
}

async function saveProduct(e) {
    e.preventDefault();
    
    const id = document.getElementById('productId').value;
    const data = {
        barcode: document.getElementById('barcode').value,
        name: document.getElementById('name').value,
        category_id: document.getElementById('categoryId').value || null,
        supplier_id: document.getElementById('supplierId').value || null,
        unit: document.getElementById('unit').value,
        stock_quantity: parseFloat(document.getElementById('stockQuantity').value),
        min_stock_level: parseFloat(document.getElementById('minStockLevel').value),
        purchase_price: parseFloat(document.getElementById('purchasePrice').value),
        sale_price: parseFloat(document.getElementById('salePrice').value)
    };
    
    try {
        const url = id ? `api/products.php?id=${id}` : 'api/products.php';
        const method = id ? 'PUT' : 'POST';
        
        const response = await fetch(url, {
            method: method,
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        });
        
        const result = await response.json();
        
        if (result.success) {
            closeProductModal();
            loadProducts();
            alert('Ürün kaydedildi');
        } else {
            alert('Hata: ' + result.message);
        }
    } catch (error) {
        console.error('Ürün kaydedilirken hata:', error);
        alert('Ürün kaydedilirken hata oluştu');
    }
}

async function editProduct(id) {
    openProductModal(id);
}

async function deleteProduct(id) {
    if (!confirm('Bu ürünü silmek istediğinize emin misiniz?')) return;
    
    try {
        const response = await fetch(`api/products.php?id=${id}`, {
            method: 'DELETE'
        });
        
        const result = await response.json();
        
        if (result.success) {
            loadProducts();
            alert('Ürün silindi');
        } else {
            alert('Hata: ' + result.message);
        }
    } catch (error) {
        console.error('Ürün silinirken hata:', error);
        alert('Ürün silinirken hata oluştu');
    }
}

function formatMoney(amount) {
    return new Intl.NumberFormat('tr-TR', {
        style: 'currency',
        currency: 'TRY'
    }).format(amount);
}

