@extends('layouts.app')

@section('content')
    <div class="py-12 bg-slate-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-8 rounded-[2rem] bg-white/90 px-8 py-7 shadow-xl shadow-slate-200/40 ring-1 ring-slate-200/80 backdrop-blur-sm">
                <div class="flex flex-col gap-6 xl:flex-row xl:items-center xl:justify-between">
                    <div class="max-w-3xl">
                        <p class="text-sm font-semibold uppercase tracking-[0.35em] text-cyan-600">Admin control center</p>
                        <h1 class="mt-3 text-4xl font-semibold tracking-tight text-slate-900 sm:text-5xl">Monitor pharmacists, medicines, and stock activity.</h1>
                        <p class="mt-4 max-w-2xl text-base text-slate-600">Quickly see the latest pharmacist actions, stock discrepancies, and medicine additions from a polished dashboard view.</p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <a href="{{ route('admin.discrepancies') }}" class="inline-flex items-center rounded-full bg-slate-900 px-5 py-2 text-sm font-semibold text-white shadow-lg shadow-slate-900/10 transition hover:bg-slate-800">Discrepancies</a>
                        <a href="{{ route('admin.expired-medicines') }}" class="inline-flex items-center rounded-full border border-slate-200 bg-white px-5 py-2 text-sm font-semibold text-slate-900 shadow-sm transition hover:bg-slate-50">Expired Medicines</a>
                        @if($recentPharmacists->isNotEmpty())
                            <a href="{{ route('admin.pharmacist-history', $recentPharmacists->first()) }}" class="inline-flex items-center rounded-full border border-cyan-600 bg-cyan-50 px-5 py-2 text-sm font-semibold text-cyan-700 shadow-sm transition hover:bg-cyan-100">Latest Pharmacist</a>
                        @endif
                    </div>
                </div>
            </div>

            <div class="grid gap-4 lg:grid-cols-5 mb-8">
                <div class="overflow-hidden rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/80">
                    <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Registered users</p>
                    <p class="mt-5 text-4xl font-semibold text-slate-900">{{ $totalUsers }}</p>
                    <p class="mt-2 text-sm text-slate-500">Total accounts registered in the system.</p>
                </div>

                <div class="overflow-hidden rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/80">
                    <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Active pharmacists</p>
                    <p class="mt-5 text-4xl font-semibold text-slate-900">{{ $totalPharmacists }}</p>
                    <p class="mt-2 text-sm text-slate-500">Total pharmacist accounts created in the system.</p>
                </div>

                <div class="overflow-hidden rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/80">
                    <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Medicines tracked</p>
                    <p class="mt-5 text-4xl font-semibold text-slate-900">{{ $totalMedicines }}</p>
                    <p class="mt-2 text-sm text-slate-500">Total medicines currently recorded.</p>
                </div>

                <div class="overflow-hidden rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/80">
                    <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Open discrepancies</p>
                    <p class="mt-5 text-4xl font-semibold text-slate-900">{{ $openDiscrepancies }}</p>
                    <p class="mt-2 text-sm text-slate-500">Pending mismatch alerts to review.</p>
                </div>

                <div class="overflow-hidden rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/80">
                    <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Critical alerts</p>
                    <p class="mt-5 text-4xl font-semibold text-slate-900">{{ $criticalDiscrepancies }}</p>
                    <p class="mt-2 text-sm text-slate-500">High-risk alerts requiring immediate attention.</p>
                </div>
            </div>

            <div class="grid gap-6 xl:grid-cols-[1.6fr_1fr]">
                <section class="space-y-6">
                    <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/80">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                            <div>
                                <h2 class="text-xl font-semibold text-slate-900">Recent activity</h2>
                                <p class="mt-1 text-sm text-slate-500">Grouped pharmacist activity with new-event indicators so the dashboard remains easy to scan.</p>
                            </div>
                            <div class="flex flex-wrap items-center gap-3">
                                @if($newActivityCount > 0)
                                    <span class="inline-flex items-center gap-2 rounded-full bg-rose-500/10 px-3 py-1 text-xs font-semibold text-rose-700">
                                        <span class="inline-block h-2.5 w-2.5 rounded-full bg-rose-600"></span>
                                        {{ $newActivityCount }} new activity
                                    </span>
                                @endif
                                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-slate-600">{{ $recentActivityUsers->count() }} active users</span>
                            </div>
                        </div>

                        <div class="mt-6 space-y-3">
                            @forelse($recentActivityUsers as $activityUser)
                                <div class="rounded-3xl border border-slate-200 bg-slate-50/80 p-4 transition hover:border-slate-300 hover:shadow-sm">
                                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                                        <div class="flex items-start gap-4 min-w-0">
                                            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-900 text-sm font-semibold text-white">
                                                {{ strtoupper(substr($activityUser->user->name ?? 'NA', 0, 2)) }}
                                            </div>
                                            <div class="min-w-0">
                                                <p class="text-base font-semibold text-slate-900 truncate">{{ $activityUser->user->name }}</p>
                                                <p class="mt-1 text-sm text-slate-500 truncate">
                                                    {{ $activityUser->eventCount }} event{{ $activityUser->eventCount === 1 ? '' : 's' }} ·
                                                    {{ ucfirst(str_replace('_', ' ', $activityUser->lastLog->action)) }}
                                                    @if($activityUser->lastLog->model_type)
                                                        {{ $activityUser->lastLog->model_type }}@if($activityUser->lastLog->model_id) #{{ $activityUser->lastLog->model_id }}@endif
                                                    @endif
                                                </p>
                                            </div>
                                        </div>

                                        <div class="flex flex-wrap items-center gap-3">
                                            <span class="text-sm uppercase tracking-[0.2em] text-slate-400">{{ $activityUser->lastLog->created_at->diffForHumans() }}</span>
                                            @if($activityUser->hasNewActivity)
                                                <span class="inline-flex h-2.5 w-2.5 rounded-full bg-rose-500"></span>
                                            @endif
                                            @if($activityUser->user->role === 'pharmacist')
                                                <a href="{{ route('admin.pharmacist-history', $activityUser->user) }}" class="inline-flex items-center rounded-full bg-cyan-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-cyan-500">View user</a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="rounded-3xl border border-slate-200 p-6 text-center text-sm text-slate-500">No recent pharmacist activity found.</div>
                            @endforelse
                        </div>
                    </div>

                    <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/80">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <h2 class="text-xl font-semibold text-slate-900">Recent pharmacists</h2>
                                <p class="mt-1 text-sm text-slate-500">Track the newest pharmacist accounts and how many medicines they added.</p>
                            </div>
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-slate-600">{{ $recentPharmacists->count() }} users</span>
                        </div>

                        <div class="mt-6 space-y-4">
                            @forelse($recentPharmacists as $pharmacist)
                                <div class="rounded-3xl border border-slate-200 p-4 transition hover:border-slate-300 hover:shadow-sm">
                                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                                        <div>
                                            <p class="text-base font-semibold text-slate-900">{{ $pharmacist->name }}</p>
                                            <p class="mt-1 text-sm text-slate-500">Joined {{ $pharmacist->created_at->format('M d, Y') }}</p>
                                        </div>
                                        <div class="flex flex-wrap gap-3 text-sm text-slate-500">
                                            <span>{{ $pharmacist->medicines_count }} medicines</span>
                                            <span>{{ number_format($pharmacist->medicine_stocks_sum_quantity ?? 0) }} units added</span>
                                        </div>
                                    </div>
                                    <div class="mt-4 flex flex-wrap items-center gap-3">
                                        <a href="{{ route('admin.pharmacist-history', $pharmacist) }}" class="rounded-full bg-cyan-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-cyan-500">View history</a>
                                    </div>
                                </div>
                            @empty
                                <div class="rounded-3xl border border-slate-200 p-6 text-center text-sm text-slate-500">No pharmacist accounts found yet.</div>
                            @endforelse
                        </div>
                    </div>
                </section>

                <aside class="space-y-6">
                    <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/80">
                        <h2 class="text-xl font-semibold text-slate-900">Recent discrepancies</h2>
                        <p class="mt-1 text-sm text-slate-500">Quick view of the newest open alerts.</p>

                        <div class="mt-6 space-y-3">
                            @forelse($recentDiscrepancies as $alert)
                                <div class="rounded-3xl border border-slate-200 bg-slate-50/80 p-4">
                                    <p class="font-semibold text-slate-900">{{ $alert->medicine?->name ?? 'Unknown medicine' }}</p>
                                    <p class="mt-1 text-sm text-slate-500">{{ ucfirst($alert->status) }} · Discrepancy {{ $alert->discrepancy }}</p>
                                    <p class="mt-2 text-xs text-slate-400">Reported {{ $alert->created_at->diffForHumans() }}</p>
                                </div>
                            @empty
                                <div class="rounded-3xl border border-slate-200 p-6 text-center text-sm text-slate-500">No recent discrepancies at the moment.</div>
                            @endforelse
                        </div>
                    </div>

                    <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200/80">
                        <h2 class="text-xl font-semibold text-slate-900">Latest medicines</h2>
                        <p class="mt-1 text-sm text-slate-500">Recently added medicines across the system.</p>

                        <div class="mt-6 space-y-3">
                            @forelse($recentMedicines as $medicine)
                                <div class="rounded-3xl border border-slate-200 bg-slate-50/80 p-4">
                                    <p class="font-semibold text-slate-900">{{ $medicine->name }}</p>
                                    <p class="mt-1 text-sm text-slate-500">Added by {{ $medicine->pharmacist?->name ?? 'Unknown' }}</p>
                                </div>
                            @empty
                                <div class="rounded-3xl border border-slate-200 p-6 text-center text-sm text-slate-500">No recent medicines have been added yet.</div>
                            @endforelse
                        </div>

                        <div class="mt-6">
                            {{ $recentMedicines->links() }}
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </div>
@endsection
