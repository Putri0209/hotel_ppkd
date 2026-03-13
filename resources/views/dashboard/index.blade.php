@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="topbar">
    <div>
        <h1 class="page-title">Dashboard</h1>
        <p class="page-subtitle">{{ now()->translatedFormat('l, d F Y') }}</p>
    </div>
    <a href="{{ route('reservations.create') }}" class="btn btn-primary">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Reservasi Baru
    </a>
</div>

{{-- Stats --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon sage">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
        </div>
        <div>
            <div class="stat-value">{{ $stats['available_rooms'] }}</div>
            <div class="stat-label">Kamar Tersedia</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon terra">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        </div>
        <div>
            <div class="stat-value">{{ $stats['occupied_rooms'] }}</div>
            <div class="stat-label">Kamar Terisi</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon rose">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        </div>
        <div>
            <div class="stat-value">{{ $stats['today_checkin'] }}</div>
            <div class="stat-label">Check-in Hari Ini</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon clay">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
        </div>
        <div>
            <div class="stat-value" style="font-size:18px;">Rp {{ number_format($stats['monthly_revenue'], 0, ',', '.') }}</div>
            <div class="stat-label">Pendapatan Bulan Ini</div>
        </div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 340px;gap:20px;">
    {{-- Recent Reservations --}}
    <div class="card">
        <div class="flex items-center justify-between mb-4">
            <h2 class="card-title" style="margin-bottom:0;">Reservasi Terbaru</h2>
            <a href="{{ route('reservations.index') }}" class="btn btn-secondary btn-sm">Lihat Semua</a>
        </div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Tamu</th>
                        <th>Kamar</th>
                        <th>Check-in</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recent_reservations as $res)
                    <tr>
                        <td>
                            <a href="{{ route('reservations.show', $res) }}" style="color:var(--terracotta);font-weight:500;text-decoration:none;">
                                {{ $res->booking_code }}
                            </a>
                        </td>
                        <td>{{ $res->guest->full_name }}</td>
                        <td>{{ $res->room->room_number }} <span class="text-muted text-sm">{{ $res->room->roomType->name }}</span></td>
                        <td>{{ $res->check_in_date->format('d M Y') }}</td>
                        <td><span class="badge badge-{{ $res->status }}">{{ $res->status_label }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="5" style="text-align:center;padding:28px;color:var(--text-light);">Belum ada reservasi</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Room Status by Floor --}}
    <div class="card">
        <h2 class="card-title">Status Kamar</h2>
        @foreach($room_status as $floor => $rooms)
        <div style="margin-bottom:14px;">
            <p style="font-size:11.5px;text-transform:uppercase;letter-spacing:1px;color:var(--text-light);margin-bottom:8px;">Lantai {{ $floor }}</p>
            <div class="room-grid" style="grid-template-columns:repeat(3,1fr);gap:8px;">
                @foreach($rooms as $room)
                <div class="room-card {{ $room->status }}" style="padding:10px 8px;">
                    <div class="room-number" style="font-size:16px;">{{ $room->room_number }}</div>
                    <div style="font-size:10px;color:var(--text-light);margin-top:2px;">{{ $room->roomType->name }}</div>
                </div>
                @endforeach
            </div>
        </div>
        @endforeach

        <div style="display:flex;flex-wrap:wrap;gap:8px;margin-top:14px;padding-top:12px;border-top:1px solid var(--beige-mid);">
            <div style="display:flex;align-items:center;gap:5px;font-size:11.5px;color:var(--text-mid);">
                <span style="width:10px;height:10px;border-radius:3px;background:var(--sage-light);display:inline-block;"></span> Tersedia
            </div>
            <div style="display:flex;align-items:center;gap:5px;font-size:11.5px;color:var(--text-mid);">
                <span style="width:10px;height:10px;border-radius:3px;background:var(--terra-light);display:inline-block;"></span> Terisi
            </div>
            <div style="display:flex;align-items:center;gap:5px;font-size:11.5px;color:var(--text-mid);">
                <span style="width:10px;height:10px;border-radius:3px;background:var(--rose-light);display:inline-block;"></span> Dibersihkan
            </div>
        </div>
    </div>
</div>
@endsection
