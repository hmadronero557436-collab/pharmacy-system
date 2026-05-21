@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="rounded-[1.75rem] bg-slate-50 p-8 shadow-2xl ring-1 ring-slate-200/60">
        <h1 class="text-3xl font-semibold text-slate-900 mb-6">Edit Stock Batch</h1>

        @if ($errors->any())
            <div class="mb-6 rounded-3xl bg-red-50 p-4 text-sm text-red-700 ring-1 ring-red-200">
                <p class="font-semibold">Please fix the following errors:</p>
                <ul class="mt-2 list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('stocks.update', [$medicine, $stock]) }}" method="POST" class="space-y-6">
            @csrf
            @method('PATCH')

            <div class="grid gap-6 sm:grid-cols-3">
                <div>
                    <label for="quantity" class="block text-sm font-medium text-slate-700">Quantity</label>
                    <input type="number" id="quantity" name="quantity" value="{{ old('quantity', $stock->quantity) }}" class="mt-1 block w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm shadow-sm focus:border-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-200" required min="0">
                </div>
                <div>
                    <label for="expiry_date" class="block text-sm font-medium text-slate-700">Expiry Date</label>
                    <input type="date" id="expiry_date" name="expiry_date" value="{{ old('expiry_date', $stock->expiry_date?->format('Y-m-d')) }}" class="mt-1 block w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm shadow-sm focus:border-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-200" required>
                </div>
                <div>
                    <label for="notes" class="block text-sm font-medium text-slate-700">Notes (Optional)</label>
                    <input type="text" id="notes" name="notes" value="{{ old('notes', $stock->notes) }}" class="mt-1 block w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm shadow-sm focus:border-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-200" placeholder="Batch details or comments">
                </div>
            </div>

            <div class="flex justify-between items-center">
                <a href="{{ route('medicines.show', $medicine) }}" class="inline-flex items-center rounded-full border border-slate-300 bg-white px-6 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">Cancel</a>
                <button type="submit" class="inline-flex items-center rounded-full bg-cyan-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-cyan-600/20 transition hover:bg-cyan-500">Update Stock</button>
            </div>
        </form>
    </div>
</div>
@endsection