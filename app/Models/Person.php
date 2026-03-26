<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Person extends Model
{
    protected $fillable = [
        'name',
        'role',
        'active',
    ];

    protected function casts(): array
    {
        return [
            'active' => 'boolean',
        ];
    }

    public function schedulesAsAssignments(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    /**
     * Funções de reunião em que esta pessoa não deve ser designada.
     */
    public function blockedMeetingRoles(): BelongsToMany
    {
        return $this->belongsToMany(MeetingRole::class, 'person_meeting_role_block')
            ->withTimestamps();
    }
}
