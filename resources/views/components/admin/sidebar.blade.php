@php
    $menuItems = [
        ['label' => 'Home', 'icon' => 'home', 'route' => 'dashboard', 'active' => request()->routeIs('dashboard')],
        ['label' => 'Products', 'icon' => 'package', 'route' => 'products.index', 'active' => request()->routeIs('products.*')],
        ['label' => 'Stock Inventory', 'icon' => 'boxes', 'route' => 'inventory.index', 'active' => request()->routeIs('inventory.*')],
        ['label' => 'New Stock Entries', 'icon' => 'package', 'route' => 'stock-entries.index', 'active' => request()->routeIs('stock-entries.*')],
        ['label' => 'Purchase Returns', 'icon' => 'receipt', 'route' => 'purchase-returns.index', 'active' => request()->routeIs('purchase-returns.*')],
        ['label' => 'QA Stocks', 'icon' => 'grid', 'route' => 'qa-stocks.index', 'active' => request()->routeIs('qa-stocks.*')],
        ['label' => 'Daily Sales', 'icon' => 'receipt', 'route' => 'daily-sales.index', 'active' => request()->routeIs('daily-sales.*')],
        ['label' => 'Sales Summary', 'icon' => 'chart', 'route' => 'sales-summary.index', 'active' => request()->routeIs('sales-summary.*')],
        ['label' => 'Supplier', 'icon' => 'package', 'route' => 'suppliers.index', 'active' => request()->routeIs('suppliers.*')],
        ['label' => 'Category', 'icon' => 'grid', 'route' => 'categories.index', 'active' => request()->routeIs('categories.*')],
    ];

    $managementItems = [
        ['label' => 'System User', 'icon' => 'users', 'route' => 'users.index', 'active' => request()->routeIs('users.*')],
        ['label' => 'Settings', 'icon' => 'settings', 'route' => 'settings.index', 'active' => request()->routeIs('settings.*')],
    ];
@endphp

{{-- Sidebar --}}
<aside id="sidebar"
    class="fixed inset-y-0 left-0 z-40 flex w-[260px] -translate-x-full flex-col border-r border-[#e8eaed] bg-white transition-transform duration-300 lg:translate-x-0">

    {{-- Logo --}}
    <div class="flex h-[76px] items-center gap-3 border-b border-[#f1f3f4] px-6">
        <div class="grid h-9 w-9 grid-cols-2 gap-1 rounded-xl bg-[#f8fafd] p-1.5">
            <span class="rounded-sm bg-[#4285f4]"></span>
            <span class="rounded-sm bg-[#ea4335]"></span>
            <span class="rounded-sm bg-[#fbbc04]"></span>
            <span class="rounded-sm bg-[#34a853]"></span>
        </div>

        <div>
            <h1 class="text-[18px] font-bold tracking-tight text-[#202124]">POS2</h1>
            <p class="text-[10px] text-[#80868b]">Point of Sale Management</p>
        </div>
    </div>

    {{-- Navigation --}}
    <div class="scrollbar-hide flex-1 overflow-y-auto px-4 py-6">

        <p class="mb-3 px-3 text-[10px] font-bold uppercase tracking-[1.5px] text-[#9aa0a6]">
            Main Menu
        </p>

        <nav class="space-y-1">
            @foreach ($menuItems as $item)
                <a href="{{ route($item['route']) }}"
                    class="flex items-center gap-3 rounded-xl px-3 py-3 text-[13px] font-medium transition
                    {{ $item['active']
                        ? 'bg-[#e8f0fe] font-semibold text-[#1967d2]'
                        : 'text-[#5f6368] hover:bg-[#f1f3f4] hover:text-[#202124]' }}">

                    @switch($item['icon'])
                        @case('home')
                            <svg class="h-[19px] w-[19px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-6v-7h-4v7H4a1 1 0 0 1-1-1V10Z"/>
                            </svg>
                            @break

                        @case('users')
                            <svg class="h-[19px] w-[19px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m6-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm7-7.5a4 4 0 0 1 0 7.5m3 10v-2a4 4 0 0 0-3-3.87"/>
                            </svg>
                            @break

                        @case('package')
                            <svg class="h-[19px] w-[19px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m12 3 9 5-9 5-9-5 9-5Zm-9 5v9l9 5 9-5V8M12 13v9"/>
                            </svg>
                            @break

                        @case('grid')
                            <svg class="h-[19px] w-[19px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <rect x="3" y="3" width="8" height="8" rx="1.5"/>
                                <rect x="13" y="3" width="8" height="8" rx="1.5"/>
                                <rect x="3" y="13" width="8" height="8" rx="1.5"/>
                                <rect x="13" y="13" width="8" height="8" rx="1.5"/>
                            </svg>
                            @break

                        @case('boxes')
                            <svg class="h-[19px] w-[19px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Zm0 9 8-4.5M12 12v9m0-9L4 7.5"/>
                            </svg>
                            @break

                        @case('receipt')
                            <svg class="h-[19px] w-[19px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 3h12v18l-3-2-3 2-3-2-3 2V3Z"/>
                                <path stroke-linecap="round" d="M9 8h6M9 12h6M9 16h3"/>
                            </svg>
                            @break

                        @case('chart')
                            <svg class="h-[19px] w-[19px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 19V5m0 14h17M8 15l4-5 3 3 5-7"/>
                            </svg>
                            @break

                        @case('settings')
                            <svg class="h-[19px] w-[19px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <circle cx="12" cy="12" r="3"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.4 15 .1.1 1.4 1.1-1.4 2.4-1.7-.6a8 8 0 0 1-1.6.9l-.3 1.8h-2.8l-.3-1.8a8 8 0 0 1-1.6-.9l-1.7.6-1.4-2.4 1.4-1.1a8 8 0 0 1 0-1.9l-1.4-1.1 1.4-2.4 1.7.6a8 8 0 0 1 1.6-.9l.3-1.8h2.8l.3 1.8a8 8 0 0 1 1.6.9l1.7-.6 1.4 2.4-1.4 1.1a8 8 0 0 1 0 1.8Z"/>
                            </svg>
                            @break
                    @endswitch

                    <span>{{ $item['label'] }}</span>

                    @if ($item['active'])
                        <span class="ml-auto h-1.5 w-1.5 rounded-full bg-[#1a73e8]"></span>
                    @endif
                </a>
            @endforeach
        </nav>

        {{-- Management --}}
        <p class="mb-3 mt-9 px-3 text-[10px] font-bold uppercase tracking-[1.5px] text-[#9aa0a6]">
            Management
        </p>

        <nav class="space-y-1">
            @foreach ($managementItems as $item)
                <a href="{{ route($item['route']) }}"
                    class="flex items-center gap-3 rounded-xl px-3 py-3 text-[13px] font-medium transition
                    {{ $item['active']
                        ? 'bg-[#e8f0fe] font-semibold text-[#1967d2]'
                        : 'text-[#5f6368] hover:bg-[#f1f3f4] hover:text-[#202124]' }}">

                    @if ($item['icon'] === 'users')
                        <svg class="h-[19px] w-[19px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m6-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm7-7.5a4 4 0 0 1 0 7.5m3 10v-2a4 4 0 0 0-3-3.87"/>
                        </svg>
                    @else
                        <svg class="h-[19px] w-[19px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <circle cx="12" cy="12" r="3"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="m19.4 15 .1.1 1.4 1.1-1.4 2.4-1.7-.6a8 8 0 0 1-1.6.9l-.3 1.8h-2.8l-.3-1.8a8 8 0 0 1-1.6-.9l-1.7.6-1.4-2.4 1.4-1.1a8 8 0 0 1 0-1.9l-1.4-1.1 1.4-2.4 1.7.6a8 8 0 0 1 1.6-.9l.3-1.8h2.8l.3 1.8a8 8 0 0 1 1.6.9l1.7-.6 1.4 2.4-1.4 1.1a8 8 0 0 1 0 1.8Z"/>
                        </svg>
                    @endif

                    <span>{{ $item['label'] }}</span>

                    @if ($item['active'])
                        <span class="ml-auto h-1.5 w-1.5 rounded-full bg-[#1a73e8]"></span>
                    @endif
                </a>
            @endforeach
        </nav>
    </div>

    {{-- Sidebar Footer --}}
    <div class="border-t border-[#f1f3f4] p-4">
        <div class="rounded-xl bg-[#f8fafd] p-3">
            <div class="flex items-center gap-2">
                <span class="h-2 w-2 rounded-full bg-[#34a853]"></span>
                <span class="text-[11px] font-semibold text-[#5f6368]">System Operational</span>
            </div>
            <p class="mt-1 text-[10px] text-[#9aa0a6]">POS2 Management System</p>
        </div>
    </div>
</aside>

{{-- Mobile Sidebar Overlay --}}
<div id="sidebarOverlay"
    onclick="toggleSidebar()"
    class="fixed inset-0 z-30 hidden bg-black/30 lg:hidden">
</div>