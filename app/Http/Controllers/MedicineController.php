<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\MedicineStock;
use Illuminate\Http\Request;
use Carbon\Carbon;

class MedicineController extends Controller
{
    public function index()
    {
        $medicines = Medicine::with('stocks')->get();

        // Get stocks expiring soon
        $expiringSoon = MedicineStock::where('expiry_date', '<=', Carbon::now()->addDays(30))
            ->where('expiry_date', '>', Carbon::now()->startOfDay())
            ->get();

        // Get expired stocks
        $expired = MedicineStock::where('expiry_date', '<', Carbon::now()->startOfDay())->get();

        return view('medicines.index', compact('medicines', 'expiringSoon', 'expired'));
    }

    public function create()
    {
        if (!auth()->user()->isPharmacist()) {
            abort(403);
        }

        return view('medicines.create');
    }

    public function store(Request $request)
    {
        if (!auth()->user()->isPharmacist()) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string',
            'brand' => 'required|string',
            'category' => 'required|string',
            'expiry_date' => 'required|date',
            'quantity' => 'required|integer|min:1',
        ]);

        // Create medicine
        $medicine = Medicine::create([
            'name' => $validated['name'],
            'brand' => $validated['brand'],
            'category' => $validated['category'],
            'user_id' => auth()->id(),
        ]);

        // Create first stock
        MedicineStock::create([
            'medicine_id' => $medicine->id,
            'quantity' => $validated['quantity'],
            'expiry_date' => $validated['expiry_date'],
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('medicines.show', $medicine)
            ->with('success', 'Medicine added successfully!');
    }

    public function show(Medicine $medicine)
    {
        $medicine->load('stocks.user');
        return view('medicines.show', compact('medicine'));
    }

    public function edit(Medicine $medicine)
    {
        if (!auth()->user()->isPharmacist()) {
            abort(403);
        }

        $medicine->load('stocks');
        return view('medicines.edit', compact('medicine'));
    }

    public function confirmDelete(Medicine $medicine)
    {
        if (!auth()->user()->isPharmacist()) {
            abort(403);
        }

        return view('medicines.confirm-delete', compact('medicine'));
    }

    public function update(Request $request, Medicine $medicine)
    {
        if (!auth()->user()->isPharmacist()) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string',
            'brand' => 'required|string',
            'category' => 'required|string',
        ]);

        $medicine->update($validated);

        return redirect()->route('medicines.show', $medicine)
            ->with('success', 'Medicine updated successfully!');
    }

    public function destroy(Medicine $medicine)
    {
        if (!auth()->user()->isPharmacist()) {
            abort(403);
        }

        $medicine->delete();

        return redirect()->route('medicines.index')
            ->with('success', 'Medicine deleted successfully!');
    }
}