<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-950 text-white">
        <div class="absolute inset-x-0 top-0 -z-10 overflow-hidden">
            <div class="absolute left-1/2 top-16 h-[28rem] w-[52rem] -translate-x-1/2 rounded-full bg-cyan-500/20 blur-3xl"></div>
            <div class="absolute right-1/4 top-0 h-72 w-72 rounded-full bg-fuchsia-500/20 blur-3xl"></div>
        </div>

        <div class="min-h-screen flex items-center justify-center px-6 py-12">
            <div class="w-full max-w-2xl">
                <div class="mb-8 flex justify-center">
                    <div class="text-center">
                        <div class="inline-flex items-center justify-center rounded-full bg-white/10 p-4 backdrop-blur-xl">
                            <span class="text-4xl">💊</span>
                        </div>
                        <h1 class="mt-4 text-3xl font-bold text-white">Pharmacy System</h1>
                        <p class="mt-2 text-sm text-cyan-300">Smart medicine inventory for clinics and pharmacies</p>
                    </div>
                </div>
                <div class="grid gap-8 rounded-[2rem] border border-white/10 bg-white/10 p-8 shadow-2xl shadow-slate-950/20 backdrop-blur-xl sm:p-10">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
