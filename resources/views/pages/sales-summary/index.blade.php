
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Summary | POS2</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#f8fafd] text-[#202124] antialiased">

<div class="min-h-screen">
    <x-admin.sidebar />

    <div class="min-h-screen lg:pl-[260px]">

        <header class="sticky top-0 z-20 flex h-[76px] items-center justify-between border-b border-[#e8eaed] bg-white/95 px-5 backdrop-blur sm:px-8">
            <div>
                <h2 class="text-[17px] font-bold tracking-tight text-[#202124]">Sales Summary</h2>
                <p class="hidden text-[11px] text-[#80868b] sm:block">Analyze and export your sales performance</p>
            </div>
        </header>

        <main class="mx-auto max-w-[1600px] space-y-6 p-5 sm:p-8">

            <section class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-[#202124]">Sales Summary</h1>
                    <p class="mt-1 text-sm text-[#80868b]">
                        Review your sales performance by week, month, or year.
                    </p>
                </div>
            </section>

            {{-- Filters --}}
            <section class="rounded-2xl border border-[#e8eaed] bg-white p-5 shadow-sm">

                <form method="GET" action="{{ route('sales-summary.index') }}"
                    class="grid grid-cols-1 items-end gap-4 sm:grid-cols-2 xl:grid-cols-4">

                    <div>
                        <label class="mb-2 block text-xs font-semibold text-[#5f6368]">Report Period</label>
                        <select name="period" id="period"
                            onchange="updatePeriodFields()"
                            class="w-full rounded-lg border border-[#dadce0] bg-white px-3 py-2.5 text-sm text-[#202124] outline-none focus:border-[#1a73e8]">
                            <option value="week" @selected($period === 'week')>Weekly</option>
                            <option value="month" @selected($period === 'month')>Monthly</option>
                            <option value="year" @selected($period === 'year')>Yearly</option>
                        </select>
                    </div>

                    <div id="dateField" class="{{ $period === 'week' ? '' : 'hidden' }}">
                        <label class="mb-2 block text-xs font-semibold text-[#5f6368]">Select a Date</label>
                        <input type="date" name="date" value="{{ $selectedDate }}"
                            class="w-full rounded-lg border border-[#dadce0] bg-white px-3 py-2.5 text-sm outline-none focus:border-[#1a73e8]">
                    </div>

                    <div id="monthField" class="{{ $period === 'month' ? '' : 'hidden' }}">
                        <label class="mb-2 block text-xs font-semibold text-[#5f6368]">Select Month</label>
                        <input type="month" name="month" value="{{ $selectedMonth }}"
                            class="w-full rounded-lg border border-[#dadce0] bg-white px-3 py-2.5 text-sm outline-none focus:border-[#1a73e8]">
                    </div>

                    <div id="yearField" class="{{ $period === 'year' ? '' : 'hidden' }}">
                        <label class="mb-2 block text-xs font-semibold text-[#5f6368]">Select Year</label>
                        <input type="number" name="year" min="2000" max="2100"
                            value="{{ $selectedYear }}"
                            class="w-full rounded-lg border border-[#dadce0] bg-white px-3 py-2.5 text-sm outline-none focus:border-[#1a73e8]">
                    </div>

                    <div class="flex gap-2">
                        <button type="submit"
                            class="flex-1 rounded-lg bg-[#1a73e8] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#1765cc]">
                            Generate Report
                        </button>

                        <button type="submit" form="pdfForm"
                            class="flex items-center justify-center gap-2 rounded-lg border border-[#dadce0] bg-white px-4 py-2.5 text-xs font-semibold text-[#1a73e8] transition hover:bg-[#f8fafd]">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0 4-4m-4 4-4-4M4 17v3h16v-3"/>
                            </svg>
                            PDF
                        </button>
                    </div>
                </form>

                <form id="pdfForm" method="GET" action="{{ route('sales-summary.pdf') }}">
                    <input type="hidden" name="period" id="pdfPeriod" value="{{ $period }}">
                    <input type="hidden" name="date" id="pdfDate" value="{{ $selectedDate }}">
                    <input type="hidden" name="month" id="pdfMonth" value="{{ $selectedMonth }}">
                    <input type="hidden" name="year" id="pdfYear" value="{{ $selectedYear }}">
                </form>
            </section>

            {{-- Summary Cards --}}
            <section class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                <div class="rounded-2xl border border-[#e8eaed] bg-white p-5 shadow-sm">
                    <p class="text-xs font-medium text-[#80868b]">Total Sales</p>
                    <h2 class="mt-3 text-2xl font-bold text-[#202124]">
                        ₱{{ number_format($totalSales, 2) }}
                    </h2>
                    <p class="mt-2 text-[10px] text-[#9aa0a6]">{{ $periodTitle }}</p>
                </div>

                <div class="rounded-2xl border border-[#e8eaed] bg-white p-5 shadow-sm">
                    <p class="text-xs font-medium text-[#80868b]">Total Transactions</p>
                    <h2 class="mt-3 text-2xl font-bold text-[#202124]">
                        {{ number_format($totalTransactions) }}
                    </h2>
                    <p class="mt-2 text-[10px] text-[#9aa0a6]">Completed transactions</p>
                </div>

            </section>

            {{-- Sales Bar Graph --}}
            <section class="rounded-2xl border border-[#e8eaed] bg-white p-5 shadow-sm">

                <div class="mb-6">
                    <h3 class="text-sm font-bold text-[#202124]">{{ $periodTitle }}</h3>
                    <p class="mt-1 text-[11px] text-[#80868b]">
                        {{ $startDate->format('F d, Y') }} — {{ $endDate->format('F d, Y') }}
                    </p>
                </div>

                @php
                    $maxSales = max(collect($salesData)->max('total') ?? 0, 1);
                @endphp

                <div class="overflow-x-auto">
                    <div class="flex h-[280px] min-w-max items-end gap-3 border-b border-[#e8eaed] px-2 sm:min-w-0 sm:gap-2">

                        @foreach ($salesData as $item)
                            <div class="flex h-full min-w-[55px] flex-1 flex-col items-center justify-end gap-2">

                                <span class="whitespace-nowrap text-[9px] font-semibold text-[#5f6368]">
                                    {{ $item['total'] > 0 ? '₱' . number_format($item['total'], 0) : '' }}
                                </span>

                                <div class="flex w-full flex-1 items-end justify-center">
                                    <div
                                        class="w-full max-w-[42px] rounded-t-md bg-[#d2e3fc] transition hover:bg-[#4285f4]"
                                        style="height: {{ $item['total'] > 0 ? max(3, ($item['total'] / $maxSales) * 100) : 0 }}%">
                                    </div>
                                </div>

                                <span class="pb-2 text-[10px] text-[#80868b]">
                                    {{ $period === 'year' ? substr($item['label'], 0, 3) : ($period === 'week' ? substr($item['label'], 0, 3) : \Carbon\Carbon::parse($item['label'])->format('d')) }}
                                </span>

                            </div>
                        @endforeach

                    </div>
                </div>

                <p class="mt-3 text-[10px] text-[#9aa0a6]">
                    Each bar represents completed sales for the corresponding period.
                </p>

            </section>


            {{-- Detailed Breakdown --}}
            <section class="overflow-hidden rounded-2xl border border-[#e8eaed] bg-white shadow-sm">

                <div class="border-b border-[#f1f3f4] px-5 py-5">
                    <h3 class="text-sm font-bold text-[#202124]">Sales Breakdown</h3>
                    <p class="mt-1 text-[11px] text-[#80868b]">
                        Sales grouped by {{ $period === 'year' ? 'month' : 'day' }}
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-[#f8fafd]">
                            <tr class="text-[10px] font-semibold uppercase tracking-wide text-[#80868b]">
                                <th class="px-5 py-3">Period</th>
                                <th class="px-5 py-3 text-center">Transactions</th>
                                <th class="px-5 py-3 text-right">Total Sales</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-[#f1f3f4]">
                            @foreach ($salesData as $item)
                                <tr class="transition hover:bg-[#fafbfc]">
                                    <td class="px-5 py-4 text-xs font-medium text-[#202124]">
                                        {{ $item['label'] }}
                                    </td>
                                    <td class="px-5 py-4 text-center text-xs text-[#5f6368]">
                                        {{ number_format($item['transactions']) }}
                                    </td>
                                    <td class="px-5 py-4 text-right text-xs font-semibold text-[#202124]">
                                        ₱{{ number_format($item['total'], 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                        <tfoot class="border-t border-[#e8eaed] bg-[#f8fafd]">
                            <tr>
                                <td class="px-5 py-4 text-xs font-bold text-[#202124]">Grand Total</td>
                                <td class="px-5 py-4 text-center text-xs font-bold text-[#202124]">
                                    {{ number_format($totalTransactions) }}
                                </td>
                                <td class="px-5 py-4 text-right text-xs font-bold text-[#1a73e8]">
                                    ₱{{ number_format($totalSales, 2) }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </section>

            <footer class="flex flex-col justify-between gap-2 border-t border-[#e8eaed] py-5 text-[10px] text-[#9aa0a6] sm:flex-row">
                <p>© {{ now()->year }} POS2. All rights reserved.</p>
                <p>Point of Sale Management System</p>
            </footer>

        </main>
    </div>
</div>

<script>
    function updatePeriodFields() {
        const period = document.getElementById('period').value;

        document.getElementById('dateField').classList.toggle('hidden', period !== 'week');
        document.getElementById('monthField').classList.toggle('hidden', period !== 'month');
        document.getElementById('yearField').classList.toggle('hidden', period !== 'year');

        document.getElementById('pdfPeriod').value = period;
    }

    document.querySelectorAll('#pdfForm input').forEach(input => {
        const source = document.querySelector(`[name="${input.name}"]`);

        if (source && source !== input) {
            source.addEventListener('change', () => {
                input.value = source.value;
            });
        }
    });

    document.querySelector('#pdfForm').addEventListener('submit', function () {
        document.getElementById('pdfPeriod').value = document.getElementById('period').value;
        document.getElementById('pdfDate').value = document.querySelector('[name="date"]').value;
        document.getElementById('pdfMonth').value = document.querySelector('[name="month"]').value;
        document.getElementById('pdfYear').value = document.querySelector('[name="year"]').value;
    });
</script>

</body>
</html>
