@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-4xl font-bold text-center text-blue-600 mb-8">💊 Medicine Details</h1>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Medicine Info -->
        <div class="lg:col-span-2 bg-white shadow-lg rounded-lg p-6">
            <h2 class="text-2xl font-bold mb-4">{{ $medicine->name }}</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <strong>Brand:</strong> {{ $medicine->brand }}
                </div>
                <div>
                    <strong>Category:</strong> {{ ucwords($medicine->category) }}
                </div>
                <div>
                    <strong>Total Quantity:</strong> {{ $medicine->getTotalQuantity() }} units
                </div>
            </div>

            @if(auth()->user()->isPharmacist())
                <div class="mt-6 flex items-center gap-3">
                    <a href="{{ route('medicines.edit', $medicine) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg shadow-md transition duration-300">Edit Medicine</a>
                    <a href="{{ route('medicines.confirm-delete', $medicine) }}" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-lg shadow-md transition duration-300">Delete Medicine</a>
                </div>
            @endif
        </div>

        <!-- Quick Stats -->
        <div class="bg-white shadow-lg rounded-lg p-6">
            <h3 class="text-lg font-semibold mb-4">Stock Summary</h3>
            <div class="space-y-2">
                <div class="flex justify-between">
                    <span>Good Stocks:</span>
                    <span class="font-semibold">{{ $medicine->stocks()->where('expiry_date', '>', now()->addDays(30))->count() }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Expiring Soon:</span>
                    <span class="font-semibold text-yellow-600">{{ $medicine->stocks()->where('expiry_date', '<=', now()->addDays(30))->where('expiry_date', '>', now()->startOfDay())->count() }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Expired:</span>
                    <span class="font-semibold text-red-600">{{ $medicine->stocks()->where('expiry_date', '<', now()->startOfDay())->count() }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Stocks Table -->
    <div class="bg-white shadow-lg rounded-lg overflow-hidden mb-8">
        <div class="px-6 py-4 bg-blue-50 border-b border-blue-200">
            <h3 class="text-lg font-semibold text-blue-900">📦 Stocks</h3>
        </div>

        @if($medicine->stocks->count() > 0)
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Expiry Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Notes</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Added By</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($medicine->stocks as $stock)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $stock->quantity }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $stock->expiry_date->format('M d, Y') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-3 inline-flex text-xs leading-5 font-semibold rounded-full {{ $stock->getStatusBadgeClass() }}">
                                    {{ $stock->getStatusLabel() }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $stock->notes ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $stock->user?->name ?? 'N/A' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                @if(auth()->user()->isPharmacist())
                                    <a href="{{ route('stocks.edit', [$medicine, $stock]) }}" class="text-blue-600 hover:text-blue-900 mr-4">Edit</a>
                                    <form action="{{ route('stocks.destroy', [$medicine, $stock]) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Are you sure you want to delete this stock?')">Delete</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="px-6 py-4 text-gray-500">
                No stocks available for this medicine.
            </div>
        @endif
    </div>

    <!-- Add Stock Form (Pharmacist Only) -->
    @if(auth()->user()->isPharmacist())
        <div class="bg-white shadow-lg rounded-lg p-6 mb-8">
            <h3 class="text-lg font-semibold mb-4">➕ Add New Stock</h3>
            
            @if($errors->any())
                <div class="mb-4 rounded bg-red-50 p-4 text-sm text-red-700">
                    <p class="font-semibold">Please fix the following errors:</p>
                    <ul class="mt-2 list-disc space-y-1 pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('stocks.store', $medicine) }}" method="POST" class="space-y-4">
                @csrf

                <div class="grid gap-4 sm:grid-cols-3">
                    <div>
                        <label for="quantity" class="block text-sm font-medium text-gray-700">Quantity</label>
                        <input type="number" id="quantity" name="quantity" value="{{ old('quantity') }}" class="mt-1 block w-full rounded border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500" required min="1">
                    </div>
                    <div>
                        <label for="expiry_date" class="block text-sm font-medium text-gray-700">Expiry Date</label>
                        <input type="date" id="expiry_date" name="expiry_date" value="{{ old('expiry_date') }}" class="mt-1 block w-full rounded border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500" required>
                    </div>
                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700">Notes (Optional)</label>
                        <input type="text" id="notes" name="notes" value="{{ old('notes') }}" class="mt-1 block w-full rounded border border-gray-300 px-3 py-2 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500" placeholder="e.g., batch #123">
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-6 rounded-lg shadow-md transition duration-300">Add Stock</button>
                </div>
            </form>
        </div>
    @endif

    <div>
        <a href="{{ route('medicines.index') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg shadow-md transition duration-300">Back to List</a>
    </div>
</div>
@endsection