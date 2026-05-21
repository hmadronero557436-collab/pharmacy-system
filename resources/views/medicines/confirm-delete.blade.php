@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="rounded-[1.75rem] bg-white p-8 shadow-2xl ring-1 ring-slate-200/60">
        <h1 class="text-3xl font-semibold text-slate-900 mb-4">Delete Medicine</h1>
        <p class="text-sm text-gray-600 mb-6">You are about to permanently remove this medicine record and all related stock batches from the system.</p>

        <div class="rounded-3xl bg-red-50 p-6 border border-red-200 mb-6">
            <p class="text-red-800 font-semibold">Warning: This action is irreversible.</p>
            <p class="mt-2 text-sm text-red-700">Medicine name: <span class="font-semibold text-red-900">{{ $medicine->name }}</span></p>
            <p class="mt-2 text-sm text-gray-700">All associated stock data will also be deleted.</p>
        </div>

        <form action="{{ route('medicines.destroy', $medicine) }}" method="POST" class="space-y-4">
            @csrf
            @method('DELETE')

            <div class="flex flex-col gap-3 sm:flex-row sm:justify-between">
                <a href="{{ route('medicines.show', $medicine) }}" class="inline-flex items-center justify-center rounded-full border border-slate-300 bg-white px-6 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">Cancel</a>
                <button type="submit" class="inline-flex items-center justify-center rounded-full bg-red-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-red-600/20 transition hover:bg-red-500">Confirm Delete</button>
            </div>
        </form>
    </div>
</div>
@endsection