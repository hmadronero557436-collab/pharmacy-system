<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DiscrepancyAlert extends Model
{
    protected $fillable = [
        'medicine_id',
        'quantity_input',
        'quantity_ordered',
        'discrepancy',
        'status',
        'notes',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
    ];

    // Alert belongs to a medicine
    public function medicine(): BelongsTo
    {
        return $this->belongsTo(Medicine::class);
    }

    // Track which admin reviewed it
    public function reviewedByAdmin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    // Get discrepancy statuses
    public static function getStatuses(): array
    {
        return [
            'open' => 'Open',
            'reviewed' => 'Reviewed',
            'resolved' => 'Resolved',
            'false_alarm' => 'False Alarm',
        ];
    }

    // Get human-readable status
    public function getStatusLabel(): string
    {
        return self::getStatuses()[$this->status] ?? $this->status;
    }

    // Check if alert is critical (large discrepancy)
    public function isCritical(): bool
    {
        $discrepancyPercentage = ($this->discrepancy / $this->quantity_input) * 100;
        return $discrepancyPercentage > 20; // 20% or more is critical
    }

    // Create or update discrepancy alert
    public static function checkAndCreate(Medicine $medicine)
    {
        $quantityInput = $medicine->quantity;
        $quantityOrdered = $medicine->quantity_ordered;
        
        if ($quantityInput === 0) {
            return null;
        }

        $discrepancy = $quantityOrdered - $quantityInput;

        if ($discrepancy !== 0) {
            return self::updateOrCreate(
                [
                    'medicine_id' => $medicine->id,
                    'status' => 'open',
                ],
                [
                    'quantity_input' => $quantityInput,
                    'quantity_ordered' => $quantityOrdered,
                    'discrepancy' => $discrepancy,
                ]
            );
        }

        return null;
    }
}
