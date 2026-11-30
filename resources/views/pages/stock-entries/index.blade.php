@extends('layouts.admin')

@section('title', 'New Stock Entries')
@section('page_title', 'New Stock Entries')
@section('page_description', 'Record incoming products and update your inventory')

@section('content')

@php
    $productOptions = $products->map(fn ($product) => [
        'id' => $product->id,
        'name' => $product->name,
        'unit' => $product->unit,
        'stock' => $product->stock_quantity,
    ])->values();
@endphp

<div
    class="min-h-screen bg-[#f8f9fa] px-5 py-7 sm:px-8 lg:px-10"
    x-data="stockEntryPage(@js($productOptions))"
    x-init="
        @if(session('success'))
            $nextTick(() => window.toast.success(@js(session('success'))))
        @endif
    "
>

    {{-- Page Heading --}}
    <div class="mb-7 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <p class="mb-1 text-[11px] font-semibold uppercase tracking-[1.5px] text-[#9aa5b1]">
                Inventory / Stock Management
            </p>
            <h1 class="text-2xl font-semibold tracking-tight text-[#536171]">
                New Stock Entries
            </h1>
            <p class="mt-1 text-sm text-[#929eaa]">
                Record products received from your suppliers.
            </p>
        </div>

        <button
            type="button"
            x-on:click="showModal = true"
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#7898cc] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#6686b8]"
        >
            <span class="text-lg leading-none">＋</span>
            New Stock Entry
        </button>
    </div>

    {{-- Summary Cards --}}
    <div class="mb-7 grid grid-cols-1 gap-4 sm:grid-cols-2">

        <div class="rounded-2xl border border-[#edf0f2] bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-[#929eaa]">Total Stock Entries</p>
                    <h2 class="mt-2 text-2xl font-semibold text-[#536171]">
                        {{ number_format($totalEntries) }}
                    </h2>
                    <p class="mt-1 text-xs text-[#a3adb7]">All recorded entries</p>
                </div>

                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#edf3fc] text-xl text-[#7898cc]">
                    ↓
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-[#edf0f2] bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-[#929eaa]">Entries Today</p>
                    <h2 class="mt-2 text-2xl font-semibold text-[#536171]">
                        {{ number_format($entriesToday) }}
                    </h2>
                    <p class="mt-1 text-xs text-[#a3adb7]">Received today</p>
                </div>

                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#eef6f0] text-xl text-[#81ad91]">
                    ✓
                </div>
            </div>
        </div>

    </div>

    {{-- Stock Entry History --}}
    <div class="overflow-hidden rounded-2xl border border-[#edf0f2] bg-white shadow-sm">

        <div class="flex flex-col justify-between gap-4 border-b border-[#edf0f2] p-5 sm:flex-row sm:items-center">
            <div>
                <h3 class="text-sm font-semibold text-[#536171]">Stock Entry History</h3>
                <p class="mt-1 text-xs text-[#9aa5b1]">
                    View all previously recorded stock entries.
                </p>
            </div>

            <form action="{{ route('stock-entries.index') }}" method="GET" class="flex w-full gap-2 sm:w-auto">
                <div class="relative min-w-0 flex-1 sm:w-72">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-[#aab2bb]">
                        ⌕
                    </span>
                    <input
                        type="search"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Search reference or supplier..."
                        class="w-full rounded-xl border border-[#e8ecf0] bg-[#fbfcfd] py-2.5 pl-9 pr-3 text-xs text-[#536171] outline-none transition placeholder:text-[#b0b8c1] focus:border-[#a8bddf] focus:ring-2 focus:ring-[#edf3fc]"
                    >
                </div>

                <button
                    type="submit"
                    class="rounded-xl border border-[#e8ecf0] px-4 py-2.5 text-xs font-semibold text-[#75808c] transition hover:bg-[#f5f7f9]"
                >
                    Search
                </button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[850px] text-left">
                <thead>
                    <tr class="border-b border-[#edf0f2] bg-[#fafbfc]">
                        <th class="px-5 py-4 text-[10px] font-semibold uppercase tracking-wider text-[#9aa5b1]">Reference No.</th>
                        <th class="px-5 py-4 text-[10px] font-semibold uppercase tracking-wider text-[#9aa5b1]">Supplier</th>
                        <th class="px-5 py-4 text-[10px] font-semibold uppercase tracking-wider text-[#9aa5b1]">Entry Date</th>
                        <th class="px-5 py-4 text-center text-[10px] font-semibold uppercase tracking-wider text-[#9aa5b1]">Products</th>
                        <th class="px-5 py-4 text-right text-[10px] font-semibold uppercase tracking-wider text-[#9aa5b1]">Total Amount</th>
                        <th class="px-5 py-4 text-right text-[10px] font-semibold uppercase tracking-wider text-[#9aa5b1]">Recorded By</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#f0f2f4]">

                    @forelse($entries as $entry)
                        <tr class="transition hover:bg-[#fafbfd]">
                            <td class="px-5 py-4">
                                <span class="text-xs font-semibold text-[#6686b8]">
                                    {{ $entry->reference_no }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                <span class="text-xs font-medium text-[#536171]">
                                    {{ $entry->supplier?->supplier_name ?? 'No supplier' }}
                                </span>
                            </td>

                            <td class="px-5 py-4 text-xs text-[#75808c]">
                                {{ $entry->entry_date->format('M d, Y') }}
                            </td>

                            <td class="px-5 py-4 text-center">
                                <span class="rounded-full bg-[#edf3fc] px-3 py-1 text-[11px] font-semibold text-[#7898cc]">
                                    {{ $entry->items_count }}
                                </span>
                            </td>

                            <td class="px-5 py-4 text-right text-xs font-semibold text-[#536171]">
                                ₱{{ number_format((float) $entry->total_amount, 2) }}
                            </td>

                            <td class="px-5 py-4 text-right text-xs text-[#929eaa]">
                                {{ $entry->creator?->name ?? 'System' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-16 text-center">
                                <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-[#f2f5f8] text-xl text-[#9aa5b1]">
                                    ↓
                                </div>
                                <p class="text-sm font-semibold text-[#75808c]">
                                    No stock entries found
                                </p>
                                <p class="mt-1 text-xs text-[#aab2bb]">
                                    Start by recording your first incoming stock.
                                </p>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        @if($entries->hasPages())
            <div class="border-t border-[#edf0f2] px-5 py-4">
                {{ $entries->links() }}
            </div>
        @endif

    </div>

    {{-- New Stock Entry Modal --}}
    <div
        x-cloak
        x-show="showModal"
        x-transition.opacity
        x-on:keydown.escape.window="showModal = false"
        class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-[#354252]/30 p-3 backdrop-blur-[2px] sm:p-6"
    >
        <div
            x-show="showModal"
            x-transition
            x-on:click.outside="showModal = false"
            class="my-auto w-full max-w-4xl overflow-hidden rounded-2xl bg-white shadow-2xl"
        >

            {{-- Modal Header --}}
            <div class="flex items-center justify-between border-b border-[#edf0f2] px-6 py-5">
                <div>
                    <h2 class="text-lg font-semibold text-[#536171]">
                        Create Stock Entry
                    </h2>
                    <p class="mt-1 text-xs text-[#9aa5b1]">
                        Enter the details of the products received.
                    </p>
                </div>

                <button
                    type="button"
                    x-on:click="showModal = false"
                    class="flex h-9 w-9 items-center justify-center rounded-full text-xl text-[#929eaa] transition hover:bg-[#f1f3f5]"
                >
                    ×
                </button>
            </div>

            <form action="{{ route('stock-entries.store') }}" method="POST">
                @csrf

                <div class="max-h-[70vh] space-y-6 overflow-y-auto p-6">

                    {{-- Entry Information --}}
                    <div>
                        <h3 class="mb-4 text-xs font-semibold uppercase tracking-wider text-[#75808c]">
                            Entry Information
                        </h3>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                            <div>
                                <label class="mb-2 block text-xs font-semibold text-[#75808c]">
                                    Supplier
                                </label>

                                <select
                                    name="supplier_id"
                                    class="w-full rounded-xl border border-[#e8ecf0] bg-[#fbfcfd] px-3 py-3 text-xs text-[#536171] outline-none focus:border-[#a8bddf] focus:ring-2 focus:ring-[#edf3fc]"
                                >
                                    <option value="">Select supplier (optional)</option>
                                    @foreach($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}" @selected(old('supplier_id') == $supplier->id)>
                                            {{ $supplier->supplier_name }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('supplier_id')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="mb-2 block text-xs font-semibold text-[#75808c]">
                                    Entry Date <span class="text-red-400">*</span>
                                </label>

                                <input
                                    type="date"
                                    name="entry_date"
                                    value="{{ old('entry_date', today()->format('Y-m-d')) }}"
                                    required
                                    class="w-full rounded-xl border border-[#e8ecf0] bg-[#fbfcfd] px-3 py-3 text-xs text-[#536171] outline-none focus:border-[#a8bddf] focus:ring-2 focus:ring-[#edf3fc]"
                                >

                                @error('entry_date')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="sm:col-span-2">
                                <label class="mb-2 block text-xs font-semibold text-[#75808c]">
                                    Reference Number
                                </label>

                                <div class="rounded-xl border border-dashed border-[#dce4ef] bg-[#f7f9fc] px-3 py-3 text-xs text-[#7898cc]">
                                    Automatically generated when you save this entry.
                                </div>
                            </div>

                        </div>
                    </div>

                    {{-- Products --}}
                    <div>
                        <div class="mb-4 flex items-center justify-between">
                            <div>
                                <h3 class="text-xs font-semibold uppercase tracking-wider text-[#75808c]">
                                    Products Received
                                </h3>
                                <p class="mt-1 text-[11px] text-[#a3adb7]">
                                    Add the products and quantities received.
                                </p>
                            </div>

                            <button
                                type="button"
                                x-on:click="addRow()"
                                class="rounded-lg border border-[#dce5f2] bg-[#f4f7fc] px-3 py-2 text-xs font-semibold text-[#7898cc] transition hover:bg-[#eaf0fa]"
                            >
                                ＋ Add Product
                            </button>
                        </div>

                        <div class="space-y-3">

                            <template x-for="(row, index) in rows" :key="row.key">
                                <div class="rounded-xl border border-[#edf0f2] bg-[#fcfcfd] p-4">

                                    <div class="mb-3 flex items-center justify-between">
                                        <span class="text-[11px] font-semibold text-[#75808c]">
                                            PRODUCT <span x-text="index + 1"></span>
                                        </span>

                                        <button
                                            type="button"
                                            x-show="rows.length > 1"
                                            x-on:click="removeRow(index)"
                                            class="text-xs font-medium text-[#d98b86] hover:text-red-600"
                                        >
                                            Remove
                                        </button>
                                    </div>

                                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">

                                        <div class="sm:col-span-3">
                                            <label class="mb-2 block text-[11px] font-semibold text-[#929eaa]">
                                                Product <span class="text-red-400">*</span>
                                            </label>

                                            <select
                                                x-model="row.product_id"
                                                :name="`items[${index}][product_id]`"
                                                required
                                                class="w-full rounded-lg border border-[#e8ecf0] bg-white px-3 py-2.5 text-xs text-[#536171] outline-none focus:border-[#a8bddf] focus:ring-2 focus:ring-[#edf3fc]"
                                            >
                                                <option value="">Select a product</option>

                                                <template x-for="product in products" :key="product.id">
                                                    <option
                                                        :value="product.id"
                                                        x-text="`${product.name} — Current stock: ${product.stock} ${product.unit}`"
                                                    ></option>
                                                </template>
                                            </select>
                                        </div>

                                        <div>
                                            <label class="mb-2 block text-[11px] font-semibold text-[#929eaa]">
                                                Quantity Received <span class="text-red-400">*</span>
                                            </label>

                                            <input
                                                type="number"
                                                min="0.001"
                                                step="0.001"
                                                x-model.number="row.quantity"
                                                :name="`items[${index}][quantity]`"
                                                required
                                                placeholder="0"
                                                class="w-full rounded-lg border border-[#e8ecf0] bg-white px-3 py-2.5 text-xs text-[#536171] outline-none focus:border-[#a8bddf] focus:ring-2 focus:ring-[#edf3fc]"
                                            >
                                        </div>

                                        <div>
                                            <label class="mb-2 block text-[11px] font-semibold text-[#929eaa]">
                                                Unit Cost (₱) <span class="text-red-400">*</span>
                                            </label>

                                            <input
                                                type="number"
                                                min="0"
                                                step="0.01"
                                                x-model.number="row.unit_cost"
                                                :name="`items[${index}][unit_cost]`"
                                                required
                                                placeholder="0.00"
                                                class="w-full rounded-lg border border-[#e8ecf0] bg-white px-3 py-2.5 text-xs text-[#536171] outline-none focus:border-[#a8bddf] focus:ring-2 focus:ring-[#edf3fc]"
                                            >
                                        </div>

                                        <div>
                                            <label class="mb-2 block text-[11px] font-semibold text-[#929eaa]">
                                                Line Total
                                            </label>

                                            <div class="rounded-lg border border-[#edf0f2] bg-[#f3f6fa] px-3 py-2.5 text-xs font-semibold text-[#536171]">
                                                ₱<span x-text="formatAmount(lineTotal(row))"></span>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </template>

                        </div>

                        @error('items')
                            <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                        @enderror

                        @foreach($errors->get('items.*') as $messages)
                            @foreach($messages as $message)
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @endforeach
                        @endforeach
                    </div>

                    {{-- Notes --}}
                    <div>
                        <label class="mb-2 block text-xs font-semibold text-[#75808c]">
                            Notes / Remarks
                        </label>

                        <textarea
                            name="notes"
                            rows="3"
                            placeholder="Add additional information about this stock entry..."
                            class="w-full resize-none rounded-xl border border-[#e8ecf0] bg-[#fbfcfd] px-3 py-3 text-xs text-[#536171] outline-none placeholder:text-[#b0b8c1] focus:border-[#a8bddf] focus:ring-2 focus:ring-[#edf3fc]"
                        >{{ old('notes') }}</textarea>

                        @error('notes')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Total --}}
                    <div class="rounded-xl border border-[#e8edf4] bg-[#f6f8fc] p-5">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs font-medium text-[#929eaa]">
                                    Total Stock Entry Amount
                                </p>
                                <p class="mt-1 text-[10px] text-[#aab2bb]">
                                    Calculated from all product quantities and unit costs.
                                </p>
                            </div>

                            <h2 class="text-xl font-bold text-[#6686b8]">
                                ₱<span x-text="formatAmount(grandTotal())"></span>
                            </h2>
                        </div>
                    </div>

                </div>

                {{-- Modal Footer --}}
                <div class="flex flex-col-reverse justify-end gap-2 border-t border-[#edf0f2] bg-[#fcfcfd] px-6 py-4 sm:flex-row">

                    <button
                        type="button"
                        x-on:click="showModal = false"
                        class="rounded-xl border border-[#e8ecf0] px-5 py-2.5 text-xs font-semibold text-[#75808c] transition hover:bg-[#f1f3f5]"
                    >
                        Cancel
                    </button>

                    <button
                        type="submit"
                        class="rounded-xl bg-[#7898cc] px-6 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-[#6686b8]"
                    >
                        Save Stock Entry
                    </button>

                </div>

            </form>
        </div>
    </div>

</div>

<script>
    function stockEntryPage(products) {
        return {
            products: products,
            showModal: {{ $errors->any() ? 'true' : 'false' }},
            nextKey: 1,

            rows: [
                {
                    key: 0,
                    product_id: '',
                    quantity: 1,
                    unit_cost: 0
                }
            ],

            addRow() {
                this.rows.push({
                    key: this.nextKey++,
                    product_id: '',
                    quantity: 1,
                    unit_cost: 0
                });
            },

            removeRow(index) {
                if (this.rows.length > 1) {
                    this.rows.splice(index, 1);
                }
            },

            lineTotal(row) {
                const quantity = Number(row.quantity) || 0;
                const cost = Number(row.unit_cost) || 0;

                return quantity * cost;
            },

            grandTotal() {
                return this.rows.reduce((total, row) => {
                    return total + this.lineTotal(row);
                }, 0);
            },

            formatAmount(amount) {
                return Number(amount).toLocaleString('en-PH', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            }
        };
    }
</script>

@endsection