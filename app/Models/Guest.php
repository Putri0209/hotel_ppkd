<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guest extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'id_type',
        'id_number',
        'gender',
        'date_of_birth',
        'nationality',
        'phone',
        'email',
        'address',
        'city',
        'province',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
    ];

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function getIdTypeLabelAttribute(): string
    {
        return match ($this->id_type) {
            'ktp'    => 'KTP',
            'sim'    => 'SIM',
            'paspor' => 'Paspor',
            'kitas'  => 'KITAS',
            default  => strtoupper($this->id_type),
        };
    }

    public function getAgeAttribute(): ?int
    {
        return $this->date_of_birth ? $this->date_of_birth->age : null;
    }
}
