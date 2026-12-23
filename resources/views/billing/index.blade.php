<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Store Billing — New Order</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 antialiased">
    <!-- Top Header -->
    <header class="bg-slate-900 text-white shadow-sm">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4">
            <div class="flex items-center gap-3">
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-md bg-emerald-500 font-bold text-slate-950">₹</span>
                <h1 class="text-lg font-semibold tracking-tight">Store Billing — New Order</h1>
            </div>
            <button
                type="button"
                id="open-history-btn"
                class="rounded-md border border-slate-700 bg-slate-800 px-3 py-1.5 text-sm font-medium text-slate-200 transition hover:bg-slate-700"
            >
                Customer Order History
            </button>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-6 py-8">
        <!-- Alert Banner -->
        <div id="alert-box" class="mb-6 hidden rounded-lg border px-4 py-3 text-sm"></div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <!-- Left / Main Billing Form -->
            <div class="space-y-6 lg:col-span-2">
                <form id="order-form" class="space-y-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                    <!-- Customer Section -->
                    <section>
                        <div class="mb-3 flex items-center justify-between">
                            <h2 class="text-base font-semibold text-slate-900">Customer</h2>
                            <span id="customer-status" class="text-xs text-slate-500"></span>
                        </div>
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="customer_email" class="mb-1 block text-xs font-medium text-slate-600">Email</label>
                                <input
                                    type="email"
                                    id="customer_email"
                                    name="customer_email"
                                    required
                                    placeholder="e.g. thomas@example.com"
                                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none"
                                >
                            </div>
                            <div>
                                <label for="customer_name" class="mb-1 block text-xs font-medium text-slate-600">Name</label>
                                <input
                                    type="text"
                                    id="customer_name"
                                    name="customer_name"
                                    required
                                    placeholder="auto-filled if email exists"
                                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none"
                                >
                            </div>
                        </div>
                    </section>

                    <hr class="border-slate-200">

                    <!-- Products Section -->
                    <section>
                        <h2 class="mb-3 text-base font-semibold text-slate-900">Products</h2>
                        <div class="overflow-x-auto rounded-lg border border-slate-200">
                            <table class="w-full text-left text-sm">
                                <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-600">
                                    <tr>
                                        <th class="px-3 py-2.5">Product</th>
                                        <th class="w-24 px-3 py-2.5">Qty</th>
                                        <th class="w-28 px-3 py-2.5 text-right">Price</th>
                                        <th class="w-32 px-3 py-2.5 text-right">Line Total</th>
                                        <th class="w-10 px-2 py-2.5"></th>
                                    </tr>
                                </thead>
                                <tbody id="product-rows" class="divide-y divide-slate-200 bg-white"></tbody>
                            </table>
                        </div>
                        <div class="mt-3 flex flex-wrap items-center justify-end gap-2">
                            <button
                                type="button"
                                id="open-new-product-btn"
                                class="inline-flex items-center gap-1.5 rounded-lg border border-blue-600 bg-white px-4 py-2 text-sm font-medium text-blue-600 shadow-sm transition hover:bg-blue-50"
                            >
                                <span>+ Create New Product</span>
                            </button>
                            <button
                                type="button"
                                id="add-product-btn"
                                class="inline-flex items-center gap-1.5 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-blue-700"
                            >
                                <span>+ Add Product</span>
                            </button>
                        </div>
                    </section>

                    <hr class="border-slate-200">

                    <!-- Payment Section -->
                    <section>
                        <h2 class="mb-3 text-base font-semibold text-slate-900">Payment</h2>
                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 sm:items-start">
                            <div class="space-y-3 rounded-lg border border-slate-200 bg-slate-50 p-4 text-sm">
                                <div class="flex justify-between text-slate-600">
                                    <span>Subtotal</span>
                                    <span id="summary-subtotal" class="font-medium text-slate-900">₹0.00</span>
                                </div>
                                <div class="flex justify-between text-slate-600">
                                    <span>Tax</span>
                                    <span id="summary-tax" class="font-medium text-slate-900">₹0.00</span>
                                </div>
                                <div class="flex justify-between border-t border-slate-200 pt-2 text-base font-bold text-slate-900">
                                    <span>Grand Total</span>
                                    <span id="summary-grand-total">₹0.00</span>
                                </div>

                                <div class="pt-2">
                                    <label for="amount_given" class="mb-1 block text-xs font-medium text-slate-600">
                                        Amount Given by Customer (₹)
                                    </label>
                                    <input
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        id="amount_given"
                                        name="amount_given"
                                        placeholder="e.g. 250"
                                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 focus:outline-none"
                                    >
                                </div>

                                <div class="flex justify-between border-t border-slate-200 pt-2 text-sm">
                                    <span class="font-medium text-slate-700">Balance to Return</span>
                                    <span id="summary-balance" class="font-semibold text-slate-900">₹0.00</span>
                                </div>
                            </div>

                            <div class="flex flex-col items-start gap-2">
                                <button
                                    type="submit"
                                    id="generate-bill-btn"
                                    class="w-full rounded-lg bg-emerald-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 disabled:cursor-not-allowed disabled:opacity-60 sm:w-auto"
                                >
                                    Generate Bill
                                </button>
                                <ul class="space-y-0.5 text-xs text-slate-500">
                                    <li>• Saves bill &amp; deducts stock atomically</li>
                                    <li>• Queues order confirmation email to customer</li>
                                </ul>
                            </div>
                        </div>
                    </section>
                </form>

                <!-- Generated Bill / Receipt Card -->
                <section id="receipt-card" class="hidden rounded-xl border border-emerald-200 bg-white p-6 shadow-sm">
                    <div class="mb-4 flex items-center justify-between border-b border-slate-200 pb-3">
                        <div>
                            <span class="inline-block rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-800">Bill Generated</span>
                            <h3 id="receipt-order-number" class="mt-1 text-lg font-bold text-slate-900"></h3>
                        </div>
                        <button type="button" onclick="window.print()" class="rounded-md border border-slate-300 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50">
                            Print Receipt
                        </button>
                    </div>
                    <div id="receipt-body" class="space-y-3 text-sm text-slate-700"></div>
                </section>
            </div>

            <!-- Right Sidebar: Low Stock Alert -->
            <aside class="space-y-6">
                <div class="rounded-xl border border-amber-300 bg-amber-50 p-5 shadow-sm">
                    <div class="mb-3 flex items-center justify-between">
                        <h2 class="flex items-center gap-2 text-sm font-bold text-amber-900">
                            <span>⚠</span>
                            <span>Low Stock Alert</span>
                        </h2>
                        <span id="low-stock-threshold-badge" class="rounded bg-amber-200/70 px-2 py-0.5 text-xs font-medium text-amber-900"></span>
                    </div>
                    <ul id="low-stock-list" class="space-y-2 text-sm text-amber-950">
                        <li class="text-xs text-amber-700">Loading stock alerts...</li>
                    </ul>
                </div>
            </aside>
        </div>
    </main>

    <!-- Create New Product Modal -->
    <div id="new-product-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
        <div class="w-full max-w-md overflow-hidden rounded-xl bg-white shadow-xl">
            <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4">
                <h3 class="text-base font-semibold text-slate-900">Create New Product</h3>
                <button type="button" id="close-new-product-btn" class="text-xl leading-none text-slate-400 hover:text-slate-600">&times;</button>
            </div>
            <form id="new-product-form" class="space-y-4 p-6">
                <div id="new-product-error" class="hidden rounded-lg border border-red-300 bg-red-50 px-3 py-2 text-xs text-red-800"></div>

                <div>
                    <label for="new_product_name" class="mb-1 block text-xs font-medium text-slate-700">Product Name <span class="text-red-500">*</span></label>
                    <input type="text" id="new_product_name" required placeholder="e.g. Organic Honey 500g" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
                </div>

                <div>
                    <label for="new_product_code" class="mb-1 block text-xs font-medium text-slate-700">Unique Product Code <span class="text-red-500">*</span></label>
                    <input type="text" id="new_product_code" required placeholder="e.g. PRD-HNY-009" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm uppercase focus:border-blue-500 focus:outline-none">
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label for="new_product_price" class="mb-1 block text-xs font-medium text-slate-700">Price (₹) <span class="text-red-500">*</span></label>
                        <input type="number" step="0.01" min="0" id="new_product_price" required placeholder="120.00" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
                    </div>
                    <div>
                        <label for="new_product_tax" class="mb-1 block text-xs font-medium text-slate-700">Tax (%) <span class="text-red-500">*</span></label>
                        <input type="number" step="0.01" min="0" max="100" id="new_product_tax" required value="0" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
                    </div>
                    <div>
                        <label for="new_product_stock" class="mb-1 block text-xs font-medium text-slate-700">Stock <span class="text-red-500">*</span></label>
                        <input type="number" min="0" id="new_product_stock" required value="10" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" id="cancel-new-product-btn" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                        Cancel
                    </button>
                    <button type="submit" id="save-new-product-btn" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-60">
                        Save Product
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Customer Order History Modal -->
    <div id="history-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">
        <div class="max-h-[85vh] w-full max-w-2xl overflow-hidden rounded-xl bg-white shadow-xl">
            <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4">
                <h3 class="text-base font-semibold text-slate-900">Customer Order History</h3>
                <button type="button" id="close-history-btn" class="text-slate-400 hover:text-slate-600">&times;</button>
            </div>
            <div class="space-y-4 overflow-y-auto p-6" style="max-height: calc(85vh - 64px);">
                <form id="history-search-form" class="flex gap-2">
                    <input
                        type="email"
                        id="history-email-input"
                        required
                        placeholder="Enter customer email (e.g. thomas@example.com)"
                        class="flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none"
                    >
                    <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800">
                        Search
                    </button>
                </form>
                <div id="history-results" class="space-y-3 text-sm text-slate-600">
                    Enter a customer email to view their past orders.
                </div>
            </div>
        </div>
    </div>

    <script>
        let products = [];

        const productRowsEl = document.getElementById('product-rows');
        const customerEmailEl = document.getElementById('customer_email');
        const customerNameEl = document.getElementById('customer_name');
        const customerStatusEl = document.getElementById('customer-status');
        const amountGivenEl = document.getElementById('amount_given');
        const alertBoxEl = document.getElementById('alert-box');
        const receiptCardEl = document.getElementById('receipt-card');
        const historyModalEl = document.getElementById('history-modal');
        const newProductModalEl = document.getElementById('new-product-modal');
        const newProductFormEl = document.getElementById('new-product-form');
        const newProductErrorEl = document.getElementById('new-product-error');
        let pendingTargetSelect = null;

        const formatCurrency = (val) => `₹${Number(val || 0).toFixed(2)}`;

        function showAlert(message, type = 'error') {
            alertBoxEl.className = 'mb-6 rounded-lg border px-4 py-3 text-sm ' + (
                type === 'success'
                    ? 'border-emerald-300 bg-emerald-50 text-emerald-900'
                    : 'border-red-300 bg-red-50 text-red-900'
            );
            alertBoxEl.textContent = message;
            alertBoxEl.classList.remove('hidden');
        }

        function hideAlert() {
            alertBoxEl.classList.add('hidden');
        }

        async function loadProducts() {
            const res = await fetch('/api/products');
            const json = await res.json();
            products = json.data || [];
            if (productRowsEl.children.length === 0) {
                addProductRow();
            } else {
                refreshRowDropdowns();
            }
        }

        async function loadLowStock() {
            const res = await fetch('/api/products/low-stock');
            const json = await res.json();
            const listEl = document.getElementById('low-stock-list');
            const badgeEl = document.getElementById('low-stock-threshold-badge');
            badgeEl.textContent = `≤ ${json.threshold} units`;

            if (!json.data || json.data.length === 0) {
                listEl.innerHTML = '<li class="text-xs text-amber-800">All products are sufficiently stocked.</li>';
                return;
            }

            listEl.innerHTML = json.data.map(p => `
                <li class="flex items-center justify-between rounded-md bg-amber-100/70 px-3 py-1.5">
                    <span class="font-medium">${escapeHtml(p.name)}</span>
                    <span class="text-xs font-semibold text-amber-900">${p.stock_on_hand} units left</span>
                </li>
            `).join('');
        }

        function escapeHtml(str) {
            return String(str ?? '').replace(/[&<>"']/g, m => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
            })[m]);
        }

        function buildProductOptions(selectedId = '') {
            const opts = [
                '<option value="">Select a product...</option>',
                '<option value="__new__">+ Create New Product...</option>',
            ];
            for (const p of products) {
                const disabled = p.stock_on_hand <= 0 ? 'disabled' : '';
                const selected = String(p.id) === String(selectedId) ? 'selected' : '';
                opts.push(`<option value="${p.id}" ${disabled} ${selected}>${escapeHtml(p.name)} (Stock: ${p.stock_on_hand} | Tax: ${Number(p.tax_percentage)}%)</option>`);
            }
            return opts.join('');
        }

        function refreshRowDropdowns() {
            for (const row of productRowsEl.querySelectorAll('tr')) {
                const select = row.querySelector('.product-select');
                const currentVal = select.value;
                select.innerHTML = buildProductOptions(currentVal);
            }
            recalculateTotals();
        }

        function addProductRow() {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td class="px-3 py-2">
                    <select class="product-select w-full rounded-md border border-slate-300 px-2.5 py-1.5 text-sm focus:border-blue-500 focus:outline-none" required>
                        ${buildProductOptions()}
                    </select>
                </td>
                <td class="px-3 py-2">
                    <input type="number" min="1" value="1" class="qty-input w-full rounded-md border border-slate-300 px-2.5 py-1.5 text-sm focus:border-blue-500 focus:outline-none" required>
                </td>
                <td class="unit-price px-3 py-2 text-right text-slate-700">₹0.00</td>
                <td class="line-total px-3 py-2 text-right font-medium text-slate-900">₹0.00</td>
                <td class="px-2 py-2 text-center">
                    <button type="button" class="remove-row-btn text-slate-400 hover:text-red-600" title="Remove">&times;</button>
                </td>
            `;

            const selectEl = tr.querySelector('.product-select');
            selectEl.addEventListener('change', (e) => {
                if (e.target.value === '__new__') {
                    e.target.value = '';
                    openNewProductModal(selectEl);
                }
                recalculateTotals();
            });
            tr.querySelector('.qty-input').addEventListener('input', recalculateTotals);
            tr.querySelector('.remove-row-btn').addEventListener('click', () => {
                if (productRowsEl.children.length > 1) {
                    tr.remove();
                    recalculateTotals();
                }
            });

            productRowsEl.appendChild(tr);
            recalculateTotals();
        }

        function recalculateTotals() {
            let subtotal = 0;
            let taxTotal = 0;

            for (const row of productRowsEl.querySelectorAll('tr')) {
                const productId = row.querySelector('.product-select').value;
                const qty = Math.max(0, parseInt(row.querySelector('.qty-input').value || '0', 10));
                const product = products.find(p => String(p.id) === String(productId));

                if (product && qty > 0) {
                    const price = Number(product.price);
                    const taxPct = Number(product.tax_percentage);
                    const lineSub = Math.round(price * qty * 100) / 100;
                    const lineTax = Math.round(lineSub * (taxPct / 100) * 100) / 100;

                    subtotal = Math.round((subtotal + lineSub) * 100) / 100;
                    taxTotal = Math.round((taxTotal + lineTax) * 100) / 100;

                    row.querySelector('.unit-price').textContent = formatCurrency(price);
                    row.querySelector('.line-total').textContent = formatCurrency(lineSub);
                } else {
                    row.querySelector('.unit-price').textContent = '₹0.00';
                    row.querySelector('.line-total').textContent = '₹0.00';
                }
            }

            const grandTotal = Math.round((subtotal + taxTotal) * 100) / 100;
            document.getElementById('summary-subtotal').textContent = formatCurrency(subtotal);
            document.getElementById('summary-tax').textContent = formatCurrency(taxTotal);
            document.getElementById('summary-grand-total').textContent = formatCurrency(grandTotal);

            const amountGiven = parseFloat(amountGivenEl.value);
            const balanceEl = document.getElementById('summary-balance');
            if (!Number.isNaN(amountGiven)) {
                const balance = Math.round((amountGiven - grandTotal) * 100) / 100;
                balanceEl.textContent = formatCurrency(balance);
                balanceEl.className = 'font-semibold ' + (balance < 0 ? 'text-red-600' : 'text-emerald-700');
            } else {
                balanceEl.textContent = '₹0.00';
                balanceEl.className = 'font-semibold text-slate-900';
            }
        }

        async function lookupCustomerByEmail() {
            const email = customerEmailEl.value.trim();
            if (!email) {
                customerStatusEl.textContent = '';
                return;
            }
            try {
                const res = await fetch(`/api/customers/${encodeURIComponent(email)}/orders`);
                if (res.ok) {
                    const data = await res.json();
                    customerNameEl.value = data.customer.name;
                    customerStatusEl.textContent = `Existing customer (${data.orders.length} past order${data.orders.length === 1 ? '' : 's'})`;
                } else {
                    customerStatusEl.textContent = 'New customer';
                }
            } catch {
                customerStatusEl.textContent = '';
            }
        }

        function renderReceipt(order) {
            document.getElementById('receipt-order-number').textContent = order.order_number;
            const itemsHtml = order.items.map(item => `
                <div class="flex justify-between">
                    <span>${escapeHtml(item.product?.name || 'Product')} &times; ${item.quantity}</span>
                    <span>${formatCurrency(item.line_total)}</span>
                </div>
            `).join('');

            document.getElementById('receipt-body').innerHTML = `
                <div class="flex justify-between text-xs text-slate-500">
                    <span>Customer: <strong class="text-slate-800">${escapeHtml(order.customer.name)}</strong> (${escapeHtml(order.customer.email)})</span>
                    <span>${new Date(order.created_at).toLocaleString()}</span>
                </div>
                <div class="space-y-1 border-y border-slate-200 py-3">${itemsHtml}</div>
                <div class="space-y-1 text-right">
                    <div>Subtotal: <strong>${formatCurrency(order.subtotal)}</strong></div>
                    <div>Tax: <strong>${formatCurrency(order.tax_total)}</strong></div>
                    <div class="text-base text-slate-900">Grand Total: <strong>${formatCurrency(order.grand_total)}</strong></div>
                    ${order.amount_given !== null ? `<div class="text-xs text-slate-600">Given: ${formatCurrency(order.amount_given)} | Balance Returned: ${formatCurrency(order.balance_returned)}</div>` : ''}
                </div>
            `;
            receiptCardEl.classList.remove('hidden');
        }

        async function fetchOrderHistory(email) {
            const resultsEl = document.getElementById('history-results');
            resultsEl.textContent = 'Loading...';
            const res = await fetch(`/api/customers/${encodeURIComponent(email)}/orders`);
            if (!res.ok) {
                resultsEl.innerHTML = '<p class="text-red-600">No customer found with that email.</p>';
                return;
            }
            const data = await res.json();
            if (!data.orders.length) {
                resultsEl.innerHTML = `<p><strong>${escapeHtml(data.customer.name)}</strong> has no orders yet.</p>`;
                return;
            }
            resultsEl.innerHTML = data.orders.map(o => `
                <div class="rounded-lg border border-slate-200 p-4">
                    <div class="mb-2 flex items-center justify-between">
                        <span class="font-semibold text-slate-900">${escapeHtml(o.order_number)}</span>
                        <span class="text-xs text-slate-500">${new Date(o.created_at).toLocaleString()}</span>
                    </div>
                    <ul class="mb-2 space-y-1 text-xs text-slate-600">
                        ${o.items.map(i => `<li>${escapeHtml(i.product?.name || 'Product')} &times; ${i.quantity} — ${formatCurrency(i.line_total)}</li>`).join('')}
                    </ul>
                    <div class="text-right text-sm font-bold text-slate-900">Grand Total: ${formatCurrency(o.grand_total)}</div>
                </div>
            `).join('');
        }

        document.getElementById('add-product-btn').addEventListener('click', addProductRow);
        amountGivenEl.addEventListener('input', recalculateTotals);
        customerEmailEl.addEventListener('blur', lookupCustomerByEmail);

        document.getElementById('order-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            hideAlert();

            const items = [];
            for (const row of productRowsEl.querySelectorAll('tr')) {
                const productId = row.querySelector('.product-select').value;
                const quantity = parseInt(row.querySelector('.qty-input').value || '0', 10);
                if (productId && quantity > 0) {
                    items.push({ product_id: Number(productId), quantity });
                }
            }

            const btn = document.getElementById('generate-bill-btn');
            btn.disabled = true;
            btn.textContent = 'Generating...';

            try {
                const res = await fetch('/api/orders', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({
                        customer_email: customerEmailEl.value.trim(),
                        customer_name: customerNameEl.value.trim(),
                        amount_given: amountGivenEl.value !== '' ? Number(amountGivenEl.value) : null,
                        items,
                    }),
                });

                const json = await res.json();
                if (!res.ok) {
                    const details = json.errors?.items ? ' ' + json.errors.items.join(' ') : '';
                    showAlert((json.message || 'Failed to create order.') + details, 'error');
                    return;
                }

                showAlert(`Order ${json.data.order_number} created and confirmation email queued.`, 'success');
                renderReceipt(json.data);

                // Reset form lines and refresh products & low-stock alerts
                productRowsEl.innerHTML = '';
                amountGivenEl.value = '';
                await Promise.all([loadProducts(), loadLowStock()]);
            } catch (err) {
                showAlert('Network error while creating order.', 'error');
            } finally {
                btn.disabled = false;
                btn.textContent = 'Generate Bill';
            }
        });

        document.getElementById('open-history-btn').addEventListener('click', () => {
            historyModalEl.classList.remove('hidden');
            historyModalEl.classList.add('flex');
            if (customerEmailEl.value.trim()) {
                document.getElementById('history-email-input').value = customerEmailEl.value.trim();
                fetchOrderHistory(customerEmailEl.value.trim());
            }
        });
        document.getElementById('close-history-btn').addEventListener('click', () => {
            historyModalEl.classList.add('hidden');
            historyModalEl.classList.remove('flex');
        });
        document.getElementById('history-search-form').addEventListener('submit', (e) => {
            e.preventDefault();
            fetchOrderHistory(document.getElementById('history-email-input').value.trim());
        });

        function openNewProductModal(targetSelect = null) {
            pendingTargetSelect = targetSelect;
            newProductFormEl.reset();
            document.getElementById('new_product_tax').value = '0';
            document.getElementById('new_product_stock').value = '10';
            newProductErrorEl.classList.add('hidden');
            newProductModalEl.classList.remove('hidden');
            newProductModalEl.classList.add('flex');
            document.getElementById('new_product_name').focus();
        }

        function closeNewProductModal() {
            newProductModalEl.classList.add('hidden');
            newProductModalEl.classList.remove('flex');
            pendingTargetSelect = null;
        }

        document.getElementById('open-new-product-btn').addEventListener('click', () => openNewProductModal(null));
        document.getElementById('close-new-product-btn').addEventListener('click', closeNewProductModal);
        document.getElementById('cancel-new-product-btn').addEventListener('click', closeNewProductModal);

        newProductFormEl.addEventListener('submit', async (e) => {
            e.preventDefault();
            newProductErrorEl.classList.add('hidden');

            const saveBtn = document.getElementById('save-new-product-btn');
            saveBtn.disabled = true;
            saveBtn.textContent = 'Saving...';

            try {
                const res = await fetch('/api/products', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({
                        name: document.getElementById('new_product_name').value.trim(),
                        code: document.getElementById('new_product_code').value.trim().toUpperCase(),
                        price: Number(document.getElementById('new_product_price').value),
                        tax_percentage: Number(document.getElementById('new_product_tax').value),
                        stock_on_hand: parseInt(document.getElementById('new_product_stock').value, 10),
                    }),
                });

                const json = await res.json();
                if (!res.ok) {
                    const errors = json.errors ? Object.values(json.errors).flat().join(' ') : '';
                    newProductErrorEl.textContent = errors || json.message || 'Failed to create product.';
                    newProductErrorEl.classList.remove('hidden');
                    return;
                }

                const created = json.data;
                const targetSelect = pendingTargetSelect;
                closeNewProductModal();

                await Promise.all([loadProducts(), loadLowStock()]);

                if (targetSelect) {
                    targetSelect.value = String(created.id);
                } else {
                    const emptySelect = Array.from(productRowsEl.querySelectorAll('.product-select')).find(s => !s.value);
                    if (emptySelect) {
                        emptySelect.value = String(created.id);
                    } else {
                        addProductRow();
                        productRowsEl.lastElementChild.querySelector('.product-select').value = String(created.id);
                    }
                }
                recalculateTotals();
                showAlert(`Product "${created.name}" (${created.code}) created and added to catalog.`, 'success');
            } catch {
                newProductErrorEl.textContent = 'Network error while creating product.';
                newProductErrorEl.classList.remove('hidden');
            } finally {
                saveBtn.disabled = false;
                saveBtn.textContent = 'Save Product';
            }
        });

        // Initial load
        loadProducts();
        loadLowStock();
    </script>
</body>
</html>
