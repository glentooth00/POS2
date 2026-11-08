<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') | POS2</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#f8f9fa]">

    @include('components.admin.sidebar')

    

<main class="ml-0 min-h-screen min-w-0 lg:ml-[240px]">


{{-- Topbar --}}
<header class="sticky top-0 z-30 flex h-[76px] items-center justify-between border-b border-[#e8eaed] bg-white/95 px-5 backdrop-blur sm:px-8">

    {{-- Left: Page Title --}}
    <div class="flex items-center gap-4">
        <button
            type="button"
            onclick="toggleSidebar()"
            class="rounded-lg p-2 text-[#75808c] transition hover:bg-[#f1f3f4] lg:hidden"
        >
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>

        <div>
            <h2 class="text-[17px] font-semibold tracking-tight text-[#536171]">
                @yield('page_title', 'Dashboard')
            </h2>

            <p class="hidden text-[11px] text-[#9aa5b1] sm:block">
                @yield('page_description', 'Overview of your business performance')
            </p>
        </div>
    </div>

    {{-- Right: Actions and User Profile --}}
    <div class="flex items-center gap-3 sm:gap-5">

        {{-- Search --}}
        <div class="hidden items-center gap-2 rounded-full border border-[#e4e8ed] bg-[#f8fafd] px-3 py-2 md:flex">
            <svg class="h-4 w-4 text-[#9aa5b1]" fill="none"
                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="7"/>
                <path stroke-linecap="round" d="m16 16 4 4"/>
            </svg>

            <input
                type="text"
                placeholder="Search..."
                class="w-36 border-0 bg-transparent text-xs text-[#536171] outline-none placeholder:text-[#aab2bb] focus:ring-0"
            >
        </div>

        {{-- Notifications --}}
        <button
            type="button"
            class="relative rounded-full p-2 text-[#87929e] transition hover:bg-[#f1f3f4]"
            title="Notifications"
        >
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9m-8 12h4"/>
            </svg>

            <span class="absolute right-2 top-2 h-2 w-2 rounded-full border-2 border-white bg-[#d98b86]"></span>
        </button>

        <div class="h-8 w-px bg-[#edf0f2]"></div>

        {{-- User Profile --}}
        @php
            $user = auth()->user();
        @endphp

        <div class="flex items-center gap-3">
            <div class="hidden text-right sm:block">
                <p class="text-xs font-semibold text-[#536171]">
                    {{ $user?->name ?? 'User' }}
                </p>

                <p class="text-[10px] text-[#9aa5b1]">
                    {{ $user?->email === 'admin@pos2.local' ? 'Administrator' : 'System User' }}
                </p>
            </div>

            <div class="flex h-9 w-9 items-center justify-center rounded-full bg-[#edf3fc] text-sm font-semibold text-[#7898cc]">
                {{ strtoupper(substr($user?->name ?? 'U', 0, 1)) }}
            </div>

            {{-- Logout --}}
            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button
                    type="submit"
                    title="Sign out"
                    class="rounded-lg p-2 text-[#9aa5b1] transition hover:bg-[#fceeed] hover:text-[#d98b86]"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M10 17l5-5-5-5m5 5H3m9-9h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"/>
                    </svg>
                </button>
            </form>
        </div>
    </div>
</header>


    {{-- Page Content --}}
    <div class="min-w-0 w-full">
        @yield('content')
    </div>

</main>
<x-ui.sonner position="bottom-right" />
</body>
</html>