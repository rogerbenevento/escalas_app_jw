<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MeetingRole extends Model
{
    protected $fillable = [
        'name',
    ];

    public function slots(): HasMany
    {
        return $this->hasMany(MeetingRoleSlot::class)->orderBy('id');
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }
}
