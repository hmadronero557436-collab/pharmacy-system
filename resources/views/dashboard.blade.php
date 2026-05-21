<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-2xl text-slate-900 dark:text-slate-100 leading-tight">{{ __('Dashboard') }}</h2>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Welcome back, {{ auth()->user()->name }}. Your pharmacy workspace is ready.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <span class="rounded-full bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700">Role: {{ ucfirst(auth()->user()->role) }}</span>
                <a href="{{ route('medicines.index') }}" class="rounded-full bg-cyan-600 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-cyan-500/20 transition hover:bg-cyan-500">Browse medicines</a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-8">
        <div class="grid gap-6 lg:grid-cols-4">
            <div class="rounded-3xl bg-gradient-to-br from-slate-900 to-slate-700 p-6 text-white shadow-2xl">
                <p class="text-sm uppercase tracking-[0.24em] text-slate-300">Medicines</p>
                <p class="mt-3 text-4xl font-semibold">{{ $medicineCount }}</p>
                <p class="mt-2 text-sm text-slate-300">Total medicines tracked in the system.</p>
            </div>
            <div class="rounded-3xl bg-white p-6 shadow-2xl ring-1 ring-slate-200">
                <p class="text-sm uppercase tracking-[0.24em] text-slate-500">Expiring Soon</p>
                <p class="mt-3 text-4xl font-semibold text-slate-900">{{ $expiringSoon->count() }}</p>
                <p class="mt-2 text-sm text-slate-500">Medicines expiring within 30 days.</p>
            </div>
            <div class="rounded-3xl bg-white p-6 shadow-2xl ring-1 ring-slate-200">
                <p class="text-sm uppercase tracking-[0.24em] text-slate-500">Category</p>
                <p class="mt-3 text-2xl font-semibold text-slate-900">Tracked</p>
                <p class="mt-2 text-sm text-slate-500">Fever • Cough • Pain</p>
            </div>
            @if(auth()->user()->isAdmin())
                <div class="rounded-3xl bg-white p-6 shadow-2xl ring-1 ring-slate-200">
                    <p class="text-sm uppercase tracking-[0.24em] text-slate-500">Pharmacists</p>
                    <p class="mt-3 text-4xl font-semibold text-slate-900">{{ $pharmacistCount }}</p>
                    <p class="mt-2 text-sm text-slate-500">Active pharmacy team.</p>
                </div>
            @else
                <div class="rounded-3xl bg-white p-6 shadow-2xl ring-1 ring-slate-200">
                    <p class="text-sm uppercase tracking-[0.24em] text-slate-500">Your role</p>
                    <p class="mt-3 text-2xl font-semibold text-slate-900">Pharmacist</p>
                    <p class="mt-2 text-sm text-slate-500">Full inventory control.</p>
                </div>
            @endif
        </div>

        @if(auth()->user()->isPharmacist())
            <section class="grid gap-6 lg:grid-cols-2">
                <div class="rounded-3xl bg-cyan-600 p-6 text-white shadow-2xl">
                    <h3 class="text-xl font-semibold">Pharmacist action panel</h3>
                    <p class="mt-3 text-sm text-cyan-100">Add new medicines, update stock details or remove expired entries with one click.</p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('medicines.create') }}" class="inline-flex items-center rounded-full bg-white px-5 py-3 text-sm font-semibold text-slate-900 shadow-lg shadow-slate-900/10 transition hover:bg-slate-100">Add medicine</a>
                        <a href="{{ route('medicines.index') }}" class="inline-flex items-center rounded-full border border-white/20 bg-white/10 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/20">View inventory</a>
                    </div>
                </div>

                <div class="rounded-3xl bg-white p-6 shadow-2xl ring-1 ring-slate-200">
                    <h3 class="text-xl font-semibold text-slate-900">Expiry alerts</h3>
                    <p class="mt-3 text-sm text-slate-500">Keep an eye on medicines with upcoming expiry dates.</p>
                    <div class="mt-5 space-y-3">
                        @forelse($expiringSoon as $stock)
                            <div class="rounded-3xl border border-slate-200 p-4">
                                <div class="flex items-center justify-between gap-4">
                                    <div>
                                        <p class="font-semibold text-slate-900">{{ $stock->medicine->name }}</p>
                                        <p class="text-sm text-slate-500">{{ $stock->quantity }} units • Expires {{ $stock->expiry_date->format('M d, Y') }}</p>
                                    </div>
                                    <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-800">{{ $stock->expiry_date->diffForHumans() }}</span>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500">No medicines are due to expire soon. Great job!</p>
                        @endforelse
                    </div>
                </div>
            </section>
        @endif

        @if(auth()->user()->isAdmin())
            <section class="rounded-3xl bg-white p-6 shadow-2xl ring-1 ring-slate-200">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <p class="text-sm uppercase tracking-[0.22em] text-slate-500">Pharmacist supervision</p>
                        <h3 class="mt-2 text-2xl font-semibold text-slate-900">Monitor your pharmacy team</h3>
                    </div>
                    <div class="flex gap-3">
                        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center rounded-full bg-cyan-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-cyan-500/20 transition hover:bg-cyan-500">Admin Dashboard</a>
                        <a href="{{ route('medicines.index') }}" class="inline-flex items-center rounded-full border border-slate-300 bg-slate-50 px-5 py-3 text-sm font-semibold text-slate-900 shadow-lg shadow-slate-500/10 transition hover:bg-slate-100">Review medicines</a>
                    </div>
                </div>

                <div class="mt-6 overflow-hidden rounded-3xl border border-slate-200">
                    <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                        <thead class="bg-slate-50 text-slate-600">
                            <tr>
                                <th class="px-4 py-3">Pharmacist</th>
                                <th class="px-4 py-3">Email</th>
                                <th class="px-4 py-3">Joined</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 bg-white">
                            @forelse($pharmacists as $pharmacist)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-4 font-medium text-slate-900">{{ $pharmacist->name }}</td>
                                    <td class="px-4 py-4 text-slate-600">{{ $pharmacist->email }}</td>
                                    <td class="px-4 py-4 text-slate-600">{{ $pharmacist->created_at->format('M d, Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-4 py-6 text-center text-slate-500">No pharmacist accounts found yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        @endif
    </div>

    <div class="pointer-events-none fixed inset-x-0 bottom-4 flex justify-end px-6 lg:px-8">
        <span class="text-[11px] uppercase tracking-[0.35em] text-white/15">harvey madronero</span>
    </div>
</x-app-layout>
