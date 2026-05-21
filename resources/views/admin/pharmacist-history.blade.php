@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8 flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ $pharmacist->name }}'s Activity</h1>
                <p class="text-gray-600 mt-2">Pharmacist profile and medicine history</p>
                <p class="text-sm text-gray-500 mt-1">
                    {{ $totalStockEntries > 0 ? 'This pharmacist has added stock entries.' : 'This pharmacist has not added any stock entries yet.' }}
                </p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="text-cyan-600 hover:text-cyan-900 font-medium">
                ← Back to Dashboard
            </a>
        </div>

        <!-- Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <p class="text-gray-600 text-sm font-medium">Total Medicines Added</p>
                <p class="text-3xl font-bold text-gray-900 mt-2">{{ $totalMedicinesAdded }}</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <p class="text-gray-600 text-sm font-medium">Total Quantity Added</p>
                <p class="text-3xl font-bold text-slate-900 mt-2">{{ number_format($totalQuantityAdded) }}</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <p class="text-gray-600 text-sm font-medium">Stock Entries Recorded</p>
                <p class="text-3xl font-bold text-slate-900 mt-2">{{ number_format($totalStockEntries) }}</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <p class="text-gray-600 text-sm font-medium">Total Quantity Ordered</p>
                <p class="text-3xl font-bold text-slate-900 mt-2">{{ number_format($totalQuantityOrdered) }}</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <p class="text-gray-600 text-sm font-medium">Current Mismatch Gap</p>
                <p class="text-3xl font-bold text-orange-600 mt-2">{{ number_format(abs($totalDiscrepancyAmount)) }}</p>
                <p class="text-xs text-gray-500 mt-2">Open discrepancy total</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Medicines List -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow">
                    <div class="p-6 border-b border-gray-200 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h2 class="text-lg font-bold text-gray-900">Medicines Added</h2>
                            <p class="text-sm text-gray-500">Filtered list of medicines added by this pharmacist.</p>
                        </div>
                        <form method="GET" action="" class="flex w-full max-w-md items-center gap-2">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search medicine name" class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm text-gray-900 focus:border-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-100">
                            <select name="sort" class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm text-gray-900 focus:border-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-100">
                                <option value="recent" {{ request('sort') === 'recent' ? 'selected' : '' }}>Latest</option>
                                <option value="oldest" {{ request('sort') === 'oldest' ? 'selected' : '' }}>Oldest</option>
                                <option value="alpha" {{ request('sort') === 'alpha' ? 'selected' : '' }}>A → Z</option>
                            </select>
                            <button type="submit" class="rounded-lg bg-cyan-600 px-4 py-2 text-sm font-semibold text-white hover:bg-cyan-500 transition">Apply</button>
                        </form>
                    </div>
                    <div class="divide-y divide-gray-200">
                        @forelse($medicines as $medicine)
                            <div class="p-6 hover:bg-gray-50 transition">
                                <div class="grid gap-4 md:grid-cols-[1.5fr_0.8fr]">
                                    <div>
                                        <h3 class="text-base font-bold text-gray-900">{{ $medicine->name }}</h3>
                                        <p class="text-xs text-gray-500 mt-1">Brand: {{ $medicine->brand }} | Category: {{ ucwords($medicine->category) }}</p>
                                        <div class="mt-3 grid gap-2 sm:grid-cols-2">
                                            <p class="text-xs text-gray-600"><strong>Qty Input:</strong> {{ $medicine->quantity }}</p>
                                            <p class="text-xs text-gray-600"><strong>Ordered:</strong> {{ $medicine->quantity_ordered }}</p>
                                            <p class="text-xs text-gray-600"><strong>Expiry:</strong> {{ optional($medicine->expiry_date)->format('M d, Y') ?? 'Unknown' }}</p>
                                            <p class="text-xs text-gray-600"><strong>Status:</strong> <span class="rounded-full bg-blue-100 px-2 py-0.5 text-xs font-medium text-blue-800">{{ ucfirst($medicine->status) }}</span></p>
                                        </div>
                                        @if($medicine->hasOpenDiscrepancies())
                                            <div class="mt-3 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700">
                                                ⚠️ Discrepancy: {{ $medicine->latestDiscrepancy()->discrepancy > 0 ? '+' : '' }}{{ $medicine->latestDiscrepancy()->discrepancy }}
                                            </div>
                                        @endif
                                        @if($medicine->attachments->count() > 0)
                                            <p class="mt-3 text-xs text-gray-600">📎 {{ $medicine->attachments->count() }} attachment(s)</p>
                                        @endif
                                        <p class="mt-3 text-xs text-gray-600">
                                            <strong>Stock added by {{ $pharmacist->name }}:</strong>
                                            {{ $medicine->stocks->where('user_id', $pharmacist->id)->sum('quantity') }}
                                        </p>
                                        <p class="mt-2 text-xs text-gray-500">Added: {{ $medicine->created_at->format('M d, Y H:i') }}</p>
                                    </div>
                                    <div class="flex items-center justify-end">
                                        <a href="{{ route('admin.medicine-history', $medicine) }}" class="rounded-lg bg-cyan-600 px-4 py-2 text-sm font-semibold text-white hover:bg-cyan-500 transition">View Details</a>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="p-6 text-center text-gray-500">No medicines found</div>
                        @endforelse
                    </div>
                    <div class="px-6 py-4 border-t border-gray-200">
                        {{ $medicines->withQueryString()->links() }}
                    </div>
                </div>
            </div>

            <!-- Activity Log -->
            <div class="bg-white rounded-lg shadow">
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-lg font-bold text-gray-900">Activity Log</h2>
                </div>
                <div class="divide-y divide-gray-200 max-h-96 overflow-y-auto">
                    @forelse($activityLog as $log)
                        <div class="p-4">
                            <p class="text-xs font-medium text-gray-900">
                                {{ ucfirst(str_replace('_', ' ', $log->action)) }}
                            </p>
                            @if($log->model_type)
                                <p class="text-xs text-gray-600 mt-1">
                                    <strong>{{ $log->model_type }}</strong>
                                </p>
                            @endif
                            @if($log->description)
                                <p class="text-xs text-gray-600 mt-1">{{ $log->description }}</p>
                            @endif
                            <p class="text-xs text-gray-400 mt-1">{{ $log->created_at->diffForHumans() }}</p>
                        </div>
                    @empty
                        <div class="p-4 text-center text-sm text-gray-500">No activity recorded</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
