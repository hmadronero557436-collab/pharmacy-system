@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8 flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Expired Medicines</h1>
                <p class="text-gray-600 mt-2">List of all expired medicine stocks</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="text-cyan-600 hover:text-cyan-900 font-medium">
                ← Back to Dashboard
            </a>
        </div>

        <!-- Expired Stocks Table -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 bg-red-50 border-b border-red-200">
                <h3 class="text-lg font-semibold text-red-900">🚨 Expired Stocks</h3>
            </div>

            @if($expiredStocks->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Medicine</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Expiry Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Days Expired</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Added By</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($expiredStocks as $stock)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $stock->medicine->name }}</div>
                                        <div class="text-sm text-gray-500">{{ $stock->medicine->brand }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $stock->quantity }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $stock->expiry_date->format('M d, Y') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                            {{ now()->diffInDays($stock->expiry_date) }} days ago
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $stock->user?->name ?? 'Pharmacist record missing' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <a href="{{ route('medicines.show', $stock->medicine) }}" class="text-red-600 hover:text-red-900 mr-4">
                                            View Medicine
                                        </a>
                                        <a href="{{ route('admin.pharmacist-history', $stock->user) }}" class="text-cyan-600 hover:text-cyan-900" {{ !$stock->user ? 'style="pointer-events: none; opacity: 0.5;"' : '' }}>
                                            View Pharmacist
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $expiredStocks->links() }}
                </div>
            @else
                <div class="px-6 py-8 text-center">
                    <div class="text-gray-400 text-6xl mb-4">📦</div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">No Expired Stocks</h3>
                    <p class="text-gray-500">All medicine stocks are currently valid.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection