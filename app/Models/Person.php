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
     * Funções de reunião que esta pessoa pode exercer.
     */
    public function meetingRolePrivileges(): BelongsToMany
    {
        return $this->belongsToMany(MeetingRole::class, 'person_meeting_role_privilege')
            ->withTimestamps();
    }
}
