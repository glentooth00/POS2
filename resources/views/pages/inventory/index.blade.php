
@extends('layouts.admin')

@section('title', 'Stock Inventory')
@section('page_title', 'Stock Inventory')
@section('page_description', 'Monitor product quantities and critical stock levels')

@section('content')

<div class="min-h-screen min-w-0 w-full bg-[#f8f9fa] px-5 py-8 sm:px-8 lg:px-10">


{{-- Page Header --}}
<div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h1 class="text-2xl font-semibold tracking-tight text-[#202124]">
            Stock Inventory
        </h1>
        <p class="mt-1 text-sm text-[#80868b]">
            Monitor product quantities and identify stocks that need replenishment.
        </p>
    </div>

    {{-- Export Dropdown --}}
    <div
        class="relative"
        x-data="{ showExportMenu: false }"
        @click.outside="showExportMenu = false"
    >
        <button
            type="button"
            @click="showExportMenu = !showExportMenu"
            class="inline-flex items-center gap-2 rounded-xl border border-[#dadce0] bg-white px-4 py-2.5 text-sm font-semibold text-[#3c4043] shadow-sm transition hover:bg-[#f8f9fa]"
        >
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M12 3v12m0 0 4-4m-4 4-4-4M5 17v3h14v-3"/>
            </svg>

            Export

            <svg class="h-4 w-4 transition-transform"
                :class="{ 'rotate-180': showExportMenu }"
                fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="m6 9 6 6 6-6"/>
            </svg>
        </button>

        <div
            x-cloak
            x-show="showExportMenu"
            x-transition
            class="absolute right-0 z-50 mt-2 w-52 overflow-hidden rounded-xl border border-[#e8eaed] bg-white py-1 shadow-lg"
        >
            <a
                href="{{ route('inventory.export.excel', request()->query()) }}"
                class="flex items-center gap-3 px-4 py-3 text-sm text-[#3c4043] transition hover:bg-[#f8f9fa]"
            >
                <svg class="h-5 w-5 text-[#188038]" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M4 4h11l5 5v11H4z"/>
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15 4v5h5M8 12l4 5m0-5-4 5"/>
                </svg>
                <span>
                    <span class="block font-medium">Export to Excel</span>
                    <span class="text-xs text-[#80868b]">.xlsx spreadsheet</span>
                </span>
            </a>

            <div class="border-t border-[#f1f3f4]"></div>

            <a
                href="{{ route('inventory.export.pdf', request()->query()) }}"
                class="flex items-center gap-3 px-4 py-3 text-sm text-[#3c4043] transition hover:bg-[#f8f9fa]"
            >
                <svg class="h-5 w-5 text-[#d93025]" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M6 3h9l5 5v13H6z"/>
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15 3v5h5M9 13h6m-6 3h6"/>
                </svg>
                <span>
                    <span class="block font-medium">Export to PDF</span>
                    <span class="text-xs text-[#80868b]">.pdf document</span>
                </span>
            </a>
        </div>
    </div>
</div>


    {{-- Summary Cards --}}
    <div class="mb-7 grid grid-cols-1 gap-4 sm:grid-cols-2">

        {{-- Total Products --}}
        <div class="rounded-2xl border border-[#e8eaed] bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-[#80868b]">
                        Total Products
                    </p>
                    <h2 class="mt-2 text-3xl font-semibold text-[#202124]">
                        {{ number_format($totalProducts) }}
                    </h2>
                    <p class="mt-1 text-xs text-[#80868b]">
                        Products in inventory
                    </p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#e8f0fe] text-[#1a73e8]">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.7">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 7.5 12 3l9 4.5M3 7.5v9L12 21m-9-13.5 9 4.5m9-4.5v9L12 21m0-9v9m0-9 9-4.5M7.5 5.25l9 4.5"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Critical Products --}}
        <div class="rounded-2xl border border-[#e8eaed] bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-[#80868b]">
                        Critical Products
                    </p>
                    <h2 class="mt-2 text-3xl font-semibold text-[#d93025]">
                        {{ number_format($criticalProducts) }}
                    </h2>
                    <p class="mt-1 text-xs text-[#80868b]">
                        Below {{ $criticalLevel }} units
                    </p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#fce8e6] text-[#d93025]">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.7">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 9v4m0 4h.01M10.3 3.9 2.8 17a2 2 0 0 0 1.7 3h15a2 2 0 0 0 1.7-3l-7.5-13.1a2 2 0 0 0-3.4 0Z"/>
                    </svg>
                </div>
            </div>
        </div>

    </div>

    {{-- Inventory Table --}}
    <div class="overflow-hidden rounded-2xl border border-[#e8eaed] bg-white shadow-sm">

        {{-- Table Header --}}
        <div class="border-b border-[#e8eaed] px-5 py-5 sm:px-6">

            <div class="mb-5">
                <h2 class="text-base font-semibold text-[#202124]">
                    Product Inventory
                </h2>
                <p class="mt-1 text-xs text-[#80868b]">
                    Search and filter products by description, category, and stock level.
                </p>
            </div>

            {{-- Inventory Filters --}}
            <form
                action="{{ route('inventory.index') }}"
                method="GET"
                x-data="{ categoryEnabled: @js($categoryFilter) }"
                class="space-y-4"
            >

                {{-- Search and Actions --}}
                <div class="grid grid-cols-1 gap-3 lg:grid-cols-[minmax(220px,1fr)_auto]">

                    {{-- Description Search --}}
                    <div class="relative">
                        <svg
                            class="absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[#80868b]"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="1.8"
                        >
                            <circle cx="11" cy="11" r="7"/>
                            <path stroke-linecap="round" d="m16 16 4 4"/>
                        </svg>

                        <input
                            type="text"
                            name="description"
                            value="{{ request('description') }}"
                            placeholder="Search product description..."
                            class="w-full rounded-xl border border-[#dadce0] bg-white py-2.5 pl-10 pr-4 text-sm text-[#202124] outline-none transition placeholder:text-[#9aa0a6] focus:border-[#1a73e8] focus:ring-2 focus:ring-[#1a73e8]/10"
                        >
                    </div>

                    {{-- Apply Filter --}}
                    <div class="flex gap-2">
                        <button
                            type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#1a73e8] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#1765cc]"
                        >
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 4h18l-7 8v6l-4 2v-8L3 4Z"/>
                            </svg>
                            Apply Filter
                        </button>

                        <a
                            href="{{ route('inventory.index') }}"
                            class="inline-flex items-center justify-center rounded-xl border border-[#dadce0] bg-white px-4 py-2.5 text-sm font-medium text-[#5f6368] transition hover:bg-[#f8f9fa]"
                        >
                            Reset
                        </a>
                    </div>

                </div>

                {{-- Checkbox Filters --}}
                <div class="flex flex-wrap items-center gap-3">

                    {{-- Category Checkbox --}}
                    <label class="flex cursor-pointer items-center gap-2.5 rounded-xl border border-[#dadce0] px-3.5 py-2.5 transition hover:bg-[#f8fafd]">
                        <input
                            type="checkbox"
                            name="category_filter"
                            value="1"
                            x-model="categoryEnabled"
                            @checked($categoryFilter)
                            class="h-4 w-4 rounded border-[#dadce0] text-[#1a73e8] focus:ring-[#1a73e8]"
                        >

                        <span class="text-sm font-medium text-[#3c4043]">
                            Category
                        </span>
                    </label>

                    {{-- Category Dropdown --}}
                    <div
                        x-show="categoryEnabled"
                        x-transition
                        class="min-w-[190px]"
                    >
                        <select
                            name="category_id"
                            :disabled="!categoryEnabled"
                            class="w-full rounded-xl border border-[#dadce0] bg-white px-3.5 py-2.5 text-sm text-[#3c4043] outline-none transition focus:border-[#1a73e8] focus:ring-2 focus:ring-[#1a73e8]/10"
                        >
                            <option value="">All Categories</option>

                            @foreach ($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    @selected((string) request('category_id') === (string) $category->id)
                                >
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Critical Stocks Checkbox --}}
                    <label class="flex cursor-pointer items-center gap-2.5 rounded-xl border border-[#fce8e6] px-3.5 py-2.5 transition hover:bg-[#fef7f6]">
                        <input
                            type="checkbox"
                            name="critical"
                            value="1"
                            @checked($criticalOnly)
                            class="h-4 w-4 rounded border-[#dadce0] text-[#d93025] focus:ring-[#d93025]"
                        >

                        <span class="text-sm font-medium text-[#d93025]">
                            Critical Stocks
                        </span>
                    </label>

                    {{-- Custom Critical Stock Level --}}
                    <div class="flex items-center gap-2 rounded-xl border border-[#dadce0] px-3 py-2">
                        <label for="critical_level" class="text-sm text-[#5f6368] whitespace-nowrap">
                            Critical level:
                        </label>

                        <input
                            type="number"
                            id="critical_level"
                            name="critical_level"
                            min="0"
                            value="{{ $criticalLevel }}"
                            class="w-20 rounded-lg border border-[#dadce0] bg-white px-2 py-1.5 text-center text-sm font-semibold text-[#202124] outline-none focus:border-[#1a73e8] focus:ring-2 focus:ring-[#1a73e8]/10"
                        >

                        <span class="text-xs text-[#80868b]">
                            units
                        </span>
                    </div>

                </div>

            </form>

        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] text-left">

                <thead class="bg-[#f8f9fa]">
                    <tr class="border-b border-[#e8eaed]">
                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wide text-[#80868b]">
                            Product
                        </th>

                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wide text-[#80868b]">
                            Category
                        </th>

                        <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-wide text-[#80868b]">
                            Current Stock
                        </th>

                        <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-wide text-[#80868b]">
                            Minimum Stock
                        </th>

                        <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-wide text-[#80868b]">
                            Stock Status
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#f1f3f4]">

                    @forelse ($products as $product)

                        @php
                            $isCritical = $product->stock_quantity < $criticalLevel;
                        @endphp

                        <tr class="transition hover:bg-[#f8fafd]">

                            {{-- Product --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">

                                    @if ($product->photo)
                                        <img
                                            src="{{ asset('storage/' . $product->photo) }}"
                                            alt="{{ $product->name }}"
                                            class="h-11 w-11 rounded-xl border border-[#e8eaed] object-cover"
                                        >
                                    @else
                                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#f1f3f4] text-[#80868b]">
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="1.7">
                                                <rect x="3" y="3" width="18" height="18" rx="3"/>
                                                <circle cx="8.5" cy="8.5" r="1.5"/>
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="m21 15-5-5L5 21"/>
                                            </svg>
                                        </div>
                                    @endif

                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold text-[#202124]">
                                            {{ $product->name }}
                                        </p>

                                        <p class="mt-0.5 max-w-[260px] truncate text-xs text-[#80868b]">
                                            {{ $product->description ?: 'No description' }}
                                        </p>
                                    </div>

                                </div>
                            </td>

                            {{-- Category --}}
                            <td class="px-6 py-4">
                                <span class="rounded-lg bg-[#f1f3f4] px-3 py-1.5 text-xs font-medium text-[#5f6368]">
                                    {{ $product->description ?: 'No description' }}
                                </span>
                            </td>

                            {{-- Current Stock --}}
                            <td class="px-6 py-4 text-center">
                                <span class="text-sm font-semibold tabular-nums {{ $isCritical ? 'text-[#d93025]' : 'text-[#202124]' }}">
                                    {{ number_format($product->stock_quantity) }}
                                </span>
                                <span class="text-xs text-[#80868b]">
                                    {{ $product->unit }}
                                </span>
                            </td>

                            {{-- Minimum Stock --}}
                            <td class="px-6 py-4 text-center">
                                <span class="text-sm font-medium text-[#5f6368]">
                                    {{ number_format($criticalLevel) }}
                                </span>
                                <span class="text-xs text-[#80868b]">
                                    {{ $product->unit }}
                                </span>
                            </td>

                            {{-- Stock Status --}}
                            <td class="px-6 py-4 text-center">
                                @if ($isCritical)
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-[#fce8e6] px-3 py-1.5 text-xs font-semibold text-[#d93025]">
                                        <span class="h-1.5 w-1.5 rounded-full bg-[#d93025]"></span>
                                        Critical
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-[#e6f4ea] px-3 py-1.5 text-xs font-semibold text-[#188038]">
                                        <span class="h-1.5 w-1.5 rounded-full bg-[#188038]"></span>
                                        In Stock
                                    </span>
                                @endif
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center">

                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#f1f3f4] text-[#80868b]">
                                    <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="1.6">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M3 7.5 12 3l9 4.5M3 7.5v9L12 21m-9-13.5 9 4.5m9-4.5v9L12 21m0-9v9"/>
                                    </svg>
                                </div>

                                <h3 class="mt-4 text-sm font-semibold text-[#202124]">
                                    {{ $criticalOnly ? 'No critical stocks found' : 'No products in inventory' }}
                                </h3>

                                <p class="mt-1 text-sm text-[#80868b]">
                                    {{ $criticalOnly
                                        ? 'All products are currently at or above the selected critical stock level.'
                                        : 'No products match your current filters.' }}
                                </p>

                                @if ($criticalOnly || request()->hasAny(['description', 'category_filter', 'category_id']))
                                    <a
                                        href="{{ route('inventory.index') }}"
                                        class="mt-4 inline-block text-sm font-semibold text-[#1a73e8] hover:underline"
                                    >
                                        View all products
                                    </a>
                                @endif

                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($products->hasPages())
            <div class="border-t border-[#e8eaed] px-5 py-4 sm:px-6">
                {{ $products->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
