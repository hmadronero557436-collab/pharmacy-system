<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Medicine extends Model
{
    protected $fillable = [
        'name',
        'brand',
        'category',
        'user_id',
    ];

    protected $casts = [
        'expiry_date' => 'date',
    ];

    // A medicine was added by a pharmacist (user)
    public function pharmacist(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // A medicine has many attachments (invoices, receipts, etc.)
    public function attachments(): HasMany
    {
        return $this->hasMany(MedicineAttachment::class);
    }

    // A medicine has many orders
    public function orders(): HasMany
    {
        return $this->hasMany(MedicineOrder::class);
    }

    // A medicine may have discrepancy alerts
    public function discrepancyAlerts(): HasMany
    {
        return $this->hasMany(DiscrepancyAlert::class);
    }

    // A medicine has many stocks (batches with different expiry dates)
    public function stocks(): HasMany
    {
        return $this->hasMany(MedicineStock::class);
    }

    // Get total quantity across all stocks
    public function getTotalQuantity(): int
    {
        return $this->stocks()->sum('quantity');
    }

    // Get the user who created this medicine, fallback to the first stock user if needed
    public function getCreatorAttribute()
    {
        // First, try to get from loaded pharmacist relationship
        if ($this->relationLoaded('pharmacist') && $this->pharmacist) {
            return $this->pharmacist;
        }

        // Then try user_id
        if ($this->user_id) {
            $user = User::find($this->user_id);
            if ($user) {
                return $user;
            }
        }

        // Finally, try to get from first stock
        if ($this->relationLoaded('stocks') && $this->stocks->count()) {
            $stock = $this->stocks->sortByDesc('created_at')->first();
            if ($stock && $stock->user) {
                return $stock->user;
            }
        }

        return null;
    }

    // Get expired stocks
    public function getExpiredStocks()
    {
        return $this->stocks()->where('expiry_date', '<', now()->startOfDay())->get();
    }

    // Get latest discrepancy alert if any
    public function latestDiscrepancy()
    {
        if ($this->relationLoaded('discrepancyAlerts')) {
            return $this->discrepancyAlerts->sortByDesc('created_at')->first();
        }

        return $this->discrepancyAlerts()->latest()->first();
    }

    // Check if medicine has unresolved discrepancies
    public function hasOpenDiscrepancies(): bool
    {
        if ($this->relationLoaded('discrepancyAlerts')) {
            return $this->discrepancyAlerts->contains('status', 'open');
        }

        return $this->discrepancyAlerts()->where('status', 'open')->exists();
    }

    public function getEffectsAttribute(): string
    {
        $painCategories = [
            'pain',
            'headache',
            'back pain',
            'arthritis',
            'muscle pain',
            'nerve pain',
            'joint pain',
            'menstrual pain',
            'dental pain',
            'chronic pain',
            'acute pain',
        ];

        if (in_array($this->category, $painCategories, true)) {
            return 'Relieves mild to moderate pain and supports overall comfort.';
        }

        return match ($this->category) {
            'fever' => 'Helps reduce fever and relieve body aches while supporting hydration.',
            'cough' => 'Soothes the throat and helps ease cough symptoms for clearer breathing.',
            default => 'Formulated to support your wellness with targeted symptom relief.',
        };
    }
}