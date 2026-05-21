<?php

namespace App\Observers;

use App\Models\Medicine;
use App\Models\AuditLog;

class MedicineObserver
{
    /**
     * Handle the Medicine "created" event.
     */
    public function created(Medicine $medicine): void
    {
        // Log the creation
        if (auth()->check()) {
            AuditLog::logAction(
                auth()->user(),
                'created',
                'Medicine',
                $medicine->id,
                null,
                "Created medicine: {$medicine->name}"
            );
        }
    }

    /**
     * Handle the Medicine "updated" event.
     */
    public function updated(Medicine $medicine): void
    {
        // Log what changed
        if (auth()->check()) {
            $changes = $medicine->getChanges();
            
            AuditLog::logAction(
                auth()->user(),
                'updated',
                'Medicine',
                $medicine->id,
                $changes,
                "Updated medicine: {$medicine->name}"
            );
        }
    }

    /**
     * Handle the Medicine "deleted" event.
     */
    public function deleted(Medicine $medicine): void
    {
        if (auth()->check()) {
            AuditLog::logAction(
                auth()->user(),
                'deleted',
                'Medicine',
                $medicine->id,
                null,
                "Deleted medicine: {$medicine->name}"
            );
        }
    }
}
