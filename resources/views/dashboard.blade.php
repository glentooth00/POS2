
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard | POS2</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#f8fafd] text-[#202124] antialiased">

@php
    $user = auth()->user();

    $menuItems = [
        ['label' => 'Dashboard', 'icon' => 'home', 'active' => true],
        ['label' => 'Point of Sale', 'icon' => 'shopping-cart'],
        ['label' => 'Products', 'icon' => 'package'],
        ['label' => 'Categories', 'icon' => 'grid'],
        ['label' => 'Inventory', 'icon' => 'boxes'],
        ['label' => 'Transactions', 'icon' => 'receipt'],
        ['label' => 'Reports', 'icon' => 'chart'],
    ];

    $managementItems = [
        ['label' => 'Users', 'icon' => 'users'],
        ['label' => 'Settings', 'icon' => 'settings'],
    ];

    $stats = [
        [
            'title' => "Today's Sales",
            'value' => '₱24,580.00',
            'change' => '+12.8%',
            'description' => 'Compared to yesterday',
            'color' => 'blue',
            'icon' => 'sales',
        ],
        [
            'title' => 'Transactions',
            'value' => '148',
            'change' => '+8.2%',
            'description' => 'Compared to yesterday',
            'color' => 'green',
            'icon' => 'transactions',
        ],
        [
            'title' => 'Total Products',
            'value' => '1,284',
            'change' => '12 added',
            'description' => 'This month',
            'color' => 'purple',
            'icon' => 'products',
        ],
        [
            'title' => 'Low Stock Items',
            'value' => '18',
            'change' => 'Needs attention',
            'description' => 'Products running low',
            'color' => 'orange',
            'icon' => 'warning',
        ],
    ];

    $recentTransactions = [
        ['id' => 'TRX-10248', 'customer' => 'Walk-in Customer', 'date' => 'Today, 10:42 AM', 'items' => 3, 'amount' => '₱1,250.00', 'status' => 'Completed'],
        ['id' => 'TRX-10247', 'customer' => 'Walk-in Customer', 'date' => 'Today, 10:35 AM', 'items' => 5, 'amount' => '₱2,480.00', 'status' => 'Completed'],
        ['id' => 'TRX-10246', 'customer' => 'Walk-in Customer', 'date' => 'Today, 10:18 AM', 'items' => 2, 'amount' => '₱680.00', 'status' => 'Completed'],
        ['id' => 'TRX-10245', 'customer' => 'Walk-in Customer', 'date' => 'Today, 09:56 AM', 'items' => 4, 'amount' => '₱1,890.00', 'status' => 'Completed'],
    ];

    $lowStock = [
        ['name' => 'Product A', 'sku' => 'PRD-001', 'stock' => 3],
        ['name' => 'Product B', 'sku' => 'PRD-014', 'stock' => 5],
        ['name' => 'Product C', 'sku' => 'PRD-027', 'stock' => 7],
        ['name' => 'Product D', 'sku' => 'PRD-032', 'stock' => 8],
    ];
@endphp

<div class="min-h-screen">

    {{-- Reusable Sidebar Component --}}
    <x-admin.sidebar />

    {{-- Mobile Sidebar Overlay --}}
    <div id="sidebarOverlay"
        onclick="toggleSidebar()"
        class="fixed inset-0 z-30 hidden bg-black/30 lg:hidden"></div>

    {{-- Main Content --}}
    <div class="min-h-screen lg:pl-[260px]">

        {{-- Topbar --}}
        <header class="sticky top-0 z-20 flex h-[76px] items-center justify-between border-b border-[#e8eaed] bg-white/95 px-5 backdrop-blur sm:px-8">

            <div class="flex items-center gap-4">
                <button onclick="toggleSidebar()"
                    class="rounded-lg p-2 text-[#5f6368] hover:bg-[#f1f3f4] lg:hidden">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <div>
                    <h2 class="text-[17px] font-bold tracking-tight text-[#202124]">Dashboard</h2>
                    <p class="hidden text-[11px] text-[#80868b] sm:block">Overview of your business performance</p>
                </div>
            </div>

            <div class="flex items-center gap-3 sm:gap-5">

                <div class="hidden items-center gap-2 rounded-full border border-[#dadce0] px-3 py-2 md:flex">
                    <svg class="h-4 w-4 text-[#80868b]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m16 16 4 4"/>
                    </svg>
                    <input type="text" placeholder="Search..."
                        class="w-36 border-0 bg-transparent text-xs outline-none placeholder:text-[#9aa0a6] focus:ring-0">
                </div>

                <button class="relative rounded-full p-2 text-[#5f6368] transition hover:bg-[#f1f3f4]">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9m-8 12h4"/>
                    </svg>
                    <span class="absolute right-2 top-2 h-2 w-2 rounded-full border-2 border-white bg-[#ea4335]"></span>
                </button>

                <div class="h-8 w-px bg-[#e8eaed]"></div>

                <div class="flex items-center gap-3">
                    <div class="hidden text-right sm:block">
                        <p class="text-xs font-semibold text-[#202124]">{{ $user->name }}</p>
                        <p class="text-[10px] text-[#80868b]">Administrator</p>
                    </div>

                    <div class="flex h-9 w-9 items-center justify-center rounded-full bg-[#e8f0fe] text-sm font-bold text-[#1967d2]">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            title="Sign out"
                            class="rounded-lg p-2 text-[#80868b] transition hover:bg-red-50 hover:text-[#d93025]">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10 17l5-5-5-5m5 5H3m9-9h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"/>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </header>

        {{-- Dashboard Body --}}
        <main class="mx-auto max-w-[1600px] space-y-7 p-5 sm:p-8">

            {{-- Welcome --}}
            <section class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-[#202124]">
                        Good day, {{ explode(' ', trim($user->name))[0] }}!
                    </h1>
                    <p class="mt-1 text-sm text-[#80868b]">
                        Here's what's happening with your business today.
                    </p>
                </div>

                <div class="flex items-center gap-2 rounded-xl border border-[#e8eaed] bg-white px-4 py-2.5 text-xs font-medium text-[#5f6368] shadow-sm">
                    <svg class="h-4 w-4 text-[#1a73e8]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="4" width="18" height="17" rx="2"/>
                        <path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18"/>
                    </svg>
                    {{ now()->format('F d, Y') }}
                </div>
            </section>

            {{-- Statistics --}}
            <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

                @foreach ($stats as $stat)
                    @php
                        $colors = [
                            'blue' => ['bg' => 'bg-[#e8f0fe]', 'text' => 'text-[#1a73e8]'],
                            'green' => ['bg' => 'bg-[#e6f4ea]', 'text' => 'text-[#188038]'],
                            'purple' => ['bg' => 'bg-[#f3e8fd]', 'text' => 'text-[#9334e6]'],
                            'orange' => ['bg' => 'bg-[#fef7e0]', 'text' => 'text-[#e37400]'],
                        ];
                        $color = $colors[$stat['color']];
                    @endphp

                    <div class="rounded-2xl border border-[#e8eaed] bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                        <div class="flex items-start justify-between">
                            <p class="text-[12px] font-medium text-[#80868b]">{{ $stat['title'] }}</p>

                            <div class="{{ $color['bg'] }} {{ $color['text'] }} flex h-10 w-10 items-center justify-center rounded-xl">
                                @if ($stat['icon'] === 'sales')
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 17l6-6 4 4 8-9m-6 0h6v6"/></svg>
                                @elseif ($stat['icon'] === 'transactions')
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M7 3h10l3 3v15H4V3h3Zm1 7h8m-8 4h8m-8 4h5"/></svg>
                                @elseif ($stat['icon'] === 'products')
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m12 3 9 5-9 5-9-5 9-5Zm-9 5v9l9 5 9-5V8M12 13v9"/></svg>
                                @else
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.9 2.7 17a2 2 0 0 0 1.7 3h15.2a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"/></svg>
                                @endif
                            </div>
                        </div>

                        <h3 class="mt-4 text-[26px] font-bold tracking-tight text-[#202124]">
                            {{ $stat['value'] }}
                        </h3>

                        <div class="mt-3 flex flex-wrap items-center gap-2">
                            <span class="{{ $stat['color'] === 'orange' ? 'text-[#e37400]' : 'text-[#188038]' }} text-[11px] font-semibold">
                                {{ $stat['change'] }}
                            </span>
                            <span class="text-[10px] text-[#9aa0a6]">{{ $stat['description'] }}</span>
                        </div>
                    </div>
                @endforeach
            </section>

            {{-- Sales Overview and Quick Actions --}}
            <section class="grid grid-cols-1 gap-5 xl:grid-cols-3">

                {{-- Sales Overview --}}
                <div class="rounded-2xl border border-[#e8eaed] bg-white p-5 shadow-sm xl:col-span-2">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h3 class="text-sm font-bold text-[#202124]">Sales Overview</h3>
                            <p class="mt-1 text-[11px] text-[#80868b]">Your sales performance throughout the week</p>
                        </div>

                        <select class="rounded-lg border border-[#dadce0] bg-white px-3 py-2 text-xs text-[#5f6368] outline-none focus:border-[#1a73e8]">
                            <option>This Week</option>
                            <option>This Month</option>
                            <option>This Year</option>
                        </select>
                    </div>

                    <div class="mt-6 flex items-end gap-2">
                        <h2 class="text-2xl font-bold text-[#202124]">₱24,580.00</h2>
                        <span class="mb-1 text-[11px] font-semibold text-[#188038]">+12.8%</span>
                    </div>

                    <p class="mt-1 text-[10px] text-[#9aa0a6]">Total sales this week · Sample data</p>

                    {{-- Simple placeholder chart --}}
                    <div class="mt-7 flex h-[190px] items-end justify-between gap-3 border-b border-[#e8eaed] px-2">
                        @php
                            $chartBars = [
                                ['day' => 'Mon', 'height' => 42],
                                ['day' => 'Tue', 'height' => 66],
                                ['day' => 'Wed', 'height' => 53],
                                ['day' => 'Thu', 'height' => 85],
                                ['day' => 'Fri', 'height' => 72],
                                ['day' => 'Sat', 'height' => 100],
                                ['day' => 'Sun', 'height' => 61],
                            ];
                        @endphp

                        @foreach ($chartBars as $bar)
                            <div class="flex h-full flex-1 flex-col items-center justify-end gap-2">
                                <div class="flex w-full flex-1 items-end justify-center">
                                    <div style="height: {{ $bar['height'] }}%"
                                        class="w-full max-w-[38px] rounded-t-lg bg-[#d2e3fc] transition hover:bg-[#4285f4]">
                                    </div>
                                </div>
                                <span class="pb-2 text-[10px] text-[#80868b]">{{ $bar['day'] }}</span>
                            </div>
                        @endforeach
                    </div>

                    <p class="mt-3 text-[10px] text-[#9aa0a6]">
                        Chart values are illustrative and will be connected to actual sales records later.
                    </p>
                </div>

                {{-- Quick Actions --}}
                <div class="rounded-2xl border border-[#e8eaed] bg-white p-5 shadow-sm">
                    <h3 class="text-sm font-bold text-[#202124]">Quick Actions</h3>
                    <p class="mt-1 text-[11px] text-[#80868b]">Frequently used shortcuts</p>

                    <div class="mt-5 space-y-3">
                        <a href="#"
                            class="flex items-center gap-3 rounded-xl border border-[#e8eaed] p-3 transition hover:border-[#a8c7fa] hover:bg-[#f8fafd]">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#e8f0fe] text-[#1a73e8]">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l2.2 12.1a2 2 0 0 0 2 1.6h8.6a2 2 0 0 0 2-1.6L21 8H6m4 13h.01M18 21h.01"/></svg>
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-[#202124]">New Sale</p>
                                <p class="mt-0.5 text-[10px] text-[#80868b]">Start a new transaction</p>
                            </div>
                            <svg class="ml-auto h-4 w-4 text-[#9aa0a6]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6"/></svg>
                        </a>

                        <a href="#"
                            class="flex items-center gap-3 rounded-xl border border-[#e8eaed] p-3 transition hover:border-[#a8c7fa] hover:bg-[#f8fafd]">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#e6f4ea] text-[#188038]">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14"/></svg>
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-[#202124]">Add Product</p>
                                <p class="mt-0.5 text-[10px] text-[#80868b]">Register a new product</p>
                            </div>
                            <svg class="ml-auto h-4 w-4 text-[#9aa0a6]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6"/></svg>
                        </a>

                        <a href="#"
                            class="flex items-center gap-3 rounded-xl border border-[#e8eaed] p-3 transition hover:border-[#a8c7fa] hover:bg-[#f8fafd]">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#fef7e0] text-[#e37400]">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 19V5m0 14h16M8 15l4-5 3 3 5-7"/></svg>
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-[#202124]">View Reports</p>
                                <p class="mt-0.5 text-[10px] text-[#80868b]">Review business performance</p>
                            </div>
                            <svg class="ml-auto h-4 w-4 text-[#9aa0a6]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6"/></svg>
                        </a>
                    </div>

                    <div class="mt-5 rounded-xl bg-[#f8fafd] p-4">
                        <p class="text-xs font-semibold text-[#202124]">POS2 System</p>
                        <p class="mt-1 text-[10px] leading-relaxed text-[#80868b]">
                            Manage your products, sales, inventory, and business operations in one place.
                        </p>
                    </div>
                </div>
            </section>

            {{-- Recent Transactions and Low Stock --}}
            <section class="grid grid-cols-1 gap-5 xl:grid-cols-3">

                {{-- Transactions --}}
                <div class="overflow-hidden rounded-2xl border border-[#e8eaed] bg-white shadow-sm xl:col-span-2">
                    <div class="flex items-center justify-between border-b border-[#f1f3f4] px-5 py-5">
                        <div>
                            <h3 class="text-sm font-bold text-[#202124]">Recent Transactions</h3>
                            <p class="mt-1 text-[11px] text-[#80868b]">Latest sales activity</p>
                        </div>
                        <a href="#" class="text-xs font-semibold text-[#1a73e8] hover:underline">View all</a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[620px] text-left">
                            <thead class="bg-[#f8fafd]">
                                <tr class="text-[10px] font-semibold uppercase tracking-wide text-[#80868b]">
                                    <th class="px-5 py-3">Transaction ID</th>
                                    <th class="px-5 py-3">Customer</th>
                                    <th class="px-5 py-3">Date</th>
                                    <th class="px-5 py-3">Amount</th>
                                    <th class="px-5 py-3">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#f1f3f4]">
                                @foreach ($recentTransactions as $transaction)
                                    <tr class="transition hover:bg-[#fafbfc]">
                                        <td class="px-5 py-4 text-xs font-semibold text-[#1a73e8]">
                                            {{ $transaction['id'] }}
                                        </td>
                                        <td class="px-5 py-4">
                                            <p class="text-xs font-medium text-[#202124]">{{ $transaction['customer'] }}</p>
                                            <p class="mt-1 text-[10px] text-[#9aa0a6]">{{ $transaction['items'] }} items</p>
                                        </td>
                                        <td class="px-5 py-4 text-[11px] text-[#80868b]">
                                            {{ $transaction['date'] }}
                                        </td>
                                        <td class="px-5 py-4 text-xs font-semibold text-[#202124]">
                                            {{ $transaction['amount'] }}
                                        </td>
                                        <td class="px-5 py-4">
                                            <span class="rounded-full bg-[#e6f4ea] px-2.5 py-1 text-[10px] font-semibold text-[#188038]">
                                                {{ $transaction['status'] }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Low Stock --}}
                <div class="overflow-hidden rounded-2xl border border-[#e8eaed] bg-white shadow-sm">
                    <div class="flex items-center justify-between border-b border-[#f1f3f4] px-5 py-5">
                        <div>
                            <h3 class="text-sm font-bold text-[#202124]">Low Stock Alerts</h3>
                            <p class="mt-1 text-[11px] text-[#80868b]">Products needing attention</p>
                        </div>
                        <span class="rounded-full bg-[#fef7e0] px-2.5 py-1 text-[10px] font-bold text-[#e37400]">
                            18 items
                        </span>
                    </div>

                    <div class="divide-y divide-[#f1f3f4]">
                        @foreach ($lowStock as $product)
                            <div class="flex items-center justify-between gap-3 px-5 py-4">
                                <div class="min-w-0">
                                    <p class="truncate text-xs font-semibold text-[#202124]">{{ $product['name'] }}</p>
                                    <p class="mt-1 text-[10px] text-[#9aa0a6]">{{ $product['sku'] }}</p>
                                </div>

                                <div class="shrink-0 text-right">
                                    <p class="text-xs font-bold text-[#d93025]">{{ $product['stock'] }} left</p>
                                    <p class="mt-1 text-[9px] text-[#9aa0a6]">In stock</p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="border-t border-[#f1f3f4] p-4">
                        <a href="#" class="block rounded-lg bg-[#f8fafd] py-2.5 text-center text-xs font-semibold text-[#1a73e8] transition hover:bg-[#e8f0fe]">
                            Manage Inventory
                        </a>
                    </div>
                </div>
            </section>

            {{-- Footer --}}
            <footer class="flex flex-col justify-between gap-2 border-t border-[#e8eaed] py-5 text-[10px] text-[#9aa0a6] sm:flex-row">
                <p>© {{ now()->year }} POS2. All rights reserved.</p>
                <p>Point of Sale Management System</p>
            </footer>

        </main>
    </div>
</div>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');

        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');
    }
</script>

</body>
</html>
