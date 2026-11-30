
@php
    $menuItems = [
        ['label' => 'Home', 'icon' => 'home', 'route' => 'dashboard', 'active' => request()->routeIs('dashboard'), 'color' => 'blue'],
        ['label' => 'Products', 'icon' => 'package', 'route' => 'products.index', 'active' => request()->routeIs('products.*'), 'color' => 'red'],
        ['label' => 'Stock Inventory', 'icon' => 'boxes', 'route' => 'inventory.index', 'active' => request()->routeIs('inventory.*'), 'color' => 'green'],
        ['label' => 'New Stock Entries', 'icon' => 'stock', 'route' => 'stock-entries.index', 'active' => request()->routeIs('stock-entries.*'), 'color' => 'blue'],
        ['label' => 'Purchase Returns', 'icon' => 'returns', 'route' => 'purchase-returns.index', 'active' => request()->routeIs('purchase-returns.*'), 'color' => 'red'],
        ['label' => 'QA Stocks', 'icon' => 'grid', 'route' => 'qa-stocks.index', 'active' => request()->routeIs('qa-stocks.*'), 'color' => 'yellow'],
        ['label' => 'Daily Sales', 'icon' => 'receipt', 'route' => 'daily-sales.index', 'active' => request()->routeIs('daily-sales.*'), 'color' => 'green'],
        ['label' => 'Sales Summary', 'icon' => 'chart', 'route' => 'sales-summary.index', 'active' => request()->routeIs('sales-summary.*'), 'color' => 'blue'],
        ['label' => 'Suppliers', 'icon' => 'truck', 'route' => 'suppliers.index', 'active' => request()->routeIs('suppliers.*'), 'color' => 'yellow'],
        ['label' => 'Categories', 'icon' => 'category', 'route' => 'categories.index', 'active' => request()->routeIs('categories.*'), 'color' => 'red'],
        ['label' => 'POS', 'icon' => 'pos', 'route' => 'sales.index', 'active' => request()->routeIs('sales.*'), 'color' => 'blue'],
    ];

        $managementItems = [
            ['label' => 'System Users', 'icon' => 'users', 'route' => 'users.index', 'active' => request()->routeIs('users.*')],
            ['label' => 'Customers', 'icon' => 'customers', 'route' => 'customers.index', 'active' => request()->routeIs('customers.*')],
            ['label' => 'Settings', 'icon' => 'settings', 'route' => 'settings.index', 'active' => request()->routeIs('settings.*')],
        ];

    $iconColors = [
        'blue' => 'text-[#7b9fd4]',
        'red' => 'text-[#d98b86]',
        'green' => 'text-[#81ad91]',
        'yellow' => 'text-[#c5a85f]',
    ];
@endphp

<aside id="sidebar"
    class="fixed inset-y-0 left-0 z-40 flex w-[260px] -translate-x-full flex-col border-r border-[#edf0f2] bg-[#fdfefe] transition-transform duration-300 ease-in-out lg:translate-x-0">

    {{-- Logo --}}
    <div class="flex h-[72px] shrink-0 items-center gap-3 px-5">
        <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#eef3fc] text-[#7898cc]">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M3 7h18v13H3zM7 7V4h10v3M7 11h4m-4 4h10"/>
            </svg>
        </div>

        <div>
            <h1 class="text-[18px] font-semibold tracking-tight text-[#536171]">POS2</h1>
            <p class="text-[11px] text-[#9aa5b1]">Point of Sale Management</p>
        </div>
    </div>

    <div class="mx-5 border-t border-[#f0f2f4]"></div>

    {{-- Navigation --}}
    <div class="scrollbar-hide flex-1 overflow-y-auto px-3 py-5">

        <p class="mb-2 px-3 text-[11px] font-medium text-[#a0a9b3]">
            Main menu
        </p>

        <nav class="space-y-1">
            @foreach ($menuItems as $item)
                <a href="{{ route($item['route']) }}"
                    @if($item['active']) aria-current="page" @endif
                    class="group flex min-h-[42px] items-center gap-3 rounded-full px-4 text-[13px] transition-all duration-150
                    {{ $item['active']
                        ? 'bg-[#edf3fc] font-semibold text-[#6686b8]'
                        : 'font-medium text-[#75808c] hover:bg-[#f2f5f8] hover:text-[#566372]' }}">

                    <span class="{{ $item['active'] ? 'text-[#7898cc]' : $iconColors[$item['color']] }} transition-colors">
                        @switch($item['icon'])

                            @case('home')
                                <svg class="h-[19px] w-[19px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-6v-7h-4v7H4a1 1 0 0 1-1-1V10Z"/>
                                </svg>
                                @break

                            @case('package')
                                <svg class="h-[19px] w-[19px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m12 3 9 5-9 5-9-5 9-5Zm-9 5v9l9 5 9-5V8M12 13v9"/>
                                </svg>
                                @break

                            @case('boxes')
                                <svg class="h-[19px] w-[19px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Zm0 9 8-4.5M12 12v9m0-9L4 7.5"/>
                                </svg>
                                @break

                            @case('stock')
                                <svg class="h-[19px] w-[19px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18m9-9H3m3-6h12v12H6z"/>
                                </svg>
                                @break

                            @case('returns')
                                <svg class="h-[19px] w-[19px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 14 4 9l5-5M4 9h10a6 6 0 0 1 0 12h-3"/>
                                </svg>
                                @break

                            @case('grid')
                                <svg class="h-[19px] w-[19px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <rect x="3" y="3" width="8" height="8" rx="1.5"/>
                                    <rect x="13" y="3" width="8" height="8" rx="1.5"/>
                                    <rect x="3" y="13" width="8" height="8" rx="1.5"/>
                                    <rect x="13" y="13" width="8" height="8" rx="1.5"/>
                                </svg>
                                @break

                            @case('receipt')
                                <svg class="h-[19px] w-[19px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 3h12v18l-3-2-3 2-3-2-3 2V3Z"/>
                                    <path stroke-linecap="round" d="M9 8h6M9 12h6M9 16h3"/>
                                </svg>
                                @break

                            @case('chart')
                                <svg class="h-[19px] w-[19px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 19V5m0 14h17M8 15l4-5 3 3 5-7"/>
                                </svg>
                                @break

                            @case('truck')
                                <svg class="h-[19px] w-[19px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 6h11v11H3zM14 10h4l3 4v3h-7z"/>
                                    <circle cx="7.5" cy="18" r="1.5"/>
                                    <circle cx="17.5" cy="18" r="1.5"/>
                                </svg>
                                @break

                            @case('category')
                                <svg class="h-[19px] w-[19px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z"/>
                                </svg>
                                @break
                            @case('pos')
                                <svg class="h-[19px] w-[19px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <rect x="3" y="4" width="18" height="16" rx="2"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 8h10M7 12h3m4 0h3M7 16h10"/>
                                </svg>
                                @break

                        @endswitch
                    </span>

                    <span class="truncate">{{ $item['label'] }}</span>

                    @if ($item['active'])
                        <span class="ml-auto h-1.5 w-1.5 rounded-full bg-[#91acd7]"></span>
                    @endif
                </a>
            @endforeach
        </nav>

        {{-- Management --}}
        <p class="mb-2 mt-8 px-3 text-[11px] font-medium text-[#a0a9b3]">
            Management
        </p>

        <nav class="space-y-1">
            @foreach ($managementItems as $item)
                <a href="{{ route($item['route']) }}"
                    @if($item['active']) aria-current="page" @endif
                    class="group flex min-h-[42px] items-center gap-3 rounded-full px-4 text-[13px] transition-all duration-150
                    {{ $item['active']
                        ? 'bg-[#edf3fc] font-semibold text-[#6686b8]'
                        : 'font-medium text-[#75808c] hover:bg-[#f2f5f8] hover:text-[#566372]' }}">

                    @if ($item['icon'] === 'users')
                        {{-- System Users icon --}}
                        <svg class="h-[19px] w-[19px] shrink-0 {{ $item['active'] ? 'text-[#7898cc]' : 'text-[#81ad91]' }}"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m6-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm7-7.5a4 4 0 0 1 0 7.5m3 10v-2a4 4 0 0 0-3-3.87"/>
                        </svg>

                    @elseif ($item['icon'] === 'customers')
                        {{-- Customers icon --}}
                        <svg class="h-[19px] w-[19px] shrink-0 {{ $item['active'] ? 'text-[#7898cc]' : 'text-[#7b9fd4]' }}"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <circle cx="9" cy="8" r="3.5"/>
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 21v-2a6 6 0 0 1 12 0v2m3-13a3 3 0 0 1 0 6m3 7v-1a5 5 0 0 0-3-4.58"/>
                        </svg>

                    @else
                        {{-- Settings icon --}}
                        <svg class="h-[19px] w-[19px] shrink-0 {{ $item['active'] ? 'text-[#7898cc]' : 'text-[#c5a85f]' }}"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <circle cx="12" cy="12" r="3"/>
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m19.4 15 .1.1 1.4 1.1-1.4 2.4-1.7-.6a8 8 0 0 1-1.6.9l-.3 1.8h-2.8l-.3-1.8a8 8 0 0 1-1.6-.9l-1.7.6-1.4-2.4 1.4-1.1a8 8 0 0 1 0-1.9l-1.4-1.1 1.4-2.4 1.7.6a8 8 0 0 1 1.6-.9l.3-1.8h2.8l.3 1.8a8 8 0 0 1 1.6.9l1.7-.6 1.4 2.4-1.4 1.1a8 8 0 0 1 0 1.8Z"/>
                        </svg>
                    @endif

                    <span class="truncate">{{ $item['label'] }}</span>

                    @if ($item['active'])
                        <span class="ml-auto h-1.5 w-1.5 rounded-full bg-[#91acd7]"></span>
                    @endif
                </a>
            @endforeach
        </nav>
    </div>

    {{-- Footer --}}
    <div class="shrink-0 border-t border-[#f0f2f4] px-5 py-4">
        <div class="flex items-center gap-2.5">
            <span class="h-2 w-2 rounded-full bg-[#8fbd9c]"></span>
            <span class="text-xs font-medium text-[#87929e]">
                System operational
            </span>
        </div>

        <p class="mt-1 pl-4 text-[10px] text-[#aab2bb]">
            POS2 Management System
        </p>
    </div>
</aside>

{{-- Mobile Sidebar Overlay --}}
<div id="sidebarOverlay"
    onclick="toggleSidebar()"
    class="fixed inset-0 z-30 hidden bg-[#536171]/20 backdrop-blur-[1px] lg:hidden">
</div>
