<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RoomAllocation extends Model
{
    protected $fillable = [
        'room_id',
        'admission_id',
        'bed_number',
        'allocated_from',
        'allocated_to',
        'status',
        'allocated_by',
    ];

    protected $casts = [
        'allocated_from' => 'datetime',
        'allocated_to' => 'datetime',
    ];

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function admission(): BelongsTo
    {
        return $this->belongsTo(Admission::class);
    }

    public function allocator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'allocated_by');
    }
}
