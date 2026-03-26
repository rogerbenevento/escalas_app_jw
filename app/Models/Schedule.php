<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Schedule extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'week',
        'year',
        'meeting_role_id',
        'meeting_role_slot_id',
        'person_id',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'week' => 'integer',
            'year' => 'integer',
            'created_at' => 'datetime',
        ];
    }

    public function meetingRole(): BelongsTo
    {
        return $this->belongsTo(MeetingRole::class);
    }

    public function meetingRoleSlot(): BelongsTo
    {
        return $this->belongsTo(MeetingRoleSlot::class);
    }

    public function person(): BelongsTo
    {
        return $this->belongsTo(Person::class);
    }
}
