@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8 flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ $medicine->name }}</h1>
                <p class="text-gray-600 mt-2">Complete history and documentation</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="text-cyan-600 hover:text-cyan-900 font-medium">
                ← Back to Dashboard
            </a>
        </div>

        <!-- Medicine Information -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Medicine Details</h2>
                @php
                    $latestStock = $medicine->stocks->sortByDesc('expiry_date')->first();
                    $expiryDate = $latestStock?->expiry_date ?? $medicine->expiry_date;
                    $statusLabel = $latestStock?->getStatusLabel() ?? ucfirst($medicine->status ?? 'available');
                    $creator = $medicine->creator;
                @endphp
                <div class="space-y-3">
                    <div>
                        <p class="text-xs text-gray-600 font-medium">Brand</p>
                        <p class="text-sm text-gray-900">{{ $medicine->brand }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-600 font-medium">Category</p>
                        <p class="text-sm text-gray-900">{{ ucwords($medicine->category) }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-600 font-medium">Expiry Date</p>
                        <p class="text-sm text-gray-900">
                            @if($expiryDate)
                                {{ $expiryDate->format('M d, Y') }}
                            @else
                                Unknown
                            @endif
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-600 font-medium">Status</p>
                        <p class="text-sm">
                            <span class="px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                {{ $statusLabel }}
                            </span>
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Added By</h2>
                <div class="space-y-3">
                    <div>
                        <p class="text-xs text-gray-600 font-medium">Pharmacist</p>
                        <p class="text-sm text-gray-900">
                            @if($creator)
                                <a href="{{ route('admin.pharmacist-history', $creator) }}" class="text-cyan-600 hover:text-cyan-900 font-medium">
                                    {{ $creator->name }}
                                </a>
                            @else
                                <span class="text-red-600 font-medium">Pharmacist record missing</span>
                            @endif
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-600 font-medium">Added On</p>
                        <p class="text-sm text-gray-900">{{ $medicine->created_at->format('M d, Y H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-600 font-medium">Email</p>
                        <p class="text-sm text-gray-900">{{ $creator?->email ?? 'Pharmacist record missing' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quantity Tracking -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <p class="text-gray-600 text-sm font-medium">Quantity Input</p>
                <p class="text-4xl font-bold text-blue-600 mt-2">{{ $medicine->quantity }}</p>
                <p class="text-xs text-gray-500 mt-2">Original amount entered</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <p class="text-gray-600 text-sm font-medium">Quantity Ordered</p>
                <p class="text-4xl font-bold text-cyan-600 mt-2">{{ $medicine->quantity_ordered }}</p>
                <p class="text-xs text-gray-500 mt-2">Total ordered</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <p class="text-gray-600 text-sm font-medium">Discrepancy</p>
                @php
                    $discrepancy = $medicine->quantity_ordered - $medicine->quantity;
                    $discrepancyColor = $discrepancy === 0 ? 'text-green-600' : ($discrepancy > 0 ? 'text-red-600' : 'text-orange-600');
                @endphp
                <p class="text-4xl font-bold {{ $discrepancyColor }} mt-2">{{ $discrepancy > 0 ? '+' : '' }}{{ $discrepancy }}</p>
                <p class="text-xs text-gray-500 mt-2">Difference</p>
            </div>
        </div>

        <!-- Orders -->
        @if($medicine->orders->count() > 0)
            <div class="bg-white rounded-lg shadow mb-8">
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-lg font-bold text-gray-900">Order History</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Quantity</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Created By</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Notes</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($medicine->orders as $order)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 text-sm text-gray-900">{{ $order->order_date->format('M d, Y') }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-900 font-bold">{{ $order->quantity_ordered }}</td>
                                    <td class="px-6 py-4 text-sm">
                                        <span class="px-3 py-1 rounded-full text-xs font-medium @switch($order->status)
                                            @case('pending')
                                                bg-yellow-100 text-yellow-800
                                                @break
                                            @case('confirmed')
                                                bg-blue-100 text-blue-800
                                                @break
                                            @case('delivered')
                                                bg-green-100 text-green-800
                                                @break
                                            @case('cancelled')
                                                bg-red-100 text-red-800
                                                @break
                                        @endswitch">
                                            {{ $order->getStatusLabel() }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        @if($order->createdBy)
                                            {{ $order->createdBy->name }}
                                        @else
                                            System
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $order->notes ?? '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        <!-- Discrepancy Alerts -->
        @if($medicine->discrepancyAlerts->count() > 0)
            <div class="bg-white rounded-lg shadow mb-8">
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-lg font-bold text-gray-900">Discrepancy Alerts</h2>
                </div>
                <div class="divide-y divide-gray-200">
                    @foreach($medicine->discrepancyAlerts as $alert)
                        <div class="p-6">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <div class="flex items-center gap-2">
                                        <h3 class="font-bold text-gray-900">
                                            @if($alert->isCritical())
                                                🚨 CRITICAL ALERT
                                            @else
                                                ⚠️ Discrepancy Detected
                                            @endif
                                        </h3>
                                        <span class="px-3 py-1 rounded-full text-xs font-medium @switch($alert->status)
                                            @case('open')
                                                bg-red-100 text-red-800
                                                @break
                                            @case('reviewed')
                                                bg-yellow-100 text-yellow-800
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
                                    </div>
                                    <div class="mt-3 bg-gray-50 rounded p-4">
                                        <div class="grid grid-cols-3 gap-4">
                                            <div>
                                                <p class="text-xs text-gray-600 font-medium">Input</p>
                                                <p class="text-lg font-bold text-gray-900">{{ $alert->quantity_input }}</p>
                                            </div>
                                            <div>
                                                <p class="text-xs text-gray-600 font-medium">Ordered</p>
                                                <p class="text-lg font-bold text-gray-900">{{ $alert->quantity_ordered }}</p>
                                            </div>
                                            <div>
                                                <p class="text-xs text-gray-600 font-medium">Difference</p>
                                                <p class="text-lg font-bold @if($alert->discrepancy > 0) text-red-600 @else text-green-600 @endif">
                                                    {{ $alert->discrepancy > 0 ? '+' : '' }}{{ $alert->discrepancy }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    @if($alert->notes)
                                        <p class="text-sm text-gray-600 mt-3"><strong>Notes:</strong> {{ $alert->notes }}</p>
                                    @endif
                                    <div class="mt-3 flex gap-4 text-xs text-gray-500">
                                        <span>Detected: {{ $alert->created_at->format('M d, Y H:i') }}</span>
                                        @if($alert->reviewed_by)
                                            <span>Reviewed by {{ $alert->reviewedByAdmin->name }}: {{ $alert->reviewed_at->format('M d, Y H:i') }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Attachments -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-lg font-bold text-gray-900">Attachments & Documentation</h2>
            </div>
            
            @if($medicine->attachments->count() > 0)
                <div class="divide-y divide-gray-200">
                    @foreach($medicine->attachments as $attachment)
                        <div class="p-6 hover:bg-gray-50">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <div class="flex items-center gap-2">
                                        <span class="text-xl">📄</span>
                                        <div>
                                            <h3 class="font-bold text-gray-900">{{ $attachment->original_filename }}</h3>
                                            <p class="text-xs text-gray-600 mt-1">
                                                <strong>Type:</strong> {{ $attachment->getTypeLabel() }} | 
                                                <strong>Size:</strong> {{ number_format($attachment->file_size / 1024, 2) }} KB
                                            </p>
                                            @if($attachment->description)
                                                <p class="text-sm text-gray-600 mt-2">{{ $attachment->description }}</p>
                                            @endif
                                            <p class="text-xs text-gray-500 mt-2">
                                                Uploaded by {{ $attachment->uploadedBy->name }} on {{ $attachment->created_at->format('M d, Y H:i') }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex gap-2">
                                    <a href="{{ route('admin.attachment.download', [$medicine, $attachment]) }}" class="px-4 py-2 bg-cyan-50 text-cyan-600 border border-cyan-200 rounded-lg hover:bg-cyan-100 font-medium text-sm transition">
                                        Download
                                    </a>
                                    @if(auth()->user()->isAdmin())
                                        <form action="{{ route('attachments.destroy', $attachment) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-4 py-2 bg-red-50 text-red-600 border border-red-200 rounded-lg hover:bg-red-100 font-medium text-sm transition" onclick="return confirm('Delete this attachment?')">
                                                Delete
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="p-6 text-center text-gray-500">
                    <p class="text-sm">No attachments yet</p>
                </div>
            @endif

            <!-- Add New Attachment -->
            @if(auth()->user()->isAdmin())
                <div class="p-6 border-t border-gray-200 bg-gray-50">
                    <h3 class="font-bold text-gray-900 mb-4">Add New Attachment</h3>
                    <form action="{{ route('attachments.store', $medicine) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Attachment Type</label>
                            <select name="type" class="w-full rounded-lg border border-gray-300 px-4 py-2" required>
                                <option value="">Select type...</option>
                                @foreach(App\Models\MedicineAttachment::getTypes() as $key => $label)
                                    <option value="{{ $key }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">File</label>
                            <input type="file" name="file" class="w-full rounded-lg border border-gray-300 px-4 py-2" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                            <textarea name="description" rows="2" class="w-full rounded-lg border border-gray-300 px-4 py-2 resize-none"></textarea>
                        </div>
                        <button type="submit" class="px-6 py-2 bg-cyan-600 text-white rounded-lg hover:bg-cyan-700 font-medium">
                            Upload Attachment
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
