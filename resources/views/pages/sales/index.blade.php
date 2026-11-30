@extends('layouts.admin')

@section('title', 'POS')
@section('page_title', 'Point of Sale')
@section('page_description', 'Process customer purchases and manage daily transactions')

@section('content')

<div
    class="min-h-screen bg-[#f8f9fa] px-5 py-7 sm:px-8 lg:px-10"
    x-data="posPage(@js($products->map(fn ($product) => [
        'id' => $product->id,
        'name' => $product->name,
        'price' => (float) $product->price,
        'unit' => $product->unit,
        'stock' => (float) $product->stock_quantity,
        'category' => $product->category->name ?? 'Uncategorized',
    ])->values()))"
>

{{-- Successful Sale Dialog --}}
@if (session('success') && session('receipt_no'))
    <div
        x-data="{ open: true }"
        x-show="open"
        x-cloak
        class="fixed inset-0 z-[100] flex items-center justify-center bg-gray-900/40 px-4 backdrop-blur-sm"
        @keydown.escape.window="open = false"
    >
        <div
            x-show="open"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            class="w-full max-w-sm rounded-2xl bg-white p-7 text-center shadow-2xl"
            @click.outside="open = false"
        >
            {{-- Success Icon --}}
            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-[#eef6f0]">
                <svg class="h-8 w-8 text-[#71977b]" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="m5 12 4 4L19 6"/>
                </svg>
            </div>

            <h2 class="mt-5 text-lg font-semibold text-[#3c4043]">
                Sale Completed!
            </h2>

            <p class="mt-2 text-sm leading-relaxed text-[#80868b]">
                The transaction has been successfully processed and your inventory has been updated.
            </p>

            {{-- Receipt Number --}}
            <div class="mt-5 rounded-xl border border-[#edf0f2] bg-[#f8f9fa] px-4 py-3">
                <p class="text-[10px] font-medium uppercase tracking-wider text-[#9aa0a6]">
                    Receipt Number
                </p>
                <p class="mt-1 text-sm font-semibold text-[#6686b8]">
                    {{ session('receipt_no') }}
                </p>
            </div>

            <button
                type="button"
                @click="open = false"
                class="mt-6 h-11 w-full rounded-full bg-[#6686b8] text-sm font-semibold text-white transition hover:bg-[#5879ad]"
            >
                Continue to POS
            </button>
        </div>
    </div>
@endif


    {{-- Sale completed notification --}}
    @if (session('receipt_no'))
        <div class="mb-5 flex flex-col gap-2 rounded-xl border border-[#dcebe0] bg-[#f0f7f1] px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-semibold text-[#477b57]">Transaction completed</p>
                <p class="mt-1 text-xs text-[#668b70]">
                    Receipt number: {{ session('receipt_no') }}
                </p>
            </div>
            <span class="text-xs font-medium text-[#668b70]">Stock has been updated.</span>
        </div>
    @endif

    {{-- Validation errors --}}
    @if ($errors->any())
        <div class="mb-5 rounded-xl border border-[#f2d6d4] bg-[#fff5f4] px-5 py-4">
            <p class="text-sm font-semibold text-[#b75e58]">Unable to complete the sale</p>
            <ul class="mt-2 list-inside list-disc space-y-1 text-xs text-[#b75e58]">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 items-start gap-6 xl:grid-cols-[minmax(0,1fr)_390px]">

        {{-- LEFT: PRODUCT SELECTION --}}
        <section class="min-w-0">

            {{-- Product search --}}
            <div class="mb-5 rounded-2xl border border-[#edf0f2] bg-white p-4 shadow-sm">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-sm font-semibold text-[#3c4043]">Select Products</h2>
                        <p class="mt-1 text-xs text-[#9aa0a6]">
                            Search and add products to the current transaction.
                        </p>
                    </div>

                    <div class="relative w-full sm:max-w-[300px]">
                        <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#9aa0a6]"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <circle cx="11" cy="11" r="7"/>
                            <path stroke-linecap="round" d="m16 16 4 4"/>
                        </svg>

                        <input
                            type="text"
                            x-model="search"
                            placeholder="Search product name or category..."
                            class="h-10 w-full rounded-full border border-[#e8eaed] bg-white pl-9 pr-4 text-sm text-[#3c4043] outline-none placeholder:text-[#aab0b6] focus:border-[#9bb5dc] focus:ring-2 focus:ring-[#edf3fc]"
                        >
                    </div>
                </div>
            </div>

            {{-- Product count --}}
            <div class="mb-3 flex items-center justify-between">
                <p class="text-xs font-medium text-[#80868b]">
                    Available products
                </p>
                <p class="text-xs text-[#9aa0a6]" x-text="filteredProducts.length + ' products'"></p>
            </div>

            {{-- Product cards --}}
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 2xl:grid-cols-3">
                <template x-for="product in filteredProducts" :key="product.id">
                    <button
                        type="button"
                        @click="addToCart(product)"
                        class="group flex min-w-0 flex-col rounded-2xl border border-[#edf0f2] bg-white p-4 text-left shadow-sm transition hover:border-[#cbd9ed] hover:shadow-md"
                    >
                        <div class="flex w-full items-start justify-between gap-3">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#edf3fc] text-[#7898cc]">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m12 3 9 5-9 5-9-5 9-5Zm-9 5v9l9 5 9-5V8M12 13v9"/>
                                </svg>
                            </div>

                            <span
                                class="rounded-full px-2.5 py-1 text-[10px] font-medium"
                                :class="product.stock <= 5
                                    ? 'bg-[#fff5e8] text-[#b68b4b]'
                                    : 'bg-[#eef6f0] text-[#71977b]'"
                                x-text="product.stock + ' in stock'"
                            ></span>
                        </div>

                        <div class="mt-4 min-w-0">
                            <p class="truncate text-sm font-semibold text-[#3c4043]" x-text="product.name"></p>
                            <p class="mt-1 truncate text-xs text-[#9aa0a6]" x-text="product.category"></p>
                        </div>

                        <div class="mt-4 flex w-full items-end justify-between gap-2">
                            <div>
                                <p class="text-[10px] text-[#9aa0a6]">Selling price</p>
                                <p class="mt-0.5 text-base font-semibold text-[#536f9a]" x-text="formatCurrency(product.price)"></p>
                                <p class="text-[10px] text-[#aab0b6]" x-text="'per ' + product.unit"></p>
                            </div>

                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#edf3fc] text-[#7898cc] transition group-hover:bg-[#6686b8] group-hover:text-white">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14"/>
                                </svg>
                            </span>
                        </div>
                    </button>
                </template>
            </div>

            {{-- No products --}}
            <div
                x-show="filteredProducts.length === 0"
                x-cloak
                class="rounded-2xl border border-dashed border-[#dfe3e7] bg-white px-5 py-16 text-center"
            >
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-[#f1f3f4] text-[#9aa0a6]">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                        <circle cx="11" cy="11" r="7"/>
                        <path stroke-linecap="round" d="m16 16 4 4"/>
                    </svg>
                </div>
                <p class="mt-3 text-sm font-medium text-[#5f6368]">No products found</p>
                <p class="mt-1 text-xs text-[#9aa0a6]">Try a different search or check your inventory.</p>
            </div>

            @if ($products->isEmpty())
                <div class="mt-4 rounded-xl border border-[#f0e5cf] bg-[#fffaf0] px-4 py-3 text-xs text-[#9b8050]">
                    There are currently no products with available stock. Add stock through New Stock Entries first.
                </div>
            @endif
        </section>

        {{-- RIGHT: CART AND CHECKOUT --}}
        <aside class="min-w-0 xl:sticky xl:top-5">
            <form method="POST" action="{{ route('sales.store') }}" @submit="submitting = true">
                @csrf

                <div class="overflow-hidden rounded-2xl border border-[#edf0f2] bg-white shadow-sm">

                    {{-- Cart header --}}
                    <div class="flex items-center justify-between border-b border-[#f0f2f4] px-5 py-4">
                        <div>
                            <h2 class="text-sm font-semibold text-[#3c4043]">Current Sale</h2>
                            <p class="mt-1 text-xs text-[#9aa0a6]" x-text="cart.length + ' different products'"></p>
                        </div>

                        <button
                            type="button"
                            @click="clearCart()"
                            :disabled="cart.length === 0"
                            class="text-xs font-medium text-[#c47e79] transition hover:text-[#b75e58] disabled:cursor-not-allowed disabled:opacity-40"
                        >
                            Clear cart
                        </button>
                    </div>

                    {{-- Customer selection --}}
                    <div class="border-b border-[#f0f2f4] px-5 py-4">
                        <div class="mb-2 flex items-center justify-between">
                            <label class="text-xs font-medium text-[#5f6368]">Customer</label>
                            <a
                                href="{{ route('customers.index') }}"
                                class="text-xs font-medium text-[#6686b8] hover:underline"
                            >
                                + Add Customer
                            </a>
                        </div>

                        <select
                            name="customer_id"
                            class="h-10 w-full rounded-lg border border-[#e8eaed] bg-white px-3 text-sm text-[#5f6368] outline-none focus:border-[#9bb5dc] focus:ring-2 focus:ring-[#edf3fc]"
                        >
                            <option value="">Walk-in Customer</option>
                            @foreach ($customers as $customer)
                                <option value="{{ $customer->id }}">
                                    {{ $customer->customer_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Cart items --}}
                    <div class="max-h-[360px] min-h-[150px] divide-y divide-[#f1f3f4] overflow-y-auto px-5">
                        <template x-if="cart.length === 0">
                            <div class="flex min-h-[150px] flex-col items-center justify-center text-center">
                                <div class="flex h-11 w-11 items-center justify-center rounded-full bg-[#f1f3f4] text-[#9aa0a6]">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M3 3h2l2.2 11.2a2 2 0 0 0 2 1.6h8.6a2 2 0 0 0 2-1.6L21 8H6"/>
                                        <circle cx="10" cy="20" r="1"/>
                                        <circle cx="18" cy="20" r="1"/>
                                    </svg>
                                </div>
                                <p class="mt-3 text-xs font-medium text-[#5f6368]">Your cart is empty</p>
                                <p class="mt-1 text-[11px] text-[#9aa0a6]">Select a product to start a sale.</p>
                            </div>
                        </template>

                        <template x-for="(item, index) in cart" :key="item.id">
                            <div class="py-4">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-xs font-semibold text-[#3c4043]" x-text="item.name"></p>
                                        <p class="mt-1 text-[11px] text-[#9aa0a6]" x-text="formatCurrency(item.price) + ' / ' + item.unit"></p>
                                    </div>

                                    <p class="shrink-0 text-xs font-semibold text-[#536f9a]"
                                        x-text="formatCurrency(item.price * item.quantity)"></p>
                                </div>

                                <div class="mt-3 flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <button
                                            type="button"
                                            @click="decreaseQuantity(item)"
                                            class="flex h-7 w-7 items-center justify-center rounded-full border border-[#e8eaed] text-[#5f6368] hover:bg-[#f8f9fa]"
                                        >−</button>

                                        <input
                                            type="number"
                                            min="0.001"
                                            step="0.001"
                                            :max="item.stock"
                                            x-model.number="item.quantity"
                                            @change="validateQuantity(item)"
                                            class="h-7 w-[72px] rounded-md border border-[#e8eaed] text-center text-xs text-[#3c4043] outline-none focus:border-[#9bb5dc]"
                                        >

                                        <button
                                            type="button"
                                            @click="increaseQuantity(item)"
                                            :disabled="item.quantity >= item.stock"
                                            class="flex h-7 w-7 items-center justify-center rounded-full border border-[#e8eaed] text-[#5f6368] hover:bg-[#f8f9fa] disabled:opacity-40"
                                        >+</button>
                                    </div>

                                    <button
                                        type="button"
                                        @click="removeItem(index)"
                                        class="text-[11px] font-medium text-[#c47e79] hover:text-[#b75e58]"
                                    >
                                        Remove
                                    </button>
                                </div>

                                <input type="hidden" :name="`items[${index}][product_id]`" :value="item.id">
                                <input type="hidden" :name="`items[${index}][quantity]`" :value="item.quantity">
                            </div>
                        </template>
                    </div>

                    {{-- Totals --}}
                    <div class="space-y-3 border-t border-[#f0f2f4] bg-[#fafbfc] px-5 py-4">
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-[#80868b]">Subtotal</span>
                            <span class="font-medium text-[#5f6368]" x-text="formatCurrency(subtotal)"></span>
                        </div>

                        <div class="flex items-center justify-between gap-4">
                            <label for="discount" class="text-xs text-[#80868b]">Discount</label>
                            <div class="relative w-[130px]">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs text-[#9aa0a6]">₱</span>
                                <input
                                    id="discount"
                                    name="discount"
                                    type="number"
                                    min="0"
                                    :max="subtotal"
                                    step="0.01"
                                    x-model.number="discount"
                                    class="h-9 w-full rounded-lg border border-[#e8eaed] bg-white pl-7 pr-3 text-right text-xs text-[#3c4043] outline-none focus:border-[#9bb5dc]"
                                >
                            </div>
                        </div>

                        <div class="flex items-center justify-between border-t border-[#edf0f2] pt-3">
                            <span class="text-sm font-semibold text-[#3c4043]">Total Amount</span>
                            <span class="text-xl font-semibold tracking-tight text-[#536f9a]" x-text="formatCurrency(total)"></span>
                        </div>
                    </div>

                    {{-- Payment --}}
                    <div class="space-y-4 px-5 py-5">
                        <div>
                            <label class="mb-1.5 block text-xs font-medium text-[#5f6368]">
                                Payment Method
                            </label>
                            <select
                                name="payment_method"
                                x-model="paymentMethod"
                                required
                                class="h-10 w-full rounded-lg border border-[#e8eaed] bg-white px-3 text-sm text-[#5f6368] outline-none focus:border-[#9bb5dc] focus:ring-2 focus:ring-[#edf3fc]"
                            >
                                <option value="cash">Cash</option>
                                <option value="gcash">GCash</option>
                                <option value="card">Card</option>
                                <option value="other">Other</option>
                            </select>
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-medium text-[#5f6368]">
                                Amount Paid
                            </label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-sm text-[#9aa0a6]">₱</span>
                                <input
                                    type="number"
                                    name="amount_paid"
                                    x-model.number="amountPaid"
                                    min="0"
                                    step="0.01"
                                    required
                                    placeholder="0.00"
                                    class="h-11 w-full rounded-lg border border-[#e8eaed] pl-8 pr-3 text-sm font-medium text-[#3c4043] outline-none focus:border-[#9bb5dc] focus:ring-2 focus:ring-[#edf3fc]"
                                >
                            </div>
                            @error('amount_paid')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-between rounded-lg bg-[#edf3fc] px-4 py-3">
                            <span class="text-xs font-medium text-[#6686b8]">Change</span>
                            <span class="text-base font-semibold text-[#536f9a]" x-text="formatCurrency(change)"></span>
                        </div>

                        <button
                            type="submit"
                            :disabled="cart.length === 0 || submitting || total < 0 || amountPaid < total"
                            class="flex h-11 w-full items-center justify-center gap-2 rounded-full bg-[#6686b8] px-5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#5879ad] disabled:cursor-not-allowed disabled:bg-[#b8c5d8]"
                        >
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/>
                            </svg>
                            <span x-text="submitting ? 'Processing...' : 'Complete Sale'"></span>
                        </button>

                        <p class="text-center text-[10px] text-[#aab0b6]">
                            Stock will be deducted after the sale is confirmed.
                        </p>
                    </div>
                </div>
            </form>
        </aside>
    </div>
</div>

<script>
    function posPage(products) {
        return {
            products: products,
            search: '',
            cart: [],
            discount: 0,
            amountPaid: 0,
            paymentMethod: 'cash',
            submitting: false,

            get filteredProducts() {
                const term = this.search.trim().toLowerCase();

                if (!term) return this.products;

                return this.products.filter(product =>
                    product.name.toLowerCase().includes(term) ||
                    product.category.toLowerCase().includes(term)
                );
            },

            get subtotal() {
                return this.cart.reduce((sum, item) => {
                    return sum + (Number(item.price) * Number(item.quantity));
                }, 0);
            },

            get total() {
                return Math.max(0, this.subtotal - Math.max(0, Number(this.discount) || 0));
            },

            get change() {
                return Math.max(0, (Number(this.amountPaid) || 0) - this.total);
            },

            formatCurrency(value) {
                return new Intl.NumberFormat('en-PH', {
                    style: 'currency',
                    currency: 'PHP',
                }).format(Number(value) || 0);
            },

            addToCart(product) {
                const existing = this.cart.find(item => item.id === product.id);

                if (existing) {
                    if (existing.quantity < existing.stock) {
                        existing.quantity = Math.round(
                            (existing.quantity + 1) * 1000
                        ) / 1000;
                    }
                    return;
                }

                this.cart.push({
                    ...product,
                    quantity: 1,
                });
            },

            increaseQuantity(item) {
                if (item.quantity < item.stock) {
                    item.quantity = Math.round(
                        (Number(item.quantity) + 1) * 1000
                    ) / 1000;
                }
            },

            decreaseQuantity(item) {
                if (item.quantity > 1) {
                    item.quantity = Math.round(
                        (Number(item.quantity) - 1) * 1000
                    ) / 1000;
                } else {
                    this.removeItem(this.cart.indexOf(item));
                }
            },

            validateQuantity(item) {
                let quantity = Number(item.quantity);

                if (!Number.isFinite(quantity) || quantity <= 0) {
                    quantity = 1;
                }

                item.quantity = Math.min(
                    item.stock,
                    Math.max(0.001, Math.round(quantity * 1000) / 1000)
                );
            },

            removeItem(index) {
                this.cart.splice(index, 1);
            },

            clearCart() {
                this.cart = [];
                this.discount = 0;
                this.amountPaid = 0;
            },
        };
    }
</script>

@endsection