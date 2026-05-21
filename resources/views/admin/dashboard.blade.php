@extends('layouts.app')

@section('content')
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-semibold">Admin Dashboard</h2>
            <p class="text-sm text-slate-500">Overview and quick links for administrators.</p>
        </div>
    </div>

    <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <a href="{{ route('admin.discrepancies') ?? '#' }}" class="block rounded-lg bg-white p-6 shadow hover:shadow-md">
            <h3 class="text-lg font-medium">Discrepancies</h3>
            <p class="text-sm text-slate-500 mt-2">Review flagged discrepancies and alerts.</p>
        </a>

        <a href="{{ route('admin.expired-medicines') ?? '#' }}" class="block rounded-lg bg-white p-6 shadow hover:shadow-md">
            <h3 class="text-lg font-medium">Expired Medicines</h3>
            <p class="text-sm text-slate-500 mt-2">Manage expired or recalled items.</p>
        </a>

        <a href="{{ route('admin.pharmacist-history') ?? '#' }}" class="block rounded-lg bg-white p-6 shadow hover:shadow-md">
            <h3 class="text-lg font-medium">Pharmacist Activity</h3>
            <p class="text-sm text-slate-500 mt-2">View pharmacist actions and history.</p>
        </a>
    </div>

@endsection
