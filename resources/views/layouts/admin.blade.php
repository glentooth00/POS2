<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') | POS2</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F8FAFD] antialiased">

    <div class="flex min-h-screen">

        {{-- Sidebar --}}
        <div class="hidden lg:block">
            <x-admin.sidebar />
        </div>

        {{-- Main Content --}}
        <div class="flex min-w-0 flex-1 flex-col">

            {{-- Top Header --}}
            <header class="flex h-20 items-center justify-between border-b border-slate-200 bg-white px-5 sm:px-8">
                <div>
                    <h2 class="text-lg font-semibold text-slate-800">
                        @yield('page-heading', 'Dashboard')
                    </h2>
                    <p class="text-xs text-slate-500">
                        Welcome to your POS2 workspace
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <span class="hidden text-sm text-slate-500 sm:block">
                        {{ now()->format('F d, Y') }}
                    </span>

                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 font-semibold text-blue-700">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </div>
                </div>
            </header>

            {{-- Page Content --}}
            <main class="flex-1 p-5 sm:p-8">
                @yield('content')
            </main>

        </div>
    </div>

</body>
</html>