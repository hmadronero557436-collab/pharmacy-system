@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-4xl font-bold text-center text-blue-600 mb-8">💊 Medicine Inventory</h1>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    @auth
        @if(auth()->user()->isPharmacist())
            <div class="mb-6">
                <a href="{{ route('medicines.create') }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg shadow-md transition duration-300">➕ Add New Medicine</a>
            </div>
        @endif
    @endauth

    @if($expiringSoon->count() > 0)
        <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 mb-6">
            <h3 class="font-bold">⚠️ Stocks Expiring Soon (within 30 days)</h3>
            <ul class="mt-2">
                @foreach($expiringSoon as $stock)
                    <li>{{ $stock->medicine->name }} ({{ $stock->medicine->brand }}) - {{ $stock->quantity }} units - Expires: {{ $stock->expiry_date->format('M d, Y') }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($expired->count() > 0)
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6">
            <h3 class="font-bold">🚨 Expired Stocks</h3>
            <ul class="mt-2">
                @foreach($expired as $stock)
                    <li>{{ $stock->medicine->name }} ({{ $stock->medicine->brand }}) - {{ $stock->quantity }} units - Expired on: {{ $stock->expiry_date->format('M d, Y') }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-blue-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Brand</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Quantity</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stocks</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($medicines as $medicine)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $medicine->name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $medicine->brand }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ ucwords($medicine->category) }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">{{ $medicine->getTotalQuantity() }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $medicine->stocks->count() }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @php
                            $hasExpired = $medicine->stocks()->where('expiry_date', '<', now()->startOfDay())->exists();
                            $hasExpiringSoon = $medicine->stocks()->where('expiry_date', '<=', now()->addDays(30))->where('expiry_date', '>', now()->startOfDay())->exists();
                            $hasGood = $medicine->stocks()->where('expiry_date', '>', now()->addDays(30))->exists();
                        @endphp
                        @if($hasExpired && !$hasGood && !$hasExpiringSoon)
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Expired</span>
                        @elseif($hasExpiringSoon || ($hasExpired && $hasExpiringSoon))
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Expiring Soon</span>
                        @elseif($hasGood)
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Good</span>
                        @else
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">No Stocks</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <a href="{{ route('medicines.show', $medicine) }}" class="text-green-600 hover:text-green-900 mr-4">View</a>
                        @if(auth()->user()->isPharmacist())
                            <a href="{{ route('medicines.edit', $medicine) }}" class="text-blue-600 hover:text-blue-900 mr-4">Edit</a>
                            <a href="{{ route('medicines.confirm-delete', $medicine) }}" class="text-red-600 hover:text-red-900">Delete</a>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection