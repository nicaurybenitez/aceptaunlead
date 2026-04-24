<?php

namespace App\Models;

use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserRoleEntry extends Model
{
    protected $table = 'role_user';

    protected $fillable = ['user_id', 'role'];

    protected $casts = [
        'role' => UserRole::class,
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
