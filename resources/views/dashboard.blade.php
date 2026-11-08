
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>POS2 Dashboard</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-50">

    <header class="flex items-center justify-between border-b
                   border-slate-200 bg-white px-8 py-5">

        <div>
            <h1 class="text-xl font-black text-blue-800">POS2</h1>
            <p class="text-xs text-slate-500">Point of Sale Management</p>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit"
                    class="rounded-lg bg-red-50 px-4 py-2 text-sm
                           font-semibold text-red-600 hover:bg-red-100">
                Sign Out
            </button>
        </form>
    </header>

    <main class="p-8">
        <h2 class="text-2xl font-bold text-slate-900">
            Welcome, {{ auth()->user()->name }}!
        </h2>

        <p class="mt-2 text-slate-500">
            Your POS2 dashboard will be built here.
        </p>
    </main>

</body>
</html>
