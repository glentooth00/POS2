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

    {{-- Top Navigation --}}
    <header class="sticky top-0 z-30 flex h-[73px] items-center justify-end border-b border-[#e8eaed] bg-white px-6">
        {{-- Keep your existing topbar content here --}}
    </header>

    {{-- Page Content --}}
    <div class="min-w-0 w-full">
        @yield('content')
    </div>

</main>
<x-ui.sonner position="bottom-right" />
</body>
</html>