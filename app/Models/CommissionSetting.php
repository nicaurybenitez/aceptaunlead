<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommissionSetting extends Model
{
    protected $fillable = [
        'junior_per_lead',
        'junior_per_closed',
        'junior_percentage',
        'senior_per_accepted',
        'senior_per_closed',
        'senior_percentage',
    ];

    protected $casts = [
        'junior_per_lead' => 'decimal:2',
        'junior_per_closed' => 'decimal:2',
        'junior_percentage' => 'decimal:2',
        'senior_per_accepted' => 'decimal:2',
        'senior_per_closed' => 'decimal:2',
        'senior_percentage' => 'decimal:2',
    ];

    public static function current(): self
    {
        return self::first() ?? self::create([
            'junior_per_lead' => 5.00,
            'junior_per_closed' => 20.00,
            'junior_percentage' => 0,
            'senior_per_accepted' => 0,
            'senior_per_closed' => 50.00,
            'senior_percentage' => 2.00,
        ]);
    }
}
