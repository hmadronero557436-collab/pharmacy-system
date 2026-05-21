<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\MedicineStock;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $medicineCount = Medicine::count();

        $expiringSoon = MedicineStock::with('medicine')
            ->where('expiry_date', '<=', now()->addDays(30))
            ->where('expiry_date', '>', now()->startOfDay())
            ->get();

        $pharmacistCount = User::where('role', 'pharmacist')->count();
        $pharmacists = User::where('role', 'pharmacist')->get();

        return view('dashboard', compact('medicineCount', 'expiringSoon', 'pharmacistCount', 'pharmacists'));
    }
}
