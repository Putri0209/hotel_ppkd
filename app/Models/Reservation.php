<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_code',
        'guest_id',
        'room_id',
        'receptionist_id',
        'check_in_date',
        'check_out_date',
        'check_in_time',
        'check_out_time',
        'person',
        'arrival_time',
        'purpose',
        'room_rate',
        'total_nights',
        'total_amount',
        'deposit_amount',
        'payment_method',
        'payment_status',
        'status',
        'special_requests',
        'notes',
        'card_number',
        'card_holder_name',
        'card_type',
        'card_expiry',
        'bank_transfer_alt',
        'card_signature',
        'deposit_box_number',
        'deposit_issued_by',
        'deposit_issued_date',
    ];

    protected $casts = [
        'check_in_date'  => 'date',
        'check_out_date' => 'date',
        'room_rate'      => 'decimal:2',
        'total_amount'   => 'decimal:2',
        'deposit_amount' => 'decimal:2',
    ];

    // Boot: auto-generate booking code
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($reservation) {
            if (empty($reservation->booking_code)) {
                $reservation->booking_code = 'RES-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));
            }
        });
    }

    // Relasi
    public function guest()
    {
        return $this->belongsTo(Guest::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function receptionist()
    {
        return $this->belongsTo(User::class, 'receptionist_id');
    }

    // Helpers
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'confirmed'   => 'Dikonfirmasi',
            'checked_in'  => 'Check In',
            'checked_out' => 'Check Out',
            'cancelled'   => 'Dibatalkan',
            'no_show'     => 'No Show',
            default       => $this->status,
        };
    }

    public function getPaymentStatusLabelAttribute(): string
    {
        return match ($this->payment_status) {
            'unpaid' => 'Belum Bayar',
            'dp'     => 'DP',
            'paid'   => 'Lunas',
            default  => $this->payment_status,
        };
    }

    public function getPurposeLabelAttribute(): string
    {
        return match ($this->purpose) {
            'leisure'    => 'Wisata',
            'business'   => 'Bisnis',
            'family'     => 'Keluarga',
            'honeymoon'  => 'Bulan Madu',
            'other'      => 'Lainnya',
            default      => $this->purpose,
        };
    }

    public function getFormattedTotalAttribute(): string
    {
        return 'Rp ' . number_format($this->total_amount, 0, ',', '.');
    }
}
