<?php

namespace App\Models;

use App\Enums\ProspectStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Prospect extends Model
{
    use HasUuids;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'setter_id',
        'company_name',
        'industry',
        'city',
        'contact_name',
        'contact_phone',
        'contact_email',
        'status',
        'last_note',
        'call_attempts',
        'last_contacted_at',
        'converted_lead_id',
        'import_batch',
    ];

    protected $casts = [
        'status' => ProspectStatus::class,
        'last_contacted_at' => 'datetime',
        'call_attempts' => 'integer',
    ];

    public function setter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'setter_id');
    }

    public function convertedLead(): BelongsTo
    {
        return $this->belongsTo(Lead::class, 'converted_lead_id');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(ProspectLog::class)->orderBy('created_at', 'desc');
    }

    public function isConverted(): bool
    {
        return $this->status === ProspectStatus::CONVERTIDO;
    }
}
