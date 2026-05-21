<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\DiscrepancyAlert;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PharmacistHistoryController extends Controller
{
    // Show individual pharmacist's medicines and activity
    public function show(Request $request, User $pharmacist): View
    {
        if (auth()->user()?->role !== 'admin') {
            abort(403);
        }

        if ($pharmacist->role !== 'pharmacist') {
            abort(404);
        }

        $search = $request->input('search');
        $sort = $request->input('sort', 'recent');

        // Get pharmacist's medicines with relationships
        $medicines = $pharmacist->medicines()
            ->with('attachments', 'orders', 'discrepancyAlerts', 'stocks')
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->when($sort === 'alpha', fn($query) => $query->orderBy('name', 'asc'))
            ->when($sort === 'oldest', fn($query) => $query->orderBy('created_at', 'asc'))
            ->when($sort === 'recent', fn($query) => $query->orderBy('created_at', 'desc'))
            ->paginate(10);

        // Get pharmacist's activity log
        $activityLog = AuditLog::where('user_id', $pharmacist->id)
            ->latest()
            ->paginate(10);

        // Get statistics
        $totalMedicinesAdded = $pharmacist->medicines()->count();
        // Calculate total quantity from stocks added by this pharmacist
        $totalQuantityAdded = $pharmacist->medicineStocks()->sum('quantity');
        $totalStockEntries = $pharmacist->medicineStocks()->count();
        $totalQuantityOrdered = 0; // Quantity ordered is now tracked in MedicineOrder, not here
        $openDiscrepancies = $pharmacist->getOpenDiscrepanciesCount();
        $totalDiscrepancyAmount = DiscrepancyAlert::whereHas('medicine', function ($query) use ($pharmacist) {
            $query->where('user_id', $pharmacist->id);
        })->where('status', 'open')->sum('discrepancy');
        $totalAttachments = $pharmacist->medicines()
            ->withCount('attachments')
            ->get()
            ->sum('attachments_count');

        return view('admin.pharmacist-history', [
            'pharmacist' => $pharmacist,
            'medicines' => $medicines,
            'activityLog' => $activityLog,
            'totalMedicinesAdded' => $totalMedicinesAdded,
            'totalQuantityAdded' => $totalQuantityAdded,
            'totalStockEntries' => $totalStockEntries,
            'totalQuantityOrdered' => $totalQuantityOrdered,
            'openDiscrepancies' => $openDiscrepancies,
            'totalDiscrepancyAmount' => $totalDiscrepancyAmount,
            'totalAttachments' => $totalAttachments,
        ]);
    }
}
