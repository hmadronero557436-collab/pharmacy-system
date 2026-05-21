<?php

namespace App\Services;

use App\Models\Medicine;
use App\Models\DiscrepancyAlert;
use App\Models\AuditLog;

class DiscrepancyDetectionService
{
    /**
     * Check and create discrepancy alert when medicine quantity changes
     */
    public static function checkQuantity(Medicine $medicine): ?DiscrepancyAlert
    {
        return DiscrepancyAlert::checkAndCreate($medicine);
    }

    /**
     * Get discrepancy summary for a pharmacist
     */
    public static function getPharmacistSummary(int $pharmacistId): array
    {
        $medicines = Medicine::where('user_id', $pharmacistId)->get();
        
        $totalDiscrepancies = 0;
        $criticalDiscrepancies = 0;
        $totalInput = 0;
        $totalOrdered = 0;

        foreach ($medicines as $medicine) {
            if ($medicine->hasOpenDiscrepancies()) {
                $alert = $medicine->latestDiscrepancy();
                $totalDiscrepancies++;
                $totalInput += $alert->quantity_input;
                $totalOrdered += $alert->quantity_ordered;

                if ($alert->isCritical()) {
                    $criticalDiscrepancies++;
                }
            }
        }

        return [
            'total_discrepancies' => $totalDiscrepancies,
            'critical_discrepancies' => $criticalDiscrepancies,
            'total_input' => $totalInput,
            'total_ordered' => $totalOrdered,
            'total_difference' => $totalOrdered - $totalInput,
        ];
    }

    /**
     * Auto-resolve discrepancies if input equals ordered
     */
    public static function autoResolveIfMatching(Medicine $medicine): void
    {
        if ($medicine->quantity === $medicine->quantity_ordered) {
            DiscrepancyAlert::where('medicine_id', $medicine->id)
                ->where('status', 'open')
                ->update([
                    'status' => 'resolved',
                    'notes' => 'Auto-resolved: quantities now match',
                ]);
        }
    }
}
