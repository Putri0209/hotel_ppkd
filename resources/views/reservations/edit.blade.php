@extends('layouts.app')
@section('title', 'Update Reservasi')

@section('content')
<div class="topbar">
    <div>
        <h1 class="page-title">Update Reservasi</h1>
        <p class="page-subtitle">{{ $reservation->booking_code }} — {{ $reservation->guest->full_name }}</p>
    </div>
    <a href="{{ route('reservations.show', $reservation) }}" class="btn btn-secondary">← Kembali</a>
</div>

<div style="display:grid;grid-template-columns:1fr 320px;gap:20px;align-items:start;">
    <form method="POST" action="{{ route('reservations.update', $reservation) }}">
        @csrf @method('PUT')

        <div class="card">
            <div class="section-header">
                <div class="section-icon terra">🔄</div>
                <div class="section-title">Update Status & Pembayaran</div>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Status Reservasi <span class="required">*</span></label>
                    <select name="status" class="form-control" required>
                        <option value="confirmed"   {{ $reservation->status == 'confirmed'   ? 'selected' : '' }}>Dikonfirmasi</option>
                        <option value="checked_in"  {{ $reservation->status == 'checked_in'  ? 'selected' : '' }}>Check In</option>
                        <option value="checked_out" {{ $reservation->status == 'checked_out' ? 'selected' : '' }}>Check Out</option>
                        <option value="cancelled"   {{ $reservation->status == 'cancelled'   ? 'selected' : '' }}>Dibatalkan</option>
                        <option value="no_show"     {{ $reservation->status == 'no_show'     ? 'selected' : '' }}>No Show</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Status Pembayaran <span class="required">*</span></label>
                    <select name="payment_status" class="form-control" required>
                        <option value="unpaid" {{ $reservation->payment_status == 'unpaid' ? 'selected' : '' }}>Belum Bayar</option>
                        <option value="dp"     {{ $reservation->payment_status == 'dp'     ? 'selected' : '' }}>DP / Uang Muka</option>
                        <option value="paid"   {{ $reservation->payment_status == 'paid'   ? 'selected' : '' }}>Lunas</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Metode Pembayaran</label>
                    <select name="payment_method" class="form-control">
                        <option value="">— Pilih —</option>
                        <option value="cash"     {{ $reservation->payment_method == 'cash'     ? 'selected' : '' }}>Tunai</option>
                        <option value="transfer" {{ $reservation->payment_method == 'transfer' ? 'selected' : '' }}>Transfer Bank</option>
                        <option value="debit"    {{ $reservation->payment_method == 'debit'    ? 'selected' : '' }}>Kartu Debit</option>
                        <option value="credit"   {{ $reservation->payment_method == 'credit'   ? 'selected' : '' }}>Kartu Kredit</option>
                        <option value="qris"     {{ $reservation->payment_method == 'qris'     ? 'selected' : '' }}>QRIS</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Jumlah DP / Deposit</label>
                    <input type="number" name="deposit_amount" class="form-control"
                        value="{{ $reservation->deposit_amount }}" min="0" step="50000">
                </div>

                <div class="form-group">
                    <label class="form-label">Waktu Check-in Aktual</label>
                    <input type="time" name="check_in_time" class="form-control"
                        value="{{ $reservation->check_in_time }}">
                </div>

                <div class="form-group">
                    <label class="form-label">Waktu Check-out Aktual</label>
                    <input type="time" name="check_out_time" class="form-control"
                        value="{{ $reservation->check_out_time }}">
                </div>

                <div class="form-group form-full">
                    <label class="form-label">Permintaan Khusus</label>
                    <textarea name="special_requests" class="form-control" rows="2">{{ $reservation->special_requests }}</textarea>
                </div>

                <div class="form-group form-full">
                    <label class="form-label">Catatan Internal</label>
                    <textarea name="notes" class="form-control" rows="2">{{ $reservation->notes }}</textarea>
                </div>
            </div>

            <div style="margin-top:20px;">
                <button type="submit" class="btn btn-primary btn-lg">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    Simpan Perubahan
                </button>
            </div>
        </div>
    </form>

    {{-- Info Panel --}}
    <div class="card" style="position:sticky;top:24px;">
        <h3 class="card-title">Info Reservasi</h3>
        <div class="booking-summary">
            <div class="summary-row">
                <span class="summary-label">Kode</span>
                <span class="summary-value" style="font-family:var(--font-display);color:var(--terracotta);">{{ $reservation->booking_code }}</span>
            </div>
            <div class="summary-row">
                <span class="summary-label">Tamu</span>
                <span class="summary-value">{{ $reservation->guest->full_name }}</span>
            </div>
            <div class="summary-row">
                <span class="summary-label">Kamar</span>
                <span class="summary-value">No. {{ $reservation->room->room_number }}</span>
            </div>
            <div class="summary-row">
                <span class="summary-label">Check-in</span>
                <span class="summary-value">{{ $reservation->check_in_date->format('d M Y') }}</span>
            </div>
            <div class="summary-row">
                <span class="summary-label">Check-out</span>
                <span class="summary-value">{{ $reservation->check_out_date->format('d M Y') }}</span>
            </div>
            <div class="summary-row summary-total">
                <span class="summary-label">Total</span>
                <span class="summary-value">{{ $reservation->formatted_total }}</span>
            </div>
        </div>
    </div>
</div>
@endsection
