<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MedicineAttachment extends Model
{
    protected $fillable = [
        'medicine_id',
        'uploaded_by',
        'type',
        'original_filename',
        'file_path',
        'mime_type',
        'file_size',
        'description',
    ];

    // Attachment belongs to a medicine
    public function medicine(): BelongsTo
    {
        return $this->belongsTo(Medicine::class);
    }

    // Track who uploaded it
    public function uploadedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    // Get attachment types for dropdown
    public static function getTypes(): array
    {
        return [
            'invoice' => 'Invoice',
            'receipt' => 'Receipt',
            'proof_of_delivery' => 'Proof of Delivery',
            'support_doc' => 'Supporting Document',
            'other' => 'Other',
        ];
    }

    // Get human-readable type
    public function getTypeLabel(): string
    {
        return self::getTypes()[$this->type] ?? $this->type;
    }
}
