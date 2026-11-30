
@extends('layouts.admin')

@section('title', 'Sales')
@section('page_title', 'Sales')
@section('page_description', 'View and manage your recent and previous transactions.')

@section('content')

<div class="min-h-screen w-full min-w-0 bg-[#f8f9fa] px-5 py-7 sm:px-8 lg:px-10">

    {{-- Summary Cards --}}
    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

        <div class="rounded-2xl border border-[#edf0f2] bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-[#80868b]">Today's Sales</p>
                <span class="rounded-xl bg-[#edf3fc] p-2 text-[#7898cc]">
                    <i data-lucide="wallet" class="h-5 w-5"></i>
                </span>
            </div>
            <h2 class="mt-3 text-2xl font-semibold text-[#3c4043]">
                ₱{{ number_format($todayTotal, 2) }}
            </h2>
            <p class="mt-1 text-xs text-[#9aa0a6]">Completed transactions today</p>
        </div>

        <div class="rounded-2xl border border-[#edf0f2] bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-[#80868b]">Transactions Today</p>
                <span class="rounded-xl bg-[#eef6f0] p-2 text-[#71977b]">
                    <i data-lucide="receipt" class="h-5 w-5"></i>
                </span>
            </div>
            <h2 class="mt-3 text-2xl font-semibold text-[#3c4043]">
                {{ number_format($todayCount) }}
            </h2>
            <p class="mt-1 text-xs text-[#9aa0a6]">Completed sales</p>
        </div>

        <div class="rounded-2xl border border-[#edf0f2] bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-[#80868b]">All Transactions</p>
                <span class="rounded-xl bg-[#f3effb] p-2 text-[#9279bb]">
                    <i data-lucide="chart-no-axes-combined" class="h-5 w-5"></i>
                </span>
            </div>
            <h2 class="mt-3 text-2xl font-semibold text-[#3c4043]">
                {{ number_format($totalTransactions) }}
            </h2>
            <p class="mt-1 text-xs text-[#9aa0a6]">All recorded transactions</p>
        </div>

    </div>

    {{-- Sales Transactions --}}
    <div class="w-full min-w-0 overflow-hidden rounded-2xl border border-[#edf0f2] bg-white shadow-sm">

        {{-- Header --}}
        <div class="flex flex-col gap-3 border-b border-[#f0f2f4] p-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-sm font-semibold text-[#3c4043]">Sales Transactions</h2>
                <p class="mt-1 text-xs text-[#9aa0a6]">
                    Recent, current, and past sales records
                </p>
            </div>

            <a href="{{ route('pos.index') }}"
                class="inline-flex items-center justify-center gap-2 rounded-full bg-[#6686b8] px-5 py-2.5 text-sm font-medium text-white transition hover:bg-[#5879ad]">
                <i data-lucide="plus" class="h-4 w-4"></i>
                New Sale
            </a>
        </div>

        {{-- Filters --}}
        <form method="GET" action="{{ route('sales.index') }}"
            class="grid grid-cols-1 gap-3 border-b border-[#f0f2f4] bg-[#fafbfc] p-5 sm:grid-cols-2 xl:grid-cols-6">

            <div class="sm:col-span-2">
                <label class="mb-1.5 block text-xs font-medium text-[#80868b]">Search</label>
                <div class="relative">
                    <i data-lucide="search" class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#9aa0a6]"></i>
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Receipt, customer, product..."
                        class="h-10 w-full rounded-full border border-[#e8eaed] bg-white pl-9 pr-4 text-sm text-[#3c4043] outline-none placeholder:text-[#aab0b6] focus:border-[#9bb5dc] focus:ring-2 focus:ring-[#edf3fc]"
                    >
                </div>
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-medium text-[#80868b]">From</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}"
                    class="h-10 w-full rounded-lg border border-[#e8eaed] bg-white px-3 text-sm text-[#5f6368] outline-none focus:border-[#9bb5dc]">
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-medium text-[#80868b]">To</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}"
                    class="h-10 w-full rounded-lg border border-[#e8eaed] bg-white px-3 text-sm text-[#5f6368] outline-none focus:border-[#9bb5dc]">
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-medium text-[#80868b]">Payment</label>
                <select name="payment_method"
                    class="h-10 w-full rounded-lg border border-[#e8eaed] bg-white px-3 text-sm text-[#5f6368] outline-none focus:border-[#9bb5dc]">
                    <option value="">All methods</option>
                    @foreach(['cash', 'gcash', 'card', 'other'] as $method)
                        <option value="{{ $method }}" @selected(request('payment_method') === $method)>
                            {{ strtoupper($method) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-medium text-[#80868b]">Status</label>
                <select name="status"
                    class="h-10 w-full rounded-lg border border-[#e8eaed] bg-white px-3 text-sm text-[#5f6368] outline-none focus:border-[#9bb5dc]">
                    <option value="">All statuses</option>
                    <option value="completed" @selected(request('status') === 'completed')>Completed</option>
                    <option value="voided" @selected(request('status') === 'voided')>Voided</option>
                </select>
            </div>

            <div class="flex items-end gap-2 sm:col-span-2 xl:col-span-6">
                <button type="submit"
                    class="rounded-full bg-[#6686b8] px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-[#5879ad]">
                    Apply Filters
                </button>

                <a href="{{ route('sales.index') }}"
                    class="rounded-full border border-[#e8eaed] bg-white px-5 py-2.5 text-xs font-medium text-[#5f6368] transition hover:bg-[#f8f9fa]">
                    Reset
                </a>
            </div>
        </form>

        {{-- Transactions Table --}}
        <div class="w-full overflow-x-auto">
            <table class="w-full min-w-[950px] text-left text-sm">
                <thead class="bg-[#fafbfc] text-[10px] uppercase tracking-wider text-[#9aa0a6]">
                    <tr>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">Receipt No.</th>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">Date & Time</th>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">Customer</th>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">Items</th>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">Cashier</th>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">Payment</th>
                        <th class="whitespace-nowrap px-5 py-4 text-right font-semibold">Total</th>
                        <th class="whitespace-nowrap px-5 py-4 text-center font-semibold">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#f1f3f4]">
                    @forelse($sales as $sale)
                        <tr class="transition hover:bg-[#fafbfc]">

                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="font-semibold text-[#6686b8]">
                                    {{ $sale->receipt_no }}
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <p class="font-medium text-[#5f6368]">
                                    {{ $sale->created_at?->format('M d, Y') }}
                                </p>
                                <p class="mt-0.5 text-xs text-[#9aa0a6]">
                                    {{ $sale->created_at?->format('h:i A') }}
                                </p>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-[#5f6368]">
                                {{ $sale->customer?->customer_name ?? 'Walk-in Customer' }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <p class="font-medium text-[#5f6368]">
                                    {{ $sale->items->sum('quantity') }}
                                </p>
                                <p class="text-xs text-[#9aa0a6]">
                                    {{ $sale->items->count() }} product(s)
                                </p>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-[#5f6368]">
                                {{ $sale->cashier?->name ?? 'Unknown' }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="rounded-full bg-[#f1f3f4] px-3 py-1 text-[10px] font-semibold uppercase text-[#5f6368]">
                                    {{ $sale->payment_method }}
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-right font-semibold text-[#3c4043]">
                                ₱{{ number_format($sale->total_amount, 2) }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-center">
                                @if($sale->status === 'completed')
                                    <span class="rounded-full bg-[#eef6f0] px-3 py-1 text-[10px] font-semibold text-[#71977b]">
                                        Completed
                                    </span>
                                @else
                                    <span class="rounded-full bg-[#fff1f0] px-3 py-1 text-[10px] font-semibold text-[#c47e79]">
                                        Voided
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-16 text-center">
                                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-[#f1f3f4] text-[#9aa0a6]">
                                    <i data-lucide="receipt-text" class="h-6 w-6"></i>
                                </div>
                                <h4 class="mt-3 text-sm font-semibold text-[#5f6368]">No sales found</h4>
                                <p class="mt-1 text-xs text-[#9aa0a6]">
                                    Your transactions will appear here after completing a sale.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($sales->hasPages() || $sales->total() > 0)
            <div class="flex flex-col gap-3 border-t border-[#f0f2f4] px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-xs text-[#80868b]">
                    Showing {{ $sales->firstItem() ?? 0 }}–{{ $sales->lastItem() ?? 0 }}
                    of {{ $sales->total() }} transactions
                </p>

                <div class="overflow-x-auto">
                    {{ $sales->links() }}
                </div>
            </div>
        @endif

    </div>
</div>

@endsection
