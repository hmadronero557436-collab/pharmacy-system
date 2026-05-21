<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\MedicineStock;
use Illuminate\Http\Request;

class StockController extends Controller
{
    // Add stock to an existing medicine
    public function store(Request $request, Medicine $medicine)
    {
        if (!auth()->user()->isPharmacist()) {
            abort(403);
        }

        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
            'expiry_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        MedicineStock::create([
            'medicine_id' => $medicine->id,
            'quantity' => $validated['quantity'],
            'expiry_date' => $validated['expiry_date'],
            'user_id' => auth()->id(),
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('medicines.show', $medicine)
            ->with('success', 'Stock added successfully!');
    }

    // Delete a specific stock
    public function destroy(Medicine $medicine, MedicineStock $stock)
    {
        if (!auth()->user()->isPharmacist()) {
            abort(403);
        }

        // Verify stock belongs to this medicine
        if ($stock->medicine_id !== $medicine->id) {
            abort(404);
        }

        $stock->delete();

        return redirect()->route('medicines.show', $medicine)
            ->with('success', 'Stock deleted successfully!');
    }

    public function edit(Medicine $medicine, MedicineStock $stock)
    {
        if (!auth()->user()->isPharmacist()) {
            abort(403);
        }

        if ($stock->medicine_id !== $medicine->id) {
            abort(404);
        }

        return view('stocks.edit', compact('medicine', 'stock'));
    }

    // Update stock quantity
    public function update(Request $request, Medicine $medicine, MedicineStock $stock)
    {
        if (!auth()->user()->isPharmacist()) {
            abort(403);
        }

        // Verify stock belongs to this medicine
        if ($stock->medicine_id !== $medicine->id) {
            abort(404);
        }

        $validated = $request->validate([
            'quantity' => 'required|integer|min:0',
            'expiry_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $stock->update($validated);

        return redirect()->route('medicines.show', $medicine)
            ->with('success', 'Stock updated successfully!');
    }
}
