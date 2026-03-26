<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MeetingRoleSlot extends Model
{
    protected $fillable = [
        'meeting_role_id',
        'name',
        'quantity',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
        ];
    }

    public function meetingRole(): BelongsTo
    {
        return $this->belongsTo(MeetingRole::class);
    }

    public function allowedRoles(): HasMany
    {
        return $this->hasMany(SlotAllowedRole::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }
}
