<x-app-layout>
<x-mobile-header />
<x-admin-sidebar />

<div class="lg:ml-64">
    <div class="h-screen flex flex-col">
        <!-- Header -->
        <div class="bg-white border-b border-gray-200 px-6 py-4">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Point of Sale (POS)</h1>
                    <p class="text-sm text-gray-600">Process sales and manage transactions</p>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('admin.sales.index') }}" class="text-gray-600 hover:text-gray-900">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </a>
                    <div class="text-sm text-gray-600">
                        <span class="font-medium">Staff:</span> {{ auth()->user()->name }}
                    </div>
                </div>
            </div>
        </div>

        <div class="flex-1 flex overflow-hidden">
            <!-- Products Section (Left) -->
            <div class="w-2/3 flex flex-col border-r border-gray-200">
                <!-- Search and Filter -->
                <div class="bg-white p-4 border-b border-gray-200">
                    <div class="flex space-x-4">
                        <div class="flex-1">
                            <input type="text" 
                                   id="productSearch" 
                                   placeholder="Search products by name, SKU, or category..."
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-pink-500">
                        </div>
                        <select id="categoryFilter" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-pink-500">
                            <option value="">All Categories</option>
                            @foreach($products->pluck('category')->unique()->sort() as $category)
                                <option value="{{ $category }}">{{ $category }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Products Grid -->
                <div class="flex-1 overflow-y-auto p-4 bg-gray-50">
                    <div id="productsGrid" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                        @foreach($products as $product)
                        <div class="product-card bg-white rounded-lg shadow-sm border border-gray-200 p-4 cursor-pointer hover:shadow-md transition-shadow"
                             data-product-id="{{ $product->id }}"
                             data-product-name="{{ $product->name }}"
                             data-product-sku="{{ $product->sku }}"
                             data-product-price="{{ $product->selling_price }}"
                             data-product-stock="{{ $product->current_stock }}"
                             data-product-category="{{ $product->category }}">
                            <div class="mb-2">
                                <h3 class="font-semibold text-gray-900 text-sm">{{ $product->name }}</h3>
                                <p class="text-xs text-gray-500">{{ $product->sku }}</p>
                            </div>
                            <div class="mb-2">
                                <span class="text-lg font-bold text-pink-600">₱{{ number_format($product->selling_price, 2) }}</span>
                            </div>
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-gray-600">Stock: {{ $product->current_stock }}</span>
                                <span class="px-2 py-1 rounded {{ $product->stock_status_color }}">
                                    {{ ucfirst(str_replace('_', ' ', $product->stock_status)) }}
                                </span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Cart Section (Right) -->
            <div class="w-1/3 flex flex-col bg-white">
                <!-- Cart Header -->
                <div class="p-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Shopping Cart</h2>
                    <div class="mt-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Customer (Optional)</label>
                        <select id="customerSelect" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-pink-500 focus:border-pink-500">
                            <option value="">Walk-in Customer</option>
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}">{{ $client->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Cart Items -->
                <div class="flex-1 overflow-y-auto p-4">
                    <div id="cartItems" class="space-y-3">
                        <div class="text-center text-gray-500 py-8">
                            <svg class="w-12 h-12 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                            </svg>
                            <p>Cart is empty</p>
                            <p class="text-sm">Click on products to add them</p>
                        </div>
                    </div>
                </div>

                <!-- Cart Summary -->
                <div class="border-t border-gray-200 p-4 space-y-3">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Subtotal:</span>
                        <span id="cartSubtotal" class="font-medium">₱0.00</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Discount:</span>
                        <input type="number" 
                               id="cartDiscount" 
                               value="0" 
                               step="0.01" 
                               min="0"
                               class="w-24 px-2 py-1 border border-gray-300 rounded text-right text-sm">
                    </div>
                    <div class="border-t border-gray-200 pt-2">
                        <div class="flex justify-between text-lg font-bold">
                            <span>Total:</span>
                            <span id="cartTotal">₱0.00</span>
                        </div>
                    </div>

                    <!-- Payment Section -->
                    <div class="space-y-3 pt-3 border-t border-gray-200">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Payment Method</label>
                            <select id="paymentMethod" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-pink-500 focus:border-pink-500">
                                <option value="cash">Cash</option>
                                <option value="card">Card</option>
                                <option value="gcash">GCash</option>
                                <option value="paymaya">PayMaya</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Amount Paid</label>
                            <input type="number" 
                                   id="amountPaid" 
                                   step="0.01" 
                                   min="0"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-pink-500 focus:border-pink-500">
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Change:</span>
                            <span id="changeAmount" class="font-medium">₱0.00</span>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="space-y-2 pt-3">
                        <button id="processSaleBtn" 
                                class="w-full bg-pink-500 hover:bg-pink-600 text-white py-3 rounded-lg font-semibold transition-colors disabled:bg-gray-400 disabled:cursor-not-allowed"
                                disabled>
                            Process Sale
                        </button>
                        <button id="clearCartBtn" 
                                class="w-full bg-gray-200 hover:bg-gray-300 text-gray-700 py-2 rounded-lg font-medium transition-colors">
                            Clear Cart
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div id="modal" class="hidden fixed inset-0 z-50 overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4">
        <div class="fixed inset-0 bg-black bg-opacity-50" onclick="closeModal()"></div>
        <div class="relative bg-white rounded-lg shadow-xl max-w-md w-full p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 id="modalTitle" class="text-lg font-semibold text-gray-900"></h3>
                <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <div id="modalContent" class="mb-4">
                <p id="modalMessage" class="text-gray-700"></p>
            </div>
            <div class="flex justify-end space-x-3">
                <button id="modalCancelBtn" onclick="closeModal()" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg transition-colors">
                    Cancel
                </button>
                <button id="modalConfirmBtn" onclick="confirmModalAction()" class="px-4 py-2 bg-pink-500 hover:bg-pink-600 text-white rounded-lg transition-colors">
                    OK
                </button>
            </div>
        </div>
    </div>
</div>

<script>
let modalAction = null;

function showModal(title, message, showCancel = false, onConfirm = null) {
    document.getElementById('modalTitle').textContent = title;
    document.getElementById('modalMessage').textContent = message;
    document.getElementById('modal').classList.remove('hidden');
    
    const cancelBtn = document.getElementById('modalCancelBtn');
    const confirmBtn = document.getElementById('modalConfirmBtn');
    
    if (showCancel) {
        cancelBtn.style.display = 'block';
        confirmBtn.textContent = 'Confirm';
    } else {
        cancelBtn.style.display = 'none';
        confirmBtn.textContent = 'OK';
    }
    
    modalAction = onConfirm;
}

function closeModal() {
    document.getElementById('modal').classList.add('hidden');
    modalAction = null;
}

function confirmModalAction() {
    if (modalAction) {
        modalAction();
    }
    closeModal();
}
let cart = [];
let products = @json($products);

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    updateCartDisplay();
    setupEventListeners();
});

function setupEventListeners() {
    // Product cards
    document.querySelectorAll('.product-card').forEach(card => {
        card.addEventListener('click', function() {
            const productId = parseInt(this.dataset.productId);
            const product = products.find(p => p.id === productId);
            if (product && product.current_stock > 0) {
                addToCart(product);
            } else {
                showModal('Out of Stock', 'This product is currently out of stock.');
            }
        });
    });

    // Search
    document.getElementById('productSearch').addEventListener('input', filterProducts);
    document.getElementById('categoryFilter').addEventListener('change', filterProducts);

    // Cart calculations
    document.getElementById('cartDiscount').addEventListener('input', updateCartTotals);
    document.getElementById('amountPaid').addEventListener('input', calculateChange);

    // Buttons
    document.getElementById('processSaleBtn').addEventListener('click', processSale);
    document.getElementById('clearCartBtn').addEventListener('click', clearCart);
}

function addToCart(product) {
    const existingItem = cart.find(item => item.inventory_item_id === product.id);
    
    if (existingItem) {
        if (existingItem.quantity < product.current_stock) {
            existingItem.quantity++;
        } else {
            showModal('Insufficient Stock', `Only ${product.current_stock} units available in stock.`);
            return;
        }
    } else {
        cart.push({
            inventory_item_id: product.id,
            item_name: product.name,
            item_sku: product.sku,
            unit_price: parseFloat(product.selling_price),
            quantity: 1,
            discount: 0,
        });
    }
    
    updateCartDisplay();
}

function removeFromCart(index) {
    cart.splice(index, 1);
    updateCartDisplay();
}

function updateQuantity(index, change) {
    const item = cart[index];
    const product = products.find(p => p.id === item.inventory_item_id);
    
    const newQuantity = item.quantity + change;
    if (newQuantity < 1) {
        removeFromCart(index);
        return;
    }
    if (newQuantity > product.current_stock) {
        showModal('Insufficient Stock', `Only ${product.current_stock} units available in stock.`);
        return;
    }
    
    item.quantity = newQuantity;
    updateCartDisplay();
}

function updateCartDisplay() {
    const cartItemsDiv = document.getElementById('cartItems');
    
    if (cart.length === 0) {
        cartItemsDiv.innerHTML = `
            <div class="text-center text-gray-500 py-8">
                <svg class="w-12 h-12 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                </svg>
                <p>Cart is empty</p>
                <p class="text-sm">Click on products to add them</p>
            </div>
        `;
        document.getElementById('processSaleBtn').disabled = true;
    } else {
        cartItemsDiv.innerHTML = cart.map((item, index) => `
            <div class="bg-gray-50 rounded-lg p-3 border border-gray-200">
                <div class="flex justify-between items-start mb-2">
                    <div class="flex-1">
                        <h4 class="font-medium text-sm text-gray-900">${item.item_name}</h4>
                        <p class="text-xs text-gray-500">${item.item_sku}</p>
                        <p class="text-sm font-semibold text-pink-600 mt-1">₱${parseFloat(item.unit_price).toFixed(2)}</p>
                    </div>
                    <button onclick="removeFromCart(${index})" class="text-red-500 hover:text-red-700">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <button onclick="updateQuantity(${index}, -1)" class="w-8 h-8 rounded border border-gray-300 hover:bg-gray-100 flex items-center justify-center">-</button>
                        <span class="w-12 text-center font-medium">${item.quantity}</span>
                        <button onclick="updateQuantity(${index}, 1)" class="w-8 h-8 rounded border border-gray-300 hover:bg-gray-100 flex items-center justify-center">+</button>
                    </div>
                    <span class="font-semibold text-gray-900">₱${(item.unit_price * item.quantity).toFixed(2)}</span>
                </div>
            </div>
        `).join('');
        document.getElementById('processSaleBtn').disabled = false;
    }
    
    updateCartTotals();
}

function updateCartTotals() {
    const subtotal = cart.reduce((sum, item) => sum + (item.unit_price * item.quantity), 0);
    const discount = parseFloat(document.getElementById('cartDiscount').value) || 0;
    const total = Math.max(0, subtotal - discount);
    
    document.getElementById('cartSubtotal').textContent = `₱${subtotal.toFixed(2)}`;
    document.getElementById('cartTotal').textContent = `₱${total.toFixed(2)}`;
    
    calculateChange();
}

function calculateChange() {
    const total = parseFloat(document.getElementById('cartTotal').textContent.replace('₱', '').replace(',', ''));
    const paid = parseFloat(document.getElementById('amountPaid').value) || 0;
    const change = Math.max(0, paid - total);
    
    document.getElementById('changeAmount').textContent = `₱${change.toFixed(2)}`;
}

function filterProducts() {
    const search = document.getElementById('productSearch').value.toLowerCase();
    const category = document.getElementById('categoryFilter').value;
    
    document.querySelectorAll('.product-card').forEach(card => {
        const name = card.dataset.productName.toLowerCase();
        const sku = card.dataset.productSku.toLowerCase();
        const productCategory = card.dataset.productCategory;
        
        const matchesSearch = name.includes(search) || sku.includes(search);
        const matchesCategory = !category || productCategory === category;
        
        card.style.display = (matchesSearch && matchesCategory) ? 'block' : 'none';
    });
}

function clearCart() {
    showModal('Clear Cart', 'Are you sure you want to clear the cart? All items will be removed.', true, function() {
        cart = [];
        updateCartDisplay();
        document.getElementById('cartDiscount').value = 0;
        document.getElementById('cartTotal').textContent = '₱0.00';
        document.getElementById('amountPaid').value = '';
        document.getElementById('customerSelect').value = '';
    });
}

function processSale() {
    if (cart.length === 0) {
        showModal('Empty Cart', 'Your cart is empty. Please add products before processing a sale.');
        return;
    }
    
    const subtotal = cart.reduce((sum, item) => sum + (item.unit_price * item.quantity), 0);
    const discount = parseFloat(document.getElementById('cartDiscount').value) || 0;
    const total = Math.max(0, subtotal - discount);
    const amountPaid = parseFloat(document.getElementById('amountPaid').value) || 0;
    
    if (amountPaid < total) {
        showModal('Insufficient Payment', `Amount paid (₱${amountPaid.toFixed(2)}) is less than total amount (₱${total.toFixed(2)}). Please enter the correct amount.`);
        return;
    }
    
    const saleData = {
        items: cart.map(item => ({
            inventory_item_id: item.inventory_item_id,
            quantity: item.quantity,
            unit_price: item.unit_price,
            discount: item.discount || 0,
        })),
        subtotal: subtotal,
        discount: discount,
        total_amount: total,
        amount_paid: amountPaid,
        payment_method: document.getElementById('paymentMethod').value,
        client_id: document.getElementById('customerSelect').value || null,
    };
    
    // Disable button during processing
    const btn = document.getElementById('processSaleBtn');
    btn.disabled = true;
    btn.textContent = 'Processing...';
    
    fetch('{{ route("admin.pos.process-sale") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify(saleData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Open receipt in new window
            window.open(`{{ url('admin/pos/receipt') }}/${data.sale.id}`, '_blank');
            
            // Clear cart and reset
            cart = [];
            updateCartDisplay();
            document.getElementById('cartDiscount').value = 0;
            document.getElementById('amountPaid').value = '';
            document.getElementById('customerSelect').value = '';
            
            showModal('Success', 'Sale processed successfully! Receipt has been opened in a new window.');
        } else {
            showModal('Error', data.message || 'An error occurred while processing the sale.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showModal('Error', 'An error occurred while processing the sale. Please try again.');
    })
    .finally(() => {
        btn.disabled = false;
        btn.textContent = 'Process Sale';
    });
}
</script>

</x-app-layout>

