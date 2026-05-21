@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="rounded-[1.75rem] bg-slate-50 p-8 shadow-2xl ring-1 ring-slate-200/60">
        <h1 class="text-3xl font-semibold text-slate-900 mb-6">Edit Medicine</h1>

        <form action="{{ route('medicines.update', $medicine) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid gap-6 sm:grid-cols-2">
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700">Name</label>
                    <input type="text" id="name" name="name" value="{{ $medicine->name }}" class="mt-1 block w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm shadow-sm focus:border-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-200" required>
                </div>

                <div>
                    <label for="brand" class="block text-sm font-medium text-slate-700">Brand</label>
                    <input type="text" id="brand" name="brand" value="{{ $medicine->brand }}" class="mt-1 block w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm shadow-sm focus:border-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-200" required>
                </div>
            </div>

            <div class="grid gap-6 sm:grid-cols-2">
                <div>
                    <label for="category" class="block text-sm font-medium text-slate-700">Category</label>
                    <select id="category" name="category" class="mt-1 block w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm shadow-sm focus:border-cyan-500 focus:outline-none focus:ring-2 focus:ring-cyan-200" required>
                        <option value="">Select a category</option>
                        <option value="fever" {{ $medicine->category === 'fever' ? 'selected' : '' }}>Fever</option>
                        <option value="cough" {{ $medicine->category === 'cough' ? 'selected' : '' }}>Cough</option>
                        <optgroup label="Pain types">
                            <option value="pain" {{ $medicine->category === 'pain' ? 'selected' : '' }}>General Pain</option>
                            <option value="headache" {{ $medicine->category === 'headache' ? 'selected' : '' }}>Headache</option>
                            <option value="back pain" {{ $medicine->category === 'back pain' ? 'selected' : '' }}>Back Pain</option>
                            <option value="arthritis" {{ $medicine->category === 'arthritis' ? 'selected' : '' }}>Arthritis</option>
                            <option value="muscle pain" {{ $medicine->category === 'muscle pain' ? 'selected' : '' }}>Muscle Pain</option>
                            <option value="nerve pain" {{ $medicine->category === 'nerve pain' ? 'selected' : '' }}>Nerve Pain</option>
                            <option value="joint pain" {{ $medicine->category === 'joint pain' ? 'selected' : '' }}>Joint Pain</option>
                            <option value="menstrual pain" {{ $medicine->category === 'menstrual pain' ? 'selected' : '' }}>Menstrual Pain</option>
                            <option value="dental pain" {{ $medicine->category === 'dental pain' ? 'selected' : '' }}>Dental Pain</option>
                            <option value="chronic pain" {{ $medicine->category === 'chronic pain' ? 'selected' : '' }}>Chronic Pain</option>
                            <option value="acute pain" {{ $medicine->category === 'acute pain' ? 'selected' : '' }}>Acute Pain</option>
                        </optgroup>
                    </select>
                </div>
            </div>

            <div class="flex justify-end gap-4">
                <a href="{{ route('medicines.show', $medicine) }}" class="inline-flex items-center rounded-full border border-slate-300 bg-white px-6 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">Cancel</a>
                <button type="submit" class="inline-flex items-center rounded-full bg-cyan-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-cyan-600/20 transition hover:bg-cyan-500">Update Medicine</button>
            </div>
        </form>
    </div>
</div>
@endsection