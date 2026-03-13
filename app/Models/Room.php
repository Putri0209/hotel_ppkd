<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_number',
        'room_type_id',
        'floor',
        'status',
        'notes',
    ];

    public function roomType()
    {
        return $this->belongsTo(RoomType::class);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function activeReservation()
    {
        return $this->hasOne(Reservation::class)
            ->whereIn('status', ['confirmed', 'checked_in'])
            ->latest();
    }

    public function isAvailable(): bool
    {
        return $this->status === 'available';
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'available'   => '<span class="badge badge-available">Tersedia</span>',
            'occupied'    => '<span class="badge badge-occupied">Terisi</span>',
            'maintenance' => '<span class="badge badge-maintenance">Perbaikan</span>',
            'cleaning'    => '<span class="badge badge-cleaning">Dibersihkan</span>',
            default       => '<span class="badge">-</span>',
        };
    }
}
