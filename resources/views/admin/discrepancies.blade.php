@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8 flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Discrepancy Management</h1>
                <p class="text-gray-600 mt-2">Quantity mismatches between input and orders</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="text-cyan-600 hover:text-cyan-900 font-medium">
                ← Back to Dashboard
            </a>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <form method="get" class="flex gap-4 flex-wrap items-end">
                <div class="flex-1 min-w-[200px]">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" class="w-full rounded-lg border border-gray-300 px-4 py-2">
                        <option value="open" {{ $selectedStatus === 'open' ? 'selected' : '' }}>Open</option>
                        <option value="reviewed" {{ $selectedStatus === 'reviewed' ? 'selected' : '' }}>Reviewed</option>
                        <option value="resolved" {{ $selectedStatus === 'resolved' ? 'selected' : '' }}>Resolved</option>
                        <option value="false_alarm" {{ $selectedStatus === 'false_alarm' ? 'selected' : '' }}>False Alarm</option>
                        <option value="all" {{ $selectedStatus === 'all' ? 'selected' : '' }}>All</option>
                    </select>
                </div>

                <div class="flex-1 min-w-[200px]">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pharmacist</label>
                    <select name="pharmacist_id" class="w-full rounded-lg border border-gray-300 px-4 py-2">
                        <option value="">All Pharmacists</option>
                        @foreach($pharmacists as $pharmacist)
                            <option value="{{ $pharmacist->id }}" {{ $selectedPharmacist == $pharmacist->id ? 'selected' : '' }}>
                                {{ $pharmacist->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="px-6 py-2 bg-cyan-600 text-white rounded-lg hover:bg-cyan-700 font-medium">
                    Filter
                </button>
            </form>
        </div>

        <!-- Discrepancies Table -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Medicine</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Pharmacist</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Input</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Ordered</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Difference</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($discrepancies as $alert)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $alert->medicine->name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $alert->medicine->pharmacist->name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $alert->quantity_input }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $alert->quantity_ordered }}</td>
                                <td class="px-6 py-4 text-sm font-bold">
                                    <span class="@if($alert->discrepancy > 0) text-red-600 @else text-green-600 @endif">
                                        {{ $alert->discrepancy > 0 ? '+' : '' }}{{ $alert->discrepancy }}
                                    </span>
                                    @if($alert->isCritical())
                                        <span class="ml-2 px-2 py-1 bg-red-100 text-red-700 rounded text-xs font-bold">CRITICAL</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="px-3 py-1 rounded-full text-xs font-medium @switch($alert->status)
                                        @case('open')
                                            bg-orange-100 text-orange-800
                                            @break
                                        @case('reviewed')
                                            bg-blue-100 text-blue-800
                                            @break
                                        @case('resolved')
                                            bg-green-100 text-green-800
                                            @break
                                        @case('false_alarm')
                                            bg-gray-100 text-gray-800
                                            @break
                                    @endswitch">
                                        {{ $alert->getStatusLabel() }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <a href="{{ route('admin.medicine-history', $alert->medicine) }}" class="text-cyan-600 hover:text-cyan-900 font-medium">
                                        View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-4 text-center text-sm text-gray-500">No discrepancies found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $discrepancies->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
