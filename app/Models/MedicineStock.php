<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MedicineStock extends Model
{
    protected $fillable = [
        'medicine_id',
        'quantity',
        'expiry_date',
        'user_id',
        'notes',
    ];

    protected $casts = [
        'expiry_date' => 'date',
    ];

    // Stock belongs to a medicine
    public function medicine(): BelongsTo
    {
        return $this->belongsTo(Medicine::class);
    }

    // Stock belongs to a user (pharmacist who added it)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Check if stock is expired
    public function isExpired(): bool
    {
        return $this->expiry_date < now()->startOfDay();
    }

    // Check if stock is expiring soon (within 30 days)
    public function isExpiringSoon(): bool
    {
        return !$this->isExpired() && $this->expiry_date <= now()->addDays(30);
    }

    // Get status label
    public function getStatusLabel(): string
    {
        if ($this->isExpired()) {
            return 'Expired';
        } elseif ($this->isExpiringSoon()) {
            return 'Expiring Soon';
        }
        return 'Good';
    }

    // Get status badge class
    public function getStatusBadgeClass(): string
    {
        if ($this->isExpired()) {
            return 'bg-red-100 text-red-800';
        } elseif ($this->isExpiringSoon()) {
            return 'bg-yellow-100 text-yellow-800';
        }
        return 'bg-green-100 text-green-800';
    }
}
