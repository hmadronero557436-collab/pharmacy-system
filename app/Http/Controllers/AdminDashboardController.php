<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\MedicineStock;
use App\Models\User;
use App\Models\DiscrepancyAlert;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    // Show main admin dashboard
    public function index(Request $request): View
    {
        // Only allow admins
        if (auth()->user()?->role !== 'admin') {
            abort(403);
        }

        // Get statistics
        $totalPharmacists = User::where('role', 'pharmacist')->count();
        $totalMedicines = Medicine::count();
        $openDiscrepancies = DiscrepancyAlert::where('status', 'open')->count();
        $criticalDiscrepancies = DiscrepancyAlert::where('status', 'open')
            ->get()
            ->filter(fn($alert) => $alert->isCritical())
            ->count();

        // Get all pharmacists with their medicine counts and stock totals
        $pharmacists = User::where('role', 'pharmacist')
            ->withCount('medicines')
            ->withCount([
                'medicines as open_discrepancies_count' => function ($query) {
                    $query->whereHas('discrepancyAlerts', function ($q) {
                        $q->where('status', 'open');
                    });
                }
            ])
            ->get()
            ->each(function ($pharmacist) {
                // Calculate total quantity added from stocks
                $pharmacist->total_quantity_added = $pharmacist->medicineStocks()->sum('quantity');
                $pharmacist->total_quantity_ordered = 0; // Deprecated field
            });

        $totalQuantityAdded = MedicineStock::sum('quantity');
        $totalQuantityOrdered = 0; // Deprecated field

        // Get recent activity
        $recentActivity = AuditLog::with('user')
            ->latest()
            ->limit(10)
            ->get();

        // Get open discrepancies
        $recentDiscrepancies = DiscrepancyAlert::with('medicine.pharmacist')
            ->where('status', 'open')
            ->latest()
            ->limit(5)
            ->get();

        // Search / filter for recently added medicines
        $search = $request->input('search');

        $recentMedicines = Medicine::with(['pharmacist', 'stocks'])
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhereHas('pharmacist', function ($query) use ($search) {
                        $query->where('name', 'like', "%{$search}%");
                    });
            })
            ->latest('created_at')
            ->limit(10)
            ->get();

        // Get recently joined pharmacists
        $recentPharmacists = User::where('role', 'pharmacist')
            ->latest('created_at')
            ->limit(5)
            ->get();

        // Get today's stats
        $medicinesAddedToday = Medicine::whereDate('created_at', today())->count();
        $activitiestoday = AuditLog::whereDate('created_at', today())->count();

        // Get total attachments
        $totalAttachments = \App\Models\MedicineAttachment::count();

        // Get expired stocks
        $expiredStocks = MedicineStock::with('medicine', 'user')
            ->where('expiry_date', '<', now()->startOfDay())
            ->orderBy('expiry_date', 'desc')
            ->limit(10)
            ->get();

        // Get expiring soon stocks (within 30 days)
        $expiringSoonStocks = MedicineStock::with('medicine', 'user')
            ->where('expiry_date', '<=', now()->addDays(30))
            ->where('expiry_date', '>', now()->startOfDay())
            ->orderBy('expiry_date', 'asc')
            ->limit(10)
            ->get();

        return view('admin.dashboard', [
            'totalPharmacists' => $totalPharmacists,
            'totalMedicines' => $totalMedicines,
            'openDiscrepancies' => $openDiscrepancies,
            'criticalDiscrepancies' => $criticalDiscrepancies,
            'pharmacists' => $pharmacists,
            'recentActivity' => $recentActivity,
            'recentDiscrepancies' => $recentDiscrepancies,
            'recentMedicines' => $recentMedicines,
            'recentPharmacists' => $recentPharmacists,
            'medicinesAddedToday' => $medicinesAddedToday,
            'activitiestoday' => $activitiestoday,
            'totalAttachments' => $totalAttachments,
            'totalQuantityAdded' => $totalQuantityAdded,
            'totalQuantityOrdered' => $totalQuantityOrdered,
            'expiredStocks' => $expiredStocks,
            'expiringSoonStocks' => $expiringSoonStocks,
        ]);
    }

    // Show discrepancies list
    public function discrepancies(): View
    {
        if (auth()->user()?->role !== 'admin') {
            abort(403);
        }

        $status = request('status', 'open');
        $pharmacistId = request('pharmacist_id');

        $query = DiscrepancyAlert::with('medicine.pharmacist');

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        if ($pharmacistId) {
            $query->whereHas('medicine', function ($q) {
                $q->where('user_id', request('pharmacist_id'));
            });
        }

        $discrepancies = $query->latest()->paginate(15);
        $pharmacists = User::where('role', 'pharmacist')->get();

        return view('admin.discrepancies', [
            'discrepancies' => $discrepancies,
            'pharmacists' => $pharmacists,
            'selectedStatus' => $status,
            'selectedPharmacist' => $pharmacistId,
        ]);
    }

    // Mark discrepancy as reviewed
    public function reviewDiscrepancy(DiscrepancyAlert $alert): \Illuminate\Http\RedirectResponse
    {
        if (auth()->user()?->role !== 'admin') {
            abort(403);
        }

        $alert->update([
            'status' => request('new_status', 'reviewed'),
            'notes' => request('notes'),
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'Discrepancy marked as ' . request('new_status'));
    }

    // Show expired medicines list
    public function expiredMedicines(): View
    {
        if (auth()->user()?->role !== 'admin') {
            abort(403);
        }

        $expiredStocks = MedicineStock::with('medicine', 'user')
            ->where('expiry_date', '<', now()->startOfDay())
            ->orderBy('expiry_date', 'desc')
            ->paginate(20);

        return view('admin.expired-medicines', [
            'expiredStocks' => $expiredStocks,
        ]);
    }
}
