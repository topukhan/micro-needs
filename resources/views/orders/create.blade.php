<x-frontend.layouts.master>
    <div class="max-w-7xl mx-auto px-4 py-6">

        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-semibold text-gray-800">Create Order</h1>

            <a href="{{ route('orders.index') }}"
                class="inline-flex items-center gap-2 rounded-md border border-blue-600 px-4 py-2 text-sm font-medium text-blue-600 hover:bg-blue-50">
                <i class="fas fa-list"></i>
                Orders List
            </a>
        </div>

        <form id="orderForm" method="POST" action="{{ route('orders.store') }}" class="space-y-6">
            @csrf

            <!-- Customer Info -->
            <div class="bg-white rounded-lg shadow">
                <div class="border-b px-5 py-3 font-medium">Customer Information</div>

                <div class="p-5 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Name *</label>
                        <input type="text" name="customer_name" required
                            class="w-full rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                        <span class="text-red-500 text-xs error-message" data-field="customer_name"></span>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Email *</label>
                        <input type="email" name="customer_email" required
                            class="w-full rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                        <span class="text-red-500 text-xs error-message" data-field="customer_email"></span>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Phone *</label>
                        <input type="tel" name="customer_phone" required
                            class="w-full rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                        <span class="text-red-500 text-xs error-message" data-field="customer_phone"></span>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium mb-1">Address *</label>
                        <textarea name="customer_address" rows="2" required
                            class="w-full rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500"></textarea>
                        <span class="text-red-500 text-xs error-message" data-field="customer_address"></span>
                    </div>
                </div>
            </div>

            <!-- Products -->
            <div class="bg-white rounded-lg shadow">
                <div class="border-b px-5 py-3 font-medium">Select Products</div>

                <div class="p-5">
                    <input type="text" id="productSearch"
                        class="w-full mb-4 rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                        placeholder="Search products...">

                    <div id="productsGrid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">

                        @foreach ($products as $product)
                            <div class="border rounded-lg overflow-hidden hover:shadow transition cursor-pointer product-card flex flex-col"
                                data-product-id="{{ $product->id }}" data-product-name="{{ $product->name }}"
                                data-product-price="{{ $product->price }}">

                                <img src="{{ $product->image_url }}" class="h-36 w-full object-cover"
                                    alt="{{ $product->name }}">

                                <div class="p-3 flex flex-col flex-grow">
                                    <h6 class="font-medium">{{ $product->name }}</h6>
                                    <p class="text-sm text-gray-500 mb-2 flex-grow">
                                        {{ Str::limit($product->description, 80) }}
                                    </p>

                                    <div class="mt-auto space-y-2">
                                        <div class="font-semibold text-blue-600">
                                            ৳{{ number_format($product->price, 2) }}
                                        </div>

                                        <button type="button"
                                            class="w-full rounded-md bg-blue-600 py-1.5 text-sm text-white hover:bg-blue-700 add-product-btn">
                                            <i class="fas fa-plus mr-1"></i> Add
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>
            </div>

            <!-- Selected Products -->
            <div class="bg-white rounded-lg shadow">
                <div class="border-b px-5 py-3 font-medium">Selected Products</div>
                <div class="p-5" id="selectedProducts">
                    <div class="text-gray-500 text-sm">
                        No products selected yet.
                    </div>
                </div>
                <span class="text-red-500 text-xs error-message px-5 pb-3 block" data-field="products"></span>
            </div>

            <!-- Shipping & Payment -->
            <div class="bg-white rounded-lg shadow">
                <div class="border-b px-5 py-3 font-medium">Shipping & Payment</div>

                <div class="p-5 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Shipping Cost</label>
                        <input type="number" name="shipping_cost" id="shipping_cost" value="80" step="0.01"
                            class="w-full rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                        <span class="text-red-500 text-xs error-message" data-field="shipping_cost"></span>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Payment Method *</label>

                        <div class="space-y-2">
                            <label class="flex items-center gap-2">
                                <input type="radio" name="payment_method" value="cod" checked>
                                Cash on Delivery
                            </label>

                            <label class="flex items-center gap-2">
                                <input type="radio" name="payment_method" value="online">
                                Online Payment (SSLCommerz)
                            </label>
                        </div>
                        <span class="text-red-500 text-xs error-message" data-field="payment_method"></span>
                    </div>
                </div>
            </div>

            <!-- Summary -->
            <div class="bg-white rounded-lg shadow">
                <div class="border-b px-5 py-3 font-medium">Order Summary</div>

                <div class="p-5 space-y-2">
                    <div class="flex justify-between">
                        <span>Subtotal</span>
                        <span id="subtotal">৳0.00</span>
                    </div>

                    <div class="flex justify-between">
                        <span>Shipping</span>
                        <span id="shippingCostDisplay">৳80.00</span>
                    </div>

                    <hr>

                    <div class="flex justify-between font-semibold text-lg">
                        <span>Total</span>
                        <span id="totalAmount">৳80.00</span>
                    </div>
                </div>
            </div>

            <!-- Submit -->
            <div class="text-center">
                <button type="submit" id="submitBtn"
                    class="inline-flex items-center gap-2 rounded-md bg-blue-600 px-8 py-3 text-white font-medium hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed">
                    <i class="fas fa-shopping-cart"></i>
                    <span id="submitBtnText">Place Order</span>
                </button>
            </div>

        </form>
    </div>
    @push('scripts')
    <script>
    (function() {
        const form = document.getElementById('orderForm');
        const searchInput = document.getElementById('productSearch');
        const productsGrid = document.getElementById('productsGrid');
        const submitBtn = document.getElementById('submitBtn');
        const submitBtnText = document.getElementById('submitBtnText');

        // State
        let selectedProducts = [];
        let isSubmitting = false;

        // Clear all error messages
        function clearErrors() {
            document.querySelectorAll('.error-message').forEach(el => {
                el.textContent = '';
            });
            document.querySelectorAll('input, textarea').forEach(el => {
                el.classList.remove('border-red-500');
            });
        }

        // Display validation errors
        function displayErrors(errors) {
            clearErrors();
            
            for (const [field, messages] of Object.entries(errors)) {
                const errorEl = document.querySelector(`.error-message[data-field="${field}"]`);
                const inputEl = document.querySelector(`[name="${field}"]`);
                
                if (errorEl) {
                    errorEl.textContent = Array.isArray(messages) ? messages[0] : messages;
                }
                
                if (inputEl) {
                    inputEl.classList.add('border-red-500');
                }
            }
        }

        // Render selected products table
        function renderSelected() {
            const container = document.getElementById('selectedProducts');
            if (!container) return;

            if (selectedProducts.length === 0) {
                container.innerHTML =
                    '<div class="text-gray-500 text-sm text-center py-4">No products selected yet. Click on products above to add them.</div>';
                return;
            }

            let html = `
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm divide-y divide-gray-200">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="px-4 py-3 text-left font-medium text-gray-700">Product</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-700">Price</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-700">Qty</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-700">Subtotal</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-700">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
            `;

            selectedProducts.forEach((p, idx) => {
                html += `
                    <tr>
                        <td class="px-4 py-3">${p.name}</td>
                        <td class="px-4 py-3">৳${p.price.toFixed(2)}</td>
                        <td class="px-4 py-3">
                            <input type="number" min="1" class="qty-input w-20 border rounded px-3 py-1" data-index="${idx}" value="${p.quantity}">
                        </td>
                        <td class="px-4 py-3 font-semibold">৳${(p.price * p.quantity).toFixed(2)}</td>
                        <td class="px-4 py-3">
                            <button type="button" class="remove-product-btn text-red-600 hover:text-red-800" data-index="${idx}">
                                <i class="fas fa-trash mr-1"></i>Remove
                            </button>
                        </td>
                    </tr>
                `;
            });

            html += `</tbody></table></div>`;
            container.innerHTML = html;
        }

        // Update totals
        function updateTotals() {
            const shipping = parseFloat(document.getElementById('shipping_cost')?.value || '0');
            const subtotal = selectedProducts.reduce((sum, p) => sum + (p.price * p.quantity), 0);
            const total = subtotal + shipping;

            const sEl = document.getElementById('subtotal');
            if (sEl) sEl.textContent = '৳' + subtotal.toFixed(2);

            const shipEl = document.getElementById('shippingCostDisplay');
            if (shipEl) shipEl.textContent = '৳' + shipping.toFixed(2);

            const totalEl = document.getElementById('totalAmount');
            if (totalEl) totalEl.textContent = '৳' + total.toFixed(2);
        }

        // Add product from card
        function addProductFromCard(card) {
            const id = card.dataset.productId;
            const name = card.dataset.productName;
            const price = parseFloat(card.dataset.productPrice);

            const existing = selectedProducts.find(p => p.id == id);
            if (existing) {
                existing.quantity += 1;
            } else {
                selectedProducts.push({ 
                    id, 
                    name, 
                    price, 
                    quantity: 1 
                });
            }

            renderSelected();
            updateTotals();
        }

        // Event delegation for product grid clicks
        if (productsGrid) {
            productsGrid.addEventListener('click', function(e) {
                const addBtn = e.target.closest('.add-product-btn');
                
                if (addBtn) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    const card = addBtn.closest('.product-card');
                    if (card) {
                        addProductFromCard(card);
                        
                        // Visual feedback
                        addBtn.innerHTML = '<i class="fas fa-check mr-1"></i> Added';
                        addBtn.classList.remove('bg-blue-600', 'hover:bg-blue-700');
                        addBtn.classList.add('bg-green-600', 'hover:bg-green-700');
                        
                        setTimeout(() => {
                            addBtn.innerHTML = '<i class="fas fa-plus mr-1"></i> Add';
                            addBtn.classList.remove('bg-green-600', 'hover:bg-green-700');
                            addBtn.classList.add('bg-blue-600', 'hover:bg-blue-700');
                        }, 1000);
                    }
                }
            });
        }

        // Event delegation for selected products section
        document.addEventListener('click', function(e) {
            if (e.target.closest('.remove-product-btn')) {
                const btn = e.target.closest('.remove-product-btn');
                const idx = parseInt(btn.dataset.index, 10);
                if (!isNaN(idx) && idx >= 0 && idx < selectedProducts.length) {
                    selectedProducts.splice(idx, 1);
                    renderSelected();
                    updateTotals();
                }
            }
        });

        // Handle quantity changes
        document.addEventListener('input', function(e) {
            if (e.target.classList.contains('qty-input')) {
                const idx = parseInt(e.target.dataset.index, 10);
                const val = parseInt(e.target.value || '1', 10);
                if (!isNaN(idx) && val > 0 && idx >= 0 && idx < selectedProducts.length) {
                    selectedProducts[idx].quantity = val;
                    renderSelected();
                    updateTotals();
                }
            }

            if (e.target.id === 'shipping_cost') {
                updateTotals();
            }
        });

        // AJAX product search
        if (searchInput) {
            let searchTimeout;
            
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                const q = this.value.trim();
                
                searchTimeout = setTimeout(() => {
                    if (q.length > 0) {
                        fetch('{{ route("orders.search.products") }}?q=' + encodeURIComponent(q))
                            .then(r => r.json())
                            .then(data => {
                                const grid = document.getElementById('productsGrid');
                                if (!grid) return;
                                
                                grid.innerHTML = '';
                                
                                if (data.length === 0) {
                                    grid.innerHTML = '<div class="col-span-full text-center py-8 text-gray-500">No products found</div>';
                                    return;
                                }
                                
                                data.forEach(prod => {
                                    const html = `
                                        <div class="border rounded-lg overflow-hidden hover:shadow transition cursor-pointer product-card flex flex-col"
                                            data-product-id="${prod.id}" 
                                            data-product-name="${prod.name}" 
                                            data-product-price="${prod.price}">
                                            <img src="${prod.thumbnail || '/placeholder-image.jpg'}" 
                                                 class="h-36 w-full object-cover" 
                                                 alt="${prod.name}"
                                                 onerror="this.src='/placeholder-image.jpg'">
                                            <div class="p-3 flex flex-col flex-grow">
                                                <h6 class="font-medium">${prod.name}</h6>
                                                <p class="text-sm text-gray-500 mb-2 flex-grow">${(prod.description || '').substring(0, 80)}</p>
                                                <div class="mt-auto space-y-2">
                                                    <div class="font-semibold text-blue-600">৳${Number(prod.price).toFixed(2)}</div>
                                                    <button type="button" class="w-full rounded-md bg-blue-600 py-1.5 text-sm text-white hover:bg-blue-700 add-product-btn">
                                                        <i class="fas fa-plus mr-1"></i> Add
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    `;
                                    grid.insertAdjacentHTML('beforeend', html);
                                });
                            })
                            .catch(err => {
                                console.error('Search error:', err);
                            });
                    } else {
                        window.location.reload();
                    }
                }, 300);
            });
        }

        // AJAX Form Submit
        if (form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                if (isSubmitting) return;
                
                clearErrors();

                if (selectedProducts.length === 0) {
                    toastr.error('Please select at least one product.');
                    return false;
                }

                isSubmitting = true;
                submitBtn.disabled = true;
                submitBtnText.textContent = 'Processing...';

                const formData = new FormData(form);
                
                // Remove any existing product inputs
                document.querySelectorAll('input[name^="products["]').forEach(n => n.remove());

                // Add products to FormData
                selectedProducts.forEach((p, i) => {
                    formData.append(`products[${i}][id]`, p.id);
                    formData.append(`products[${i}][quantity]`, p.quantity);
                });

                fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        return response.json().then(data => {
                            throw data;
                        });
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        toastr.success(data.message);
                        
                        // Redirect after short delay
                        setTimeout(() => {
                            window.location.href = data.redirect_url;
                        }, 1500);
                    } else {
                        toastr.error(data.message || 'Something went wrong');
                        isSubmitting = false;
                        submitBtn.disabled = false;
                        submitBtnText.textContent = 'Place Order';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    
                    if (error.errors) {
                        // Validation errors
                        displayErrors(error.errors);
                        toastr.error('Please fix the validation errors');
                    } else if (error.message) {
                        toastr.error(error.message);
                    } else {
                        toastr.error('Failed to create order. Please try again.');
                    }
                    
                    isSubmitting = false;
                    submitBtn.disabled = false;
                    submitBtnText.textContent = 'Place Order';
                });
            });
        }

        // Initial render
        renderSelected();
        updateTotals();

    })();
    </script>
    @endpush
</x-frontend.layouts.master>