<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SlotAllowedRole extends Model
{
    protected $fillable = [
        'meeting_role_slot_id',
        'role',
    ];

    public function meetingRoleSlot(): BelongsTo
    {
        return $this->belongsTo(MeetingRoleSlot::class);
    }
}
