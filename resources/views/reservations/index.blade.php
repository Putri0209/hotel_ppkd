@extends('layouts.app')
@section('title', 'Daftar Reservasi')

@section('content')
<div class="topbar">
    <div>
        <h1 class="page-title">Reservasi</h1>
        <p class="page-subtitle">Kelola semua reservasi tamu hotel</p>
    </div>
    <a href="{{ route('reservations.create') }}" class="btn btn-primary">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" width="16" height="16"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
        Reservasi Baru
    </a>
</div>

{{-- Filter Bar --}}
<form method="GET" action="{{ route('reservations.index') }}" class="filter-bar">
    <div class="form-group" style="flex:2;min-width:200px;">
        <label class="form-label">Cari</label>
        <input type="text" name="search" class="form-control" value="{{ request('search') }}"
            placeholder="Kode reservasi / nama tamu / nomor ID...">
    </div>
    <div class="form-group">
        <label class="form-label">Status</label>
        <select name="status" class="form-control">
            <option value="">Semua Status</option>
            <option value="confirmed"   {{ request('status') == 'confirmed'   ? 'selected' : '' }}>Dikonfirmasi</option>
            <option value="checked_in"  {{ request('status') == 'checked_in'  ? 'selected' : '' }}>Check In</option>
            <option value="checked_out" {{ request('status') == 'checked_out' ? 'selected' : '' }}>Check Out</option>
            <option value="cancelled"   {{ request('status') == 'cancelled'   ? 'selected' : '' }}>Dibatalkan</option>
            <option value="no_show"     {{ request('status') == 'no_show'     ? 'selected' : '' }}>No Show</option>
        </select>
    </div>
    <div class="form-group">
        <label class="form-label">Dari Tanggal</label>
        <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
    </div>
    <div class="form-group">
        <label class="form-label">Sampai</label>
        <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
    </div>
    <button type="submit" class="btn btn-sage">Filter</button>
    <a href="{{ route('reservations.index') }}" class="btn btn-secondary">Reset</a>
</form>

<div class="card">
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Kode Booking</th>
                    <th>Tamu</th>
                    <th>Kamar</th>
                    <th>Check-in</th>
                    <th>Check-out</th>
                    <th>Malam</th>
                    <th>Total</th>
                    <th>Pembayaran</th>
                    <th>Status</th>
                    <th style="text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reservations as $res)
                <tr>
                    <td>
                        <a href="{{ route('reservations.show', $res) }}" style="color:var(--terracotta);font-weight:600;text-decoration:none;font-family:var(--font-display);">
                            {{ $res->booking_code }}
                        </a>
                    </td>
                    <td>
                        <div style="font-weight:500;">{{ $res->guest->full_name }}</div>
                        <div class="text-sm text-muted">{{ strtoupper($res->guest->id_type) }}: {{ $res->guest->id_number }}</div>
                    </td>
                    <td>
                        <div style="font-weight:500;">{{ $res->room->room_number }}</div>
                        <div class="text-sm text-muted">{{ $res->room->roomType->name }}</div>
                    </td>
                    <td>{{ $res->check_in_date->format('d M Y') }}</td>
                    <td>{{ $res->check_out_date->format('d M Y') }}</td>
                    <td style="text-align:center;">{{ $res->total_nights }}</td>
                    <td style="font-weight:500;color:var(--terra-dark);">{{ $res->formatted_total }}</td>
                    <td><span class="badge badge-{{ $res->payment_status }}">{{ $res->payment_status_label }}</span></td>
                    <td><span class="badge badge-{{ $res->status }}">{{ $res->status_label }}</span></td>
                    <td>
                        <div style="display:flex;gap:6px;justify-content:center;">
                            <a href="{{ route('reservations.show', $res) }}" class="btn btn-secondary btn-sm">Detail</a>
                            <a href="{{ route('reservations.edit', $res) }}" class="btn btn-sage btn-sm">Update</a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" style="text-align:center;padding:40px;color:var(--text-light);">
                        <div style="font-size:32px;margin-bottom:8px;">📋</div>
                        Belum ada reservasi
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($reservations->hasPages())
    <div style="padding-top:16px;border-top:1px solid var(--beige-mid);">
        {{ $reservations->links() }}
    </div>
    @endif
</div>
@endsection
