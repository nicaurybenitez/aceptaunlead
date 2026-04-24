<?php

namespace App\Models;

use App\Enums\EventType;
use App\Enums\LeadStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lead extends Model
{
    use HasUuids;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'company_name',
        'industry',
        'city',
        'contact_name',
        'contact_phone',
        'contact_email',
        'status',
        'appointment_date',
        'appointment_time',
        'final_ticket',
        'junior_id',
        'senior_id',
    ];

    protected $casts = [
        'status' => LeadStatus::class,
        'final_ticket' => 'decimal:2',
        'appointment_date' => 'date',
        'appointment_time' => 'datetime:H:i',
    ];

    /**
     * Get the ticket amount to use for commissions
     */
    public function getTicketForCommission(): float
    {
        return $this->final_ticket ?? 0;
    }

    public function junior(): BelongsTo
    {
        return $this->belongsTo(User::class, 'junior_id');
    }

    public function senior(): BelongsTo
    {
        return $this->belongsTo(User::class, 'senior_id');
    }

    public function notes(): HasMany
    {
        return $this->hasMany(LeadNote::class)->orderBy('created_at', 'desc');
    }

    public function events(): HasMany
    {
        return $this->hasMany(LeadEvent::class)->orderBy('created_at', 'desc');
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class)->orderBy('scheduled_at', 'asc');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(LeadEvent::class)
            ->where('event_type', EventType::FILE_UPLOAD)
            ->whereNotNull('file_path')
            ->orderBy('created_at', 'desc');
    }

    public function logEvent(string $type, ?string $filePath = null, ?array $metadata = null, ?string $documentType = null): LeadEvent
    {
        return $this->events()->create([
            'event_type' => $type,
            'actor_id' => auth()->id(),
            'file_path' => $filePath,
            'document_type' => $documentType,
            'metadata' => $metadata,
        ]);
    }

    public function isAvailable(): bool
    {
        return $this->status === LeadStatus::DISPONIBLE && is_null($this->senior_id);
    }
}
