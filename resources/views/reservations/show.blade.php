@extends('layouts.app')
@section('title', 'Detail Reservasi')

@section('content')
<div class="topbar">
    <div>
        <h1 class="page-title">{{ $reservation->booking_code }}</h1>
        <p class="page-subtitle">Detail reservasi tamu</p>
    </div>
    <div style="display:flex;gap:10px;">
        <a href="{{ route('reservations.index') }}" class="btn btn-secondary">← Kembali</a>
        <a href="{{ route('reservations.edit', $reservation) }}" class="btn btn-sage">Update Status</a>
        <a href="{{ route('reservations.print', $reservation) }}" target="_blank" class="btn btn-primary">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" width="15" height="15">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
            </svg>
            Print
        </a>
        @if(!in_array($reservation->status, ['checked_in', 'checked_out']))
        <form method="POST" action="{{ route('reservations.destroy', $reservation) }}" onsubmit="return confirm('Hapus reservasi ini?')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger">Hapus</button>
        </form>
        @endif
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">

    {{-- Reservation Info --}}
    <div class="card">
        <div class="section-header">
            <div class="section-icon terra">🛏</div>
            <div class="section-title">Informasi Reservasi</div>
        </div>
        <div class="detail-grid">
            <div class="detail-item">
                <span class="detail-label">Kode Booking</span>
                <span class="detail-value" style="font-family:var(--font-display);font-size:18px;color:var(--terracotta);">{{ $reservation->booking_code }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Status</span>
                <span class="detail-value"><span class="badge badge-{{ $reservation->status }}">{{ $reservation->status_label }}</span></span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Kamar</span>
                <span class="detail-value">No. {{ $reservation->room->room_number }} — {{ $reservation->room->roomType->name }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Lantai</span>
                <span class="detail-value">Lantai {{ $reservation->room->floor }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Check-in</span>
                <span class="detail-value">{{ $reservation->check_in_date->format('d F Y') }}{{ $reservation->check_in_time ? ', ' . $reservation->check_in_time : '' }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Check-out</span>
                <span class="detail-value">{{ $reservation->check_out_date->format('d F Y') }}{{ $reservation->check_out_time ? ', ' . $reservation->check_out_time : '' }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Lama Menginap</span>
                <span class="detail-value">{{ $reservation->total_nights }} malam</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Tamu</span>
                <span class="detail-value">{{ $reservation->num_adults }} Dewasa, {{ $reservation->num_children }} Anak</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Tujuan</span>
                <span class="detail-value">{{ $reservation->purpose_label }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Resepsionis</span>
                <span class="detail-value">{{ $reservation->receptionist->name }}</span>
            </div>
        </div>

        @if($reservation->special_requests)
        <div style="margin-top:16px;padding-top:12px;border-top:1px solid var(--beige-mid);">
            <p class="detail-label">Permintaan Khusus</p>
            <p style="margin-top:4px;font-size:13.5px;color:var(--text-mid);background:var(--warm-beige);padding:10px 12px;border-radius:8px;">{{ $reservation->special_requests }}</p>
        </div>
        @endif
    </div>

    {{-- Guest Info --}}
    <div class="card">
        <div class="section-header">
            <div class="section-icon sage">👤</div>
            <div class="section-title">Data Tamu</div>
        </div>
        <div class="detail-grid">
            <div class="detail-item">
                <span class="detail-label">Nama Lengkap</span>
                <span class="detail-value">{{ $reservation->guest->full_name }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">{{ $reservation->guest->id_type_label }}</span>
                <span class="detail-value">{{ $reservation->guest->id_number }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Telepon</span>
                <span class="detail-value">{{ $reservation->guest->phone }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Email</span>
                <span class="detail-value">{{ $reservation->guest->email ?? '—' }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Kewarganegaraan</span>
                <span class="detail-value">{{ $reservation->guest->nationality }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Kota</span>
                <span class="detail-value">{{ $reservation->guest->city ?? '—' }}</span>
            </div>
        </div>
        @if($reservation->guest->address)
        <div style="margin-top:12px;">
            <p class="detail-label">Alamat</p>
            <p style="margin-top:4px;font-size:13.5px;color:var(--text-mid);">{{ $reservation->guest->address }}</p>
        </div>
        @endif
    </div>

    {{-- Payment Info --}}
    <div class="card">
        <div class="section-header">
            <div class="section-icon rose">💳</div>
            <div class="section-title">Pembayaran</div>
        </div>
        <div class="booking-summary">
            <div class="summary-row">
                <span class="summary-label">Harga/Malam</span>
                <span class="summary-value">Rp {{ number_format($reservation->room_rate, 0, ',', '.') }}</span>
            </div>
            <div class="summary-row">
                <span class="summary-label">Jumlah Malam</span>
                <span class="summary-value">{{ $reservation->total_nights }} malam</span>
            </div>
            <div class="summary-row">
                <span class="summary-label">Deposit/DP</span>
                <span class="summary-value">Rp {{ number_format($reservation->deposit_amount, 0, ',', '.') }}</span>
            </div>
            <div class="summary-row">
                <span class="summary-label">Metode</span>
                <span class="summary-value">{{ $reservation->payment_method ? strtoupper($reservation->payment_method) : '—' }}</span>
            </div>
            <div class="summary-row">
                <span class="summary-label">Status Bayar</span>
                <span class="summary-value"><span class="badge badge-{{ $reservation->payment_status }}">{{ $reservation->payment_status_label }}</span></span>
            </div>
            <div class="summary-row summary-total">
                <span class="summary-label">Total</span>
                <span class="summary-value">{{ $reservation->formatted_total }}</span>
            </div>
        </div>
    </div>

    {{-- Notes --}}
    @if($reservation->notes)
    <div class="card">
        <div class="section-header">
            <div class="section-icon sage">📝</div>
            <div class="section-title">Catatan</div>
        </div>
        <p style="font-size:13.5px;color:var(--text-mid);">{{ $reservation->notes }}</p>
    </div>
    @endif
</div>
@endsection
