<div class="min-h-screen bg-slate-100 text-slate-900 antialiased">
    @include('layouts.navigation')

    <header class="sticky top-16 z-40 bg-white border-b border-slate-200 shadow-sm">
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            {{ $header ?? '' }}
        </div>
    </header>

    <main>
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-[2rem] bg-white shadow-2xl ring-1 ring-slate-200/60">
                <div class="p-8 sm:p-10 lg:p-12">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </main>
</div>
