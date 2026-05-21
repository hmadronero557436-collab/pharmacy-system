<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MedicineOrder extends Model
{
    protected $fillable = [
        'medicine_id',
        'quantity_ordered',
        'order_date',
        'status',
        'created_by',
        'notes',
    ];

    protected $casts = [
        'order_date' => 'date',
    ];

    // Order belongs to a medicine
    public function medicine(): BelongsTo
    {
        return $this->belongsTo(Medicine::class);
    }

    // Track who created the order
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Get order statuses for dropdown
    public static function getStatuses(): array
    {
        return [
            'pending' => 'Pending',
            'confirmed' => 'Confirmed',
            'delivered' => 'Delivered',
            'cancelled' => 'Cancelled',
        ];
    }

    // Get human-readable status
    public function getStatusLabel(): string
    {
        return self::getStatuses()[$this->status] ?? $this->status;
    }
}
