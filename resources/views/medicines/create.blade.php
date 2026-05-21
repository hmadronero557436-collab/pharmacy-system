@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="rounded-[1.75rem] bg-slate-50 p-8 shadow-2xl ring-1 ring-slate-200/60">
        <h1 class="text-3xl font-semibold text-slate-900 mb-6">Add New Medicine</h1>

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

        <form action="{{ route('medicines.store') }}" method="POST" class="space-y-6">
            @csrf

            <div class="grid gap-6 sm:grid-cols-2">
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700">Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" class="mt-1 block w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm shadow-sm focus:border-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-200" required>
                </div>

                <div>
                    <label for="brand" class="block text-sm font-medium text-slate-700">Brand</label>
                    <input type="text" id="brand" name="brand" value="{{ old('brand') }}" class="mt-1 block w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm shadow-sm focus:border-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-200" required>
                </div>
            </div>

            <div class="grid gap-6 sm:grid-cols-2">
                <div>
                    <label for="category" class="block text-sm font-medium text-slate-700">Category</label>
                    <input type="text" id="category" name="category" value="{{ old('category') }}" list="categoryList" class="mt-1 block w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm shadow-sm focus:border-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-200" placeholder="Type or select a category" required>
                    <datalist id="categoryList">
                        <option value="Antibiotic">
                        <option value="Painkiller">
                        <option value="Vitamin">
                        <option value="Cold & Flu">
                        <option value="Allergy">
                        <option value="Digestion">
                        <option value="Diabetes">
                        <option value="Blood Pressure">
                        <option value="Fever">
                        <option value="Cough">
                        <option value="General Pain">
                        <option value="Headache">
                        <option value="Back Pain">
                        <option value="Arthritis">
                        <option value="Muscle Pain">
                        <option value="Nerve Pain">
                        <option value="Joint Pain">
                        <option value="Menstrual Pain">
                        <option value="Dental Pain">
                        <option value="Chronic Pain">
                        <option value="Acute Pain">
                    </datalist>
                </div>

                <div>
                    <label for="quantity" class="block text-sm font-medium text-slate-700">Initial Quantity</label>
                    <input type="number" id="quantity" name="quantity" value="{{ old('quantity') }}" class="mt-1 block w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm shadow-sm focus:border-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-200" required min="1">
                </div>
            </div>

            <div>
                <label for="expiry_date" class="block text-sm font-medium text-slate-700">Initial Expiry Date</label>
                <input type="date" id="expiry_date" name="expiry_date" value="{{ old('expiry_date') }}" class="mt-1 block w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm shadow-sm focus:border-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-200" required>
            </div>

            <div class="flex justify-between items-center">
                <a href="{{ route('medicines.index') }}" class="inline-flex items-center justify-center rounded-full border border-slate-300 bg-white px-6 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">Cancel</a>
                <button type="submit" class="inline-flex items-center justify-center rounded-full bg-cyan-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-cyan-600/20 transition hover:bg-cyan-500">Save Medicine</button>
            </div>
        </form>
    </div>
</div>
@endsection
