<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    protected $fillable = [
        'user_id',
        'action',
        'model_type',
        'model_id',
        'changes',
        'description',
        'ip_address',
    ];

    protected $casts = [
        'changes' => 'json',
    ];

    // Audit log belongs to a user
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Log an action
    public static function logAction(
        User $user,
        string $action,
        string $modelType,
        ?int $modelId = null,
        ?array $changes = null,
        ?string $description = null
    ): self {
        return self::create([
            'user_id' => $user->id,
            'action' => $action,
            'model_type' => $modelType,
            'model_id' => $modelId,
            'changes' => $changes,
            'description' => $description,
            'ip_address' => request()->ip(),
        ]);
    }

    // Get action descriptions
    public static function getActions(): array
    {
        return [
            'created' => 'Created',
            'updated' => 'Updated',
            'deleted' => 'Deleted',
            'uploaded_attachment' => 'Uploaded Attachment',
            'created_order' => 'Created Order',
            'updated_order' => 'Updated Order',
            'viewed' => 'Viewed',
        ];
    }
}
