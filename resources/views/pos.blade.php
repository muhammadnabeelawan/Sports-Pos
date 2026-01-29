@extends('layouts.pos')

@section('title', 'Point of Sale')

@section('content')
<div class="pos-container" x-data="posApp()" x-init="init()">
    <!-- Sidebar -->
    <div class="pos-sidebar shadow-lg">
        <a href="javascript:void(0)" class="sidebar-link" :class="activeTab === 'sale' ? 'active' : ''" @click="activeTab = 'sale'" title="New Sale">
            <i class="fas fa-shopping-cart fs-5"></i>
        </a>
        <a href="javascript:void(0)" class="sidebar-link" :class="activeTab === 'history' ? 'active' : ''" @click="activeTab = 'history'" title="Recent Invoices">
            <i class="fas fa-history fs-5"></i>
        </a>
        <a href="javascript:void(0)" class="sidebar-link" :class="activeTab === 'customers' ? 'active' : ''" @click="activeTab = 'customers'" title="Customers">
            <i class="fas fa-users fs-5"></i>
        </a>
        <div class="mt-auto mb-4">
            <a href="javascript:void(0)" class="sidebar-link" @click="location.reload()" title="Refresh">
                <i class="fas fa-sync-alt fs-5"></i>
            </a>
        </div>
    </div>

    <!-- Modals (Variants, Receipt, Return) -->
    <!-- ... Variants Modal ... -->
    <div class="modal fade" id="variantModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">
                <div class="modal-header border-0">
                    <h5 class="fw-bold" x-text="activeProduct?.title"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="list-group list-group-flush">
                        <template x-for="variant in activeProduct?.variants" :key="variant.id">
                            <button class="list-group-item list-group-item-action d-flex justify-content-between align-items-center border-0 py-3 rounded-3 mb-2 bg-light" @click="addVariantToCart(variant)">
                                <span class="fw-medium" x-text="variant.title"></span>
                                <span class="fw-bold text-accent" x-text="'$' + variant.price"></span>
                            </button>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Receipt Modal (Aesthetic Upgrade) -->
    <div class="modal fade" id="receiptModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 380px;">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden" id="receiptContent">
                <div class="p-4 text-center bg-white">
                    <h4 class="fw-bold mb-1 text-dark">SPORTS HERO</h4>
                    <p class="text-muted small mb-4">Professional Gear Store<br>Tel: +1 234 567 890</p>
                    
                    <div class="badge bg-light text-muted mb-4 px-4 py-2 border rounded-pill fw-bold" x-show="viewingInvoice?.isReturn">RETURN INVOICE</div>
                    <div class="badge bg-light text-dark mb-4 px-4 py-2 border rounded-pill fw-bold" x-show="!viewingInvoice?.isReturn">SALE INVOICE</div>

                    <div class="border-top border-bottom py-3 mb-4 small text-start">
                        <div class="d-flex justify-content-between mb-1"><span>Date:</span> <span class="fw-medium text-dark" x-text="viewingInvoice ? (viewingInvoice.day + ' ' + viewingInvoice.time) : new Date().toLocaleString()"></span></div>
                        <div class="d-flex justify-content-between"><span>Receipt ID:</span> <span class="fw-bold text-dark" x-text="viewingInvoice ? viewingInvoice.ref : lastOrderRef"></span></div>
                    </div>

                    <!-- Sold Items Section -->
                    <div class="text-start small fw-bold text-muted text-uppercase letter-spacing-1 mb-2">Items Purchased</div>
                    <table class="table table-borderless table-sm small text-start mb-0">
                        <thead>
                            <tr class="border-bottom text-muted" style="font-size: 0.75rem;"><th>Item</th><th class="text-center">Qty</th><th class="text-end">Total</th></tr>
                        </thead>
                        <tbody>
                            <template x-for="item in (viewingInvoice ? viewingInvoice.items : cart)" :key="item.cartId">
                                <tr class="border-bottom-dashed">
                                    <td class="py-2 fw-medium text-dark" x-text="item.title"></td>
                                    <td class="py-2 text-center text-muted" x-text="item.qty"></td>
                                    <td class="py-2 text-end fw-bold text-dark" x-text="'$' + (item.price * item.qty).toFixed(2)"></td>
                                </tr>
                            </template>
                        </tbody>
                    </table>

                    <!-- Returned Items Section -->
                    <template x-if="viewingInvoice?.returns?.length > 0">
                        <div class="mt-4">
                            <div class="text-start small fw-bold text-muted text-uppercase letter-spacing-1 mb-2 border-top pt-3">Refunded Items</div>
                            <table class="table table-borderless table-sm small text-start mb-0">
                                <tbody>
                                    <template x-for="ret in viewingInvoice.returns" :key="ret.id">
                                        <template x-for="ri in ret.items" :key="ri.id">
                                            <tr class="border-bottom-dashed">
                                                <td class="py-2 fw-medium text-muted" x-text="ri.product.title"></td>
                                                <td class="py-2 text-center text-muted" x-text="ri.quantity"></td>
                                                <td class="py-2 text-end fw-bold text-muted" x-text="'-$' + ((ri.refund_price || ri.price) * ri.quantity).toFixed(2)"></td>
                                            </tr>
                                        </template>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </template>

                    <div class="border-top pt-3 mt-4">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="text-muted small">Total Paid Amount</span>
                            <span class="h5 mb-0 fw-bold text-dark" x-text="'$' + (viewingInvoice ? viewingInvoice.total : cartTotal.toFixed(2))"></span>
                        </div>
                        <template x-if="viewingInvoice?.returns?.length > 0">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="small text-muted">Total Refunded</span>
                                <span class="fw-bold text-muted" x-text="'-$' + calculateRefundedAmount(viewingInvoice).toFixed(2)"></span>
                            </div>
                        </template>
                        <template x-if="viewingInvoice?.returns?.length > 0">
                            <div class="d-flex justify-content-between align-items-center border-top pt-2 mt-2">
                                <span class="fw-bold small text-dark">Current Net Sale</span>
                                <span class="h4 mb-0 fw-bold text-dark" x-text="'$' + (parseFloat(viewingInvoice.total) - calculateRefundedAmount(viewingInvoice)).toFixed(2)"></span>
                            </div>
                        </template>
                    </div>

                    <div class="mt-4 p-3 bg-light rounded-3 text-start border-0">
                        <p class="small fw-bold mb-1 text-dark">Return Policy:</p>
                        <p class="mb-0 text-muted" style="font-size: 0.7rem; line-height: 1.4;">
                            Exchange within 7 days with original receipt. Goods must be in original condition.
                        </p>
                    </div>

                    <div class="mt-4 pt-3 border-top border-dashed text-muted xsmall">
                        Thank you for shopping with Sports Hero!
                    </div>
                </div>
                <div class="modal-footer border-0 p-0 d-print-none bg-light">
                    <button class="btn btn-dark w-100 rounded-0 py-3 fw-bold" onclick="window.print()">
                        <i class="fas fa-print me-2"></i> PRINT RECEIPT
                    </button>
                    <button class="btn btn-white w-100 rounded-0 py-2 small text-muted border-top" data-bs-dismiss="modal">Close Window</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="product-section">
        <!-- New Sale View -->
        <div x-show="activeTab === 'sale'">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold mb-0">Products Catalog</h4>
                <div class="input-group rounded-pill overflow-hidden shadow-sm" style="width: 350px;">
                    <span class="input-group-text bg-white border-0"><i class="fas fa-search text-muted"></i></span>
                    <input type="text" x-model="search" class="form-control border-0 py-2" placeholder="Search item or barcode...">
                </div>
            </div>

            <!-- Categories -->
            <div class="d-flex overflow-auto pb-3 mb-4 no-scrollbar">
                <a href="javascript:void(0)" class="category-pill" :class="selectedCategory === null ? 'active' : ''" @click="selectedCategory = null">All Categories</a>
                @foreach($categories as $category)
                <a href="javascript:void(0)" class="category-pill" :class="selectedCategory === {{ $category['id'] }} ? 'active' : ''" @click="selectedCategory = {{ $category['id'] }}">{{ $category['title'] }}</a>
                @endforeach
            </div>

            <!-- Products Grid -->
            <div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4">
                <template x-for="product in filteredProducts" :key="product.id">
                    <div class="col">
                        <div class="product-card border-0" @click="addToCart(product)">
                            <div class="bg-primary-soft" style="height: 140px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-box fa-3x text-accent opacity-25"></i>
                            </div>
                            <div class="p-3">
                                <div class="fw-bold text-truncate" x-text="product.title"></div>
                                <div class="text-muted small mb-2" x-text="'Code: ' + product.code"></div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-bold fs-5 text-accent" x-text="'$' + parseFloat(product.price).toFixed(2)"></span>
                                    <span class="badge bg-success-soft text-success rounded-pill px-2">Available</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- History View -->
        <div x-show="activeTab === 'history'" x-transition>
            <h4 class="fw-bold mb-4">Order History & Invoices</h4>
            <div class="card border-0 rounded-4 shadow-sm overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr class="text-muted small">
                                <th class="py-3 px-4">Receipt #</th>
                                <th>Date/Time</th>
                                <th>Items</th>
                                <th>Grand Total</th>
                                <th class="text-end px-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="sale in recentSales" :key="sale.ref">
                                <tr>
                                    <td class="px-4"><span class="fw-bold text-dark" x-text="sale.ref"></span></td>
                                    <td class="small" x-text="sale.day + ' ' + sale.time"></td>
                                    <td x-text="sale.items.length + ' Items'"></td>
                                    <td><span class="fw-bold text-dark" x-text="'$' + sale.total"></span></td>
                                    <td class="text-end px-4">
                                        <button class="btn btn-sm btn-light border rounded-pill px-3" @click="viewInvoice(sale)"><i class="fas fa-file-invoice me-1 text-muted"></i> Invoice</button>
                                        <button class="btn btn-sm btn-light border rounded-pill px-3" x-show="!sale.isReturn" @click="initiateReturn(sale)"><i class="fas fa-undo me-1 text-muted"></i> Return</button>
                                    </td>
                                </tr>
                            </template>
                            <template x-if="recentSales.length === 0">
                                <tr><td colspan="5" class="text-center py-5 text-muted">No transactions found for today.</td></tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Customers View -->
        <div x-show="activeTab === 'customers'" x-transition>
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold mb-0 text-dark">Customer Database</h4>
                <div class="input-group rounded-3 overflow-hidden" style="width: 350px;">
                    <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                    <input type="text" x-model="customerSearch" class="form-control border-start-0" placeholder="Search by name or phone...">
                </div>
            </div>
            <div class="row g-4">
                <template x-for="customer in filteredCustomers" :key="customer.id">
                    <div class="col-md-4">
                        <div class="card border rounded-3 p-3 bg-white">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-light rounded-circle p-3 me-3 text-muted"><i class="fas fa-user"></i></div>
                                <div>
                                    <div class="fw-bold text-dark" x-text="customer.name"></div>
                                    <div class="text-muted small" x-text="customer.phone"></div>
                                </div>
                            </div>
                            <button class="btn btn-light w-100 rounded-3 small border" @click="selectCustomer(customer)">Select for Order</button>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <!-- Right Cart Sidebar (Terminal - Now Always Visible) -->
    <div class="cart-section overflow-hidden">
        <div class="cart-header bg-white border-bottom p-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold text-uppercase letter-spacing-1 mb-0 text-muted small">Terminal Selection</h6>
                <button class="btn btn-link btn-sm text-danger p-0" @click="clearCart()" title="Clear Cart"><i class="fas fa-trash-alt"></i></button>
            </div>

            <!-- Customer Toggle -->
            <div class="bg-light p-1 rounded-3 d-flex mb-3">
                <button class="btn btn-sm flex-fill rounded-2 border-0 transition-all" 
                        :class="!selectedCustomer ? 'bg-white shadow-sm fw-bold text-dark' : 'text-muted'"
                        @click="selectedCustomer = null">
                    <i class="fas fa-walking me-1"></i> Walk-in
                </button>
                <button class="btn btn-sm flex-fill rounded-2 border-0 transition-all" 
                        :class="selectedCustomer ? 'bg-white shadow-sm fw-bold text-dark' : 'text-muted'"
                        @click="activeTab = 'customers'">
                    <i class="fas fa-user-plus me-1"></i> Registered
                </button>
            </div>

            <!-- Selected Customer Info -->
            <div class="p-2 border rounded-3 bg-white d-flex justify-content-between align-items-center" x-show="selectedCustomer" x-transition>
                <div class="d-flex align-items-center">
                    <div class="bg-dark text-white rounded-circle small d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px;">
                        <i class="fas fa-user xsmall"></i>
                    </div>
                    <div>
                        <div class="fw-bold small text-dark" x-text="selectedCustomer?.name"></div>
                        <div class="text-muted xsmall" x-text="selectedCustomer?.phone"></div>
                    </div>
                </div>
                <i class="fas fa-times cursor-pointer text-muted hover-dark" @click="selectedCustomer = null"></i>
            </div>
        </div>

        <div class="cart-items bg-light-subtle">
            <template x-for="(item, index) in cart" :key="index">
                <div class="cart-item">
                    <div class="flex-grow-1">
                        <div class="fw-bold small text-dark" x-text="item.title"></div>
                        <div class="text-muted xsmall" x-text="'$' + item.price + ' x ' + item.qty"></div>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="d-flex align-items-center bg-white rounded-pill border px-1 me-2 shadow-sm">
                            <button class="btn btn-sm py-0 px-1 border-0" @click="updateQty(index, -1)">-</button>
                            <span class="small fw-bold px-2" x-text="item.qty"></span>
                            <button class="btn btn-sm py-0 px-1 border-0" @click="updateQty(index, 1)">+</button>
                        </div>
                        <div class="text-end fw-bold small text-dark" style="width: 55px;" x-text="'$' + (item.price * item.qty).toFixed(2)"></div>
                    </div>
                </div>
            </template>
            <div x-show="cart.length === 0" class="text-center py-5">
                <div class="opacity-25 mb-3"><i class="fas fa-terminal fa-3x text-muted"></i></div>
                <p class="text-muted small">Terminal Ready</p>
            </div>
        </div>

        <div class="cart-footer">
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted small">Subtotal</span>
                <span class="fw-medium text-dark" x-text="'$' + subtotal.toFixed(2)"></span>
            </div>
            <div class="d-flex justify-content-between h4 fw-bold mt-2 pt-2 border-top">
                <span class="text-dark">Payable</span>
                <span class="text-dark" x-text="'$' + subtotal.toFixed(2)"></span>
            </div>
            <button class="btn-checkout mt-3" :disabled="cart.length === 0 || activeTab !== 'sale'" @click="checkout()">
                <span x-show="!processing">Complete Transaction</span>
                <span x-show="processing"><i class="fas fa-spinner fa-spin"></i> Processing...</span>
            </button>
            <div x-show="activeTab !== 'sale'" class="text-center mt-2 small text-muted">
                Switch to <strong>Sale</strong> tab to checkout
            </div>
        </div>
    </div>

    <!-- Premium Return Processing View -->
    <template x-if="returningOrder">
        <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center" style="background: rgba(0,0,0,0.6); z-index: 2000; backdrop-filter: blur(5px);">
            <div class="bg-white rounded-4 shadow-2xl p-0 overflow-hidden border-0" style="width: 650px;">
                <!-- Header -->
                <div class="bg-white p-4 d-flex justify-content-between align-items-center border-bottom">
                    <div>
                        <h4 class="fw-bold mb-0 text-dark">Process Return</h4>
                        <p class="mb-0 text-muted small">Order Reference: <span x-text="returningOrder.ref" class="fw-bold"></span></p>
                    </div>
                    <button class="btn-close" @click="returningOrder = null"></button>
                </div>

                <div class="p-4">
                    <!-- Mode Selection -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-12">
                            <label class="small fw-bold text-muted mb-2 d-block text-uppercase letter-spacing-1">Return Method</label>
                            <div class="d-flex gap-3">
                                <label class="border rounded-3 p-3 flex-fill cursor-pointer transition-all" :class="returnMode === 'full' ? 'border-dark bg-light' : 'bg-white border-muted'">
                                    <input type="radio" name="return_mode" value="full" x-model="returnMode" @change="handleReturnModeChange()" class="d-none">
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-circle p-2 me-3" :class="returnMode === 'full' ? 'bg-dark text-white' : 'bg-light text-muted'">
                                            <i class="fas fa-check-circle"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold" :class="returnMode === 'full' ? 'text-dark' : 'text-muted'">Full Return</div>
                                            <div class="xsmall text-muted">Refund all items</div>
                                        </div>
                                    </div>
                                </label>
                                <label class="border rounded-3 p-3 flex-fill cursor-pointer transition-all" :class="returnMode === 'partial' ? 'border-dark bg-light' : 'bg-white border-muted'">
                                    <input type="radio" name="return_mode" value="partial" x-model="returnMode" @change="handleReturnModeChange()" class="d-none">
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-circle p-2 me-3" :class="returnMode === 'partial' ? 'bg-dark text-white' : 'bg-light text-muted'">
                                            <i class="fas fa-list-ul"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold" :class="returnMode === 'partial' ? 'text-dark' : 'text-muted'">Partial Return</div>
                                            <div class="xsmall text-muted">Select specific items</div>
                                        </div>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Items List -->
                    <div class="mb-4">
                        <label class="small fw-bold text-muted mb-2 d-block text-uppercase letter-spacing-1" x-text="returnMode === 'full' ? 'Items to be Returned' : 'Select Quantities'"></label>
                        <div class="list-group list-group-flush overflow-auto border rounded-3 bg-white" style="max-height: 300px;">
                            <template x-for="item in returningOrder.items" :key="item.cartId">
                                <div class="list-group-item bg-transparent border-bottom p-3" x-show="item.availableQty > 0">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="flex-grow-1">
                                            <div class="fw-bold text-dark" x-text="item.title"></div>
                                            <div class="small text-muted">
                                                Purchased: <span x-text="item.qty"></span> | 
                                                <span>Left: <span x-text="item.availableQty" class="fw-bold"></span></span>
                                            </div>
                                        </div>
                                        
                                        <!-- Full Return Display -->
                                        <div x-show="returnMode === 'full'" class="text-end">
                                            <span class="badge bg-light text-dark border rounded-pill px-3" x-text="item.availableQty + ' Returning'"></span>
                                            <div class="fw-bold text-dark mt-1" x-text="'-$' + (item.price * item.availableQty).toFixed(2)"></div>
                                        </div>

                                        <!-- Partial Return Stepper -->
                                        <div x-show="returnMode === 'partial'" class="d-flex align-items-center">
                                            <div class="d-flex align-items-center bg-white rounded-pill border px-1 me-3">
                                                <button class="btn btn-sm py-1 px-2 border-0" @click="if(item.returnQty > 0) item.returnQty--">-</button>
                                                <input type="number" class="form-control form-control-sm border-0 bg-transparent text-center fw-bold p-0" style="width: 40px;" x-model.number="item.returnQty" readonly>
                                                <button class="btn btn-sm py-1 px-2 border-0" @click="if(item.returnQty < item.availableQty) item.returnQty++">+</button>
                                            </div>
                                            <div class="text-end" style="width: 80px;">
                                                <div class="fw-bold text-dark" x-text="'-$' + (item.price * (item.returnQty || 0)).toFixed(2)"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Summary Footer -->
                    <div class="bg-light rounded-3 p-4 border">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted small mb-1">TOTAL REFUND</h6>
                                <h3 class="fw-bold mb-0 text-dark" x-text="'$' + calculateRefundTotal().toFixed(2)"></h3>
                            </div>
                            <button class="btn btn-dark btn-lg rounded-3 px-5 fw-bold py-3 shadow-sm" 
                                    :disabled="calculateRefundTotal() <= 0" 
                                    @click="processReturn()">
                                Confirm & Issue Refund
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </template>
</div>
@endsection

@section('scripts')
<script>
    function posApp() {
        return {
            products: @json($products),
            categories: @json($categories),
            customers: [],
            activeTab: 'sale',
            search: '',
            customerSearch: '',
            selectedCategory: null,
            selectedCustomer: null,
            cart: [],
            processing: false,
            activeProduct: null,
            lastOrderRef: '----',
            recentSales: [],
            viewingInvoice: null,
            returningOrder: null,
            returnMode: 'partial',

            async init() {
                await this.fetchHistory();
                await this.fetchCustomers();
            },

            async fetchHistory() {
                try {
                    const res = await fetch('{{ config('app.api_url') }}/pos/history');
                    const data = await res.json();
                    if (data.success) {
                        this.recentSales = data.orders.map(o => ({
                            id: o.id,
                            ref: o.order_number,
                            total: parseFloat(o.total_amount).toFixed(2),
                            time: new Date(o.created_at).toLocaleTimeString(),
                            day: new Date(o.created_at).toLocaleDateString(),
                            items: o.items.map(i => ({
                                cartId: i.id,
                                product_id: i.product_id,
                                variant_id: i.variant_id,
                                title: i.product.title,
                                price: parseFloat(i.price),
                                qty: i.quantity,
                                returnQty: 0
                            })),
                            returns: o.returns.map(r => ({
                                ...r,
                                total_return_amount: parseFloat(r.total_return_amount),
                                items: r.items.map(ri => ({
                                    ...ri,
                                    price: parseFloat(ri.refund_price || ri.price)
                                }))
                            })),
                            isReturn: false
                        }));
                    }
                } catch (e) {
                    console.error("History fetch failed", e);
                }
            },

            handleReturnModeChange() {
                // Using .map to create a new array to ensure reactivity triggers correctly
                this.returningOrder.items = this.returningOrder.items.map(item => {
                    return {
                        ...item,
                        returnQty: this.returnMode === 'full' ? item.availableQty : 0
                    };
                });
            },

            async fetchCustomers() {
                try {
                    const res = await fetch('{{ config('app.api_url') }}/pos/customers');
                    const data = await res.json();
                    if (data.success) this.customers = data.data;
                } catch (e) {
                    console.error("Customers fetch failed", e);
                }
            },

            get filteredProducts() {
                return this.products.filter(p => {
                    const matchSearch = p.title.toLowerCase().includes(this.search.toLowerCase()) || 
                                       p.code.toLowerCase().includes(this.search.toLowerCase());
                    const matchCategory = this.selectedCategory === null || p.category_id == this.selectedCategory;
                    return matchSearch && matchCategory;
                });
            },

            get filteredCustomers() {
                return this.customers.filter(c => 
                    c.name.toLowerCase().includes(this.customerSearch.toLowerCase()) || 
                    c.phone.includes(this.customerSearch)
                );
            },

            selectCustomer(customer) {
                this.selectedCustomer = customer;
                this.activeTab = 'sale';
            },

            get cartTotal() {
                return this.cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
            },

            get subtotal() {
                return this.cartTotal;
            },

            updateQty(index, delta) {
                this.cart[index].qty += delta;
                if (this.cart[index].qty <= 0) {
                    this.cart.splice(index, 1);
                }
            },

            clearCart() {
                if(confirm('Clear all items from cart?')) {
                    this.cart = [];
                    this.selectedCustomer = null;
                }
            },

            addToCart(product) {
                if (product.have_variants) {
                    this.activeProduct = product;
                    new bootstrap.Modal(document.getElementById('variantModal')).show();
                    return;
                }
                this.addItemToCart(product.id, null, product.title, product.price);
            },

            addItemToCart(productId, variantId, title, price) {
                const cartId = variantId ? `v${variantId}` : `p${productId}`;
                const existing = this.cart.find(item => item.cartId === cartId);
                if (existing) {
                    existing.qty++;
                } else {
                    this.cart.push({
                        cartId: cartId,
                        product_id: productId,
                        variant_id: variantId,
                        title: title,
                        price: parseFloat(price),
                        qty: 1
                    });
                }
            },

            addVariantToCart(variant) {
                this.addItemToCart(this.activeProduct.id, variant.id, `${this.activeProduct.title} - ${variant.title}`, variant.price);
                bootstrap.Modal.getInstance(document.getElementById('variantModal')).hide();
            },

            viewInvoice(sale) {
                this.viewingInvoice = sale;
                new bootstrap.Modal(document.getElementById('receiptModal')).show();
            },

            initiateReturn(sale) {
                this.returnMode = 'partial';
                // Prepare items with returnQty for the UI, accounting for previous partial returns
                sale.items.forEach(item => {
                    const alreadyReturned = (sale.returns || []).reduce((sum, ret) => {
                        const ri = ret.items.find(ri => ri.product_id === item.product_id && (ri.variant_id == item.variant_id));
                        return sum + (ri ? ri.quantity : 0);
                    }, 0);
                    item.availableQty = item.qty - alreadyReturned;
                    item.returnQty = 0;
                });
                this.returningOrder = JSON.parse(JSON.stringify(sale)); // Clone to avoid direct mutations
            },

            calculateRefundTotal() {
                if(!this.returningOrder) return 0;
                return this.returningOrder.items.reduce((sum, item) => sum + (item.price * (item.returnQty || 0)), 0);
            },

            calculateRefundedAmount(sale) {
                if(!sale.returns) return 0;
                return sale.returns.reduce((sum, ret) => sum + parseFloat(ret.total_return_amount), 0);
            },

            async processReturn() {
                try {
                    const res = await fetch('{{ config('app.api_url') }}/pos/returns', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                        body: JSON.stringify({
                            order_id: this.returningOrder.id,
                            items: this.returningOrder.items.filter(i => i.returnQty > 0).map(i => ({
                                product_id: i.product_id,
                                variant_id: i.variant_id || null,
                                qty: i.returnQty,
                                price: i.price
                            })),
                            total_amount: this.calculateRefundTotal()
                        })
                    });
                    const result = await res.json();
                    if (result.success) {
                        alert('Return processed successfully. Stock has been updated.');
                        this.returningOrder = null;
                        await this.fetchHistory();
                    }
                } catch (e) {
                    alert('Return processing failed.');
                }
            },

            async checkout() {
                if (this.cart.length === 0) return;
                
                this.processing = true;
                const saleData = {
                    store_id: 1, 
                    customer_id: this.selectedCustomer?.id || null,
                    items: this.cart,
                    total_amount: this.subtotal
                };

                try {
                    const response = await fetch('{{ config('app.api_url') }}/pos/sales', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                        body: JSON.stringify(saleData)
                    });

                    const result = await response.json();
                    if (result.success) {
                        this.lastOrderRef = result.order.order_number;
                        this.viewingInvoice = null;
                        
                        await this.fetchHistory();
                        new bootstrap.Modal(document.getElementById('receiptModal')).show();
                        
                        this.cart = [];
                        this.selectedCustomer = null;
                    } else {
                        alert('Error: ' + (result.message || 'Failed to place order'));
                    }
                } catch (error) {
                    alert('Server error during checkout');
                } finally {
                    this.processing = false;
                }
            }
        }
    }
</script>
@endsection
