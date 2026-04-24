<?php

namespace App\Models;

use App\Enums\DocumentType;
use App\Enums\EventType;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeadEvent extends Model
{
    use HasUuids;

    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'lead_id',
        'event_type',
        'actor_id',
        'file_path',
        'document_type',
        'metadata',
    ];

    protected $casts = [
        'event_type' => EventType::class,
        'document_type' => DocumentType::class,
        'metadata' => 'array',
        'created_at' => 'datetime',
    ];

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
