
@extends('layouts.admin')

@section('title', 'QA Stocks')
@section('page_title', 'QA Stocks')
@section('page_description', 'Track damaged, defective, wet, and expired inventory.')

@section('content')
<div
    class="min-w-0 w-full px-5 py-8 sm:px-8 lg:px-10"
    x-data="{
        showModal: false,
        availableStock: null,

        updateStock(event) {
            const option = event.target.options[event.target.selectedIndex];

            this.availableStock = option.value
                ? Number(option.dataset.stock || 0)
                : null;
        },

        closeModal() {
            this.showModal = false;
        }
    }"
    @keydown.escape.window="closeModal()"
>
    {{-- Header actions --}}
    <div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-xl font-semibold tracking-tight text-[#202124]">
                Quality Assurance Stocks
            </h2>
            <p class="mt-1 text-sm text-[#5f6368]">
                Monitor and record inventory removed due to quality issues.
            </p>
        </div>

        <button
            type="button"
            @click="showModal = true"
            class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#1a73e8] px-4 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-[#1765cc] focus:outline-none focus:ring-4 focus:ring-blue-100"
        >
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M12 5v14M5 12h14" stroke-linecap="round"/>
            </svg>
            Record QA Stock
        </button>
    </div>

    {{-- Summary cards --}}
    <div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div class="rounded-xl border border-[#dadce0] bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-[#5f6368]">Total QA Records</p>
                    <h3 class="mt-2 text-3xl font-semibold tracking-tight text-[#202124]">
                        {{ number_format($totalRecords) }}
                    </h3>
                </div>

                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#fef7e0] text-[#b06000]">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M12 3 3 20h18L12 3Z" stroke-linejoin="round"/>
                        <path d="M12 9v4m0 3h.01" stroke-linecap="round"/>
                    </svg>
                </div>
            </div>
            <p class="mt-3 text-xs text-[#80868b]">Recorded quality assurance entries</p>
        </div>

        <div class="rounded-xl border border-[#dadce0] bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-[#5f6368]">Total Deducted Stocks</p>
                    <h3 class="mt-2 text-3xl font-semibold tracking-tight text-[#202124]">
                        {{ number_format($totalDamaged) }}
                    </h3>
                </div>

                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#fce8e6] text-[#d93025]">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M4 7h16M6 7l1 13h10l1-13M9 7V4h6v3" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M10 11v5m4-5v5" stroke-linecap="round"/>
                    </svg>
                </div>
            </div>
            <p class="mt-3 text-xs text-[#80868b]">Units removed from available inventory</p>
        </div>
    </div>

    {{-- QA Stock History --}}
    <div class="overflow-hidden rounded-xl border border-[#dadce0] bg-white shadow-sm">
        <div class="flex flex-col gap-2 border-b border-[#dadce0] px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h3 class="text-base font-semibold text-[#202124]">QA Stock History</h3>
                <p class="mt-1 text-sm text-[#5f6368]">
                    Review previously recorded inventory deductions.
                </p>
            </div>

            <span class="text-sm text-[#80868b]">
                {{ $qaStocks->total() }} records
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[850px] text-left text-sm">
                <thead class="bg-[#f8f9fa] text-xs font-semibold uppercase tracking-wide text-[#5f6368]">
                    <tr>
                        <th class="px-5 py-3">Product</th>
                        <th class="px-5 py-3">Quantity</th>
                        <th class="px-5 py-3">Reason</th>
                        <th class="px-5 py-3">Remarks</th>
                        <th class="px-5 py-3">Recorded By</th>
                        <th class="px-5 py-3">Date Recorded</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#edf0f2]">
                    @forelse ($qaStocks as $qaStock)
                        <tr class="transition hover:bg-[#f8f9fa]">
                            <td class="px-5 py-4">
                                <span class="font-medium text-[#202124]">
                                    {{ $qaStock->product->name ?? 'Deleted Product' }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-md bg-[#fce8e6] px-2.5 py-1 text-xs font-semibold text-[#c5221f]">
                                    -{{ number_format($qaStock->quantity) }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-md bg-[#fef7e0] px-2.5 py-1 text-xs font-medium text-[#8a5300]">
                                    {{ $qaStock->reason }}
                                </span>
                            </td>

                            <td class="max-w-[220px] px-5 py-4 text-[#5f6368]">
                                <span class="block truncate">
                                    {{ $qaStock->remarks ?: '—' }}
                                </span>
                            </td>

                            <td class="px-5 py-4 text-[#5f6368]">
                                {{ $qaStock->recorder->name ?? 'System' }}
                            </td>

                            <td class="px-5 py-4 text-[#5f6368]">
                                {{ $qaStock->created_at->format('M d, Y h:i A') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-14 text-center">
                                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-[#f1f3f4] text-[#80868b]">
                                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                        <path d="M12 3 3 20h18L12 3Z" stroke-linejoin="round"/>
                                        <path d="M12 9v4m0 3h.01" stroke-linecap="round"/>
                                    </svg>
                                </div>
                                <p class="mt-3 font-medium text-[#202124]">No QA stock records yet</p>
                                <p class="mt-1 text-sm text-[#80868b]">
                                    Records will appear here once you register a QA stock entry.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($qaStocks->hasPages())
            <div class="border-t border-[#dadce0] px-5 py-4">
                {{ $qaStocks->links() }}
            </div>
        @endif
    </div>

    {{-- Record QA Stock Modal --}}
    <div
        x-cloak
        x-show="showModal"
        x-transition.opacity
        class="fixed inset-0 z-[100] flex items-center justify-center overflow-y-auto bg-black/40 p-4"
        @click.self="closeModal()"
    >
        <div
            x-show="showModal"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="translate-y-3 scale-95 opacity-0"
            x-transition:enter-end="translate-y-0 scale-100 opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="translate-y-0 scale-100 opacity-100"
            x-transition:leave-end="translate-y-3 scale-95 opacity-0"
            class="my-auto w-full max-w-xl overflow-hidden rounded-2xl bg-white shadow-2xl"
        >
            {{-- Modal header --}}
            <div class="flex items-start justify-between border-b border-[#dadce0] px-6 py-5">
                <div>
                    <h3 class="text-lg font-semibold text-[#202124]">
                        Record a QA Stock
                    </h3>
                    <p class="mt-1 text-sm text-[#5f6368]">
                        Record inventory that is damaged, wet, defective, or expired.
                    </p>
                </div>

                <button
                    type="button"
                    @click="closeModal()"
                    class="rounded-lg p-2 text-[#5f6368] transition hover:bg-[#f1f3f4] hover:text-[#202124]"
                    aria-label="Close dialog"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="m18 6-12 12M6 6l12 12" stroke-linecap="round"/>
                    </svg>
                </button>
            </div>

            {{-- Modal form --}}
            <form method="POST" action="{{ route('qa-stocks.store') }}">
                @csrf

                <div class="space-y-5 px-6 py-6">
                    <div>
                        <label for="product_id" class="mb-2 block text-sm font-medium text-[#202124]">
                            Product <span class="text-[#d93025]">*</span>
                        </label>

                        <select
                            id="product_id"
                            name="product_id"
                            required
                            @change="updateStock($event)"
                            class="w-full rounded-lg border border-[#dadce0] bg-white px-3 py-2.5 text-sm text-[#202124] outline-none transition focus:border-[#1a73e8] focus:ring-2 focus:ring-blue-100"
                        >
                            <option value="">Select a product</option>
                            @foreach ($products as $product)
                                <option
                                    value="{{ $product->id }}"
                                    data-stock="{{ $product->stock_quantity }}"
                                    {{ old('product_id') == $product->id ? 'selected' : '' }}
                                >
                                    {{ $product->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('product_id')
                            <p class="mt-1.5 text-xs text-[#d93025]">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Available stock display --}}
                    <div class="rounded-lg border border-[#e8eaed] bg-[#f8f9fa] px-4 py-3">
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-sm text-[#5f6368]">Available Stock</span>
                            <span
                                class="text-sm font-semibold text-[#188038]"
                                x-text="availableStock !== null ? availableStock.toLocaleString() + ' units' : 'Select a product first'"
                            ></span>
                        </div>
                    </div>

                    <div>
                        <label for="quantity" class="mb-2 block text-sm font-medium text-[#202124]">
                            Damaged Quantity <span class="text-[#d93025]">*</span>
                        </label>

                        <input
                            id="quantity"
                            type="number"
                            name="quantity"
                            min="1"
                            step="1"
                            value="{{ old('quantity') }}"
                            required
                            placeholder="Enter quantity to deduct"
                            class="w-full rounded-lg border border-[#dadce0] bg-white px-3 py-2.5 text-sm text-[#202124] outline-none transition placeholder:text-[#9aa0a6] focus:border-[#1a73e8] focus:ring-2 focus:ring-blue-100"
                        >

                        @error('quantity')
                            <p class="mt-1.5 text-xs text-[#d93025]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="reason" class="mb-2 block text-sm font-medium text-[#202124]">
                            Reason <span class="text-[#d93025]">*</span>
                        </label>

                        <select
                            id="reason"
                            name="reason"
                            required
                            class="w-full rounded-lg border border-[#dadce0] bg-white px-3 py-2.5 text-sm text-[#202124] outline-none transition focus:border-[#1a73e8] focus:ring-2 focus:ring-blue-100"
                        >
                            <option value="">Select a reason</option>
                            @foreach (['Damaged', 'Wet', 'Defective', 'Expired', 'Other'] as $reason)
                                <option value="{{ $reason }}" {{ old('reason') === $reason ? 'selected' : '' }}>
                                    {{ $reason }}
                                </option>
                            @endforeach
                        </select>

                        @error('reason')
                            <p class="mt-1.5 text-xs text-[#d93025]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="remarks" class="mb-2 block text-sm font-medium text-[#202124]">
                            Remarks <span class="font-normal text-[#80868b]">(Optional)</span>
                        </label>

                        <textarea
                            id="remarks"
                            name="remarks"
                            rows="3"
                            maxlength="1000"
                            placeholder="Add additional details about this QA stock entry..."
                            class="w-full resize-none rounded-lg border border-[#dadce0] bg-white px-3 py-2.5 text-sm text-[#202124] outline-none transition placeholder:text-[#9aa0a6] focus:border-[#1a73e8] focus:ring-2 focus:ring-blue-100"
                        >{{ old('remarks') }}</textarea>

                        @error('remarks')
                            <p class="mt-1.5 text-xs text-[#d93025]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-start gap-2 rounded-lg border border-[#fce8e6] bg-[#fef7f6] p-3">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#d93025]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <path d="M12 8v4m0 4h.01" stroke-linecap="round"/>
                        </svg>
                        <p class="text-xs leading-5 text-[#5f6368]">
                            Recording this entry will automatically deduct the specified quantity from the product's available stock.
                        </p>
                    </div>
                </div>

                {{-- Modal footer --}}
                <div class="flex flex-col-reverse gap-3 border-t border-[#dadce0] bg-[#f8f9fa] px-6 py-4 sm:flex-row sm:justify-end">
                    <button
                        type="button"
                        @click="closeModal()"
                        class="rounded-lg border border-[#dadce0] bg-white px-4 py-2.5 text-sm font-medium text-[#3c4043] transition hover:bg-[#f1f3f4]"
                    >
                        Cancel
                    </button>

                    <button
                        type="submit"
                        class="rounded-lg bg-[#1a73e8] px-5 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-[#1765cc] focus:outline-none focus:ring-4 focus:ring-blue-100"
                    >
                        Save QA Record
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Keep the modal hidden until Alpine initializes --}}
<style>
    [x-cloak] {
        display: none !important;
    }
</style>

{{-- Reopen modal when validation fails --}}
@if ($errors->any())
    <script>
        document.addEventListener('alpine:init', () => {
            // Modal state is initialized by the page's Alpine component.
        });

        document.addEventListener('DOMContentLoaded', () => {
            const page = document.querySelector('[x-data]');
            if (page && page.__x) {
                page.__x.$data.showModal = true;
            }
        });
    </script>
@endif
@endsection
