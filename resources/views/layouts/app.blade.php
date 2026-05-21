<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pharmacy System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-900 antialiased">
    <header class="sticky top-0 z-50 bg-gradient-to-r from-sky-600 via-cyan-500 to-emerald-500 text-white shadow-2xl">
        <div class="mx-auto max-w-7xl px-4 py-5 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div class="flex items-center gap-3">
                    <div class="rounded-3xl bg-white/15 p-3 shadow-lg shadow-slate-950/10">
                        <span class="text-2xl">💊</span>
                    </div>
                    <div>
                        <h1 class="text-2xl font-semibold tracking-tight">Pharmacy System</h1>
                        <p class="text-sm text-cyan-100/90">Manage medicines, stock levels, and expiry alerts with confidence.</p>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <a href="/" class="rounded-full bg-white/20 px-4 py-2 text-sm font-medium text-white transition hover:bg-white/30">Home</a>
                <a href="{{ route('medicines.index') }}" class="rounded-full bg-white/20 px-4 py-2 text-sm font-medium text-white transition hover:bg-white/30">Medicines</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-full bg-white/20 px-4 py-2 text-sm font-medium text-white transition hover:bg-white/30">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="rounded-full bg-white/20 px-4 py-2 text-sm font-medium text-white transition hover:bg-white/30">Login</a>
                    <a href="{{ route('register') }}" class="rounded-full bg-white/20 px-4 py-2 text-sm font-medium text-white transition hover:bg-white/30">Register</a>
                @endauth
                </div>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 py-10 sm:px-6 lg:px-8">
        <div class="overflow-hidden rounded-[2rem] bg-white shadow-2xl ring-1 ring-slate-200/60">
            <div class="p-8 sm:p-10 lg:p-12">
                @if (isset($header))
                    <div class="mb-8">
                        {{ $header }}
                    </div>
                @endif

                @if (isset($slot))
                    {{ $slot }}
                @endif

                @yield('content')
            </div>
        </div>
    </main>
</body>
</html>
