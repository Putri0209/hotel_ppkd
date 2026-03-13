@extends('layouts.app')
@section('title', 'Manajemen Kamar')

@section('content')
<div class="topbar">
    <div>
        <h1 class="page-title">Kamar</h1>
        <p class="page-subtitle">Kelola kamar dan ketersediaan</p>
    </div>
    @if(auth()->user()->isAdmin())
    <a href="{{ route('rooms.create') }}" class="btn btn-primary">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" width="16" height="16"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
        Tambah Kamar
    </a>
    @endif
</div>

{{-- Filter --}}
<form method="GET" action="{{ route('rooms.index') }}" class="filter-bar">
    <div class="form-group">
        <label class="form-label">Status</label>
        <select name="status" class="form-control">
            <option value="">Semua Status</option>
            <option value="available"   {{ request('status') == 'available'   ? 'selected' : '' }}>Tersedia</option>
            <option value="occupied"    {{ request('status') == 'occupied'    ? 'selected' : '' }}>Terisi</option>
            <option value="maintenance" {{ request('status') == 'maintenance' ? 'selected' : '' }}>Perbaikan</option>
            <option value="cleaning"    {{ request('status') == 'cleaning'    ? 'selected' : '' }}>Dibersihkan</option>
        </select>
    </div>
    <div class="form-group">
        <label class="form-label">Lantai</label>
        <select name="floor" class="form-control">
            <option value="">Semua Lantai</option>
            @foreach($floors as $f)
            <option value="{{ $f }}" {{ request('floor') == $f ? 'selected' : '' }}>Lantai {{ $f }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group">
        <label class="form-label">Tipe Kamar</label>
        <select name="room_type_id" class="form-control">
            <option value="">Semua Tipe</option>
            @foreach($roomTypes as $rt)
            <option value="{{ $rt->id }}" {{ request('room_type_id') == $rt->id ? 'selected' : '' }}>{{ $rt->name }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="btn btn-sage">Filter</button>
    <a href="{{ route('rooms.index') }}" class="btn btn-secondary">Reset</a>
</form>

<div class="card">
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No. Kamar</th>
                    <th>Tipe</th>
                    <th>Lantai</th>
                    <th>Harga/Malam</th>
                    <th>Kapasitas</th>
                    <th>Status</th>
                    @if(auth()->user()->isAdmin())
                    <th style="text-align:center;">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($rooms as $room)
                <tr>
                    <td style="font-weight:600;font-family:var(--font-display);font-size:16px;">{{ $room->room_number }}</td>
                    <td>{{ $room->roomType->name }}</td>
                    <td>Lantai {{ $room->floor }}</td>
                    <td style="color:var(--terra-dark);font-weight:500;">{{ $room->roomType->formatted_price }}</td>
                    <td>{{ $room->roomType->max_occupancy }} orang</td>
                    <td>{!! $room->status_badge !!}</td>
                    @if(auth()->user()->isAdmin())
                    <td>
                        <div style="display:flex;gap:6px;justify-content:center;">
                            <a href="{{ route('rooms.edit', $room) }}" class="btn btn-secondary btn-sm">Edit</a>
                            <form method="POST" action="{{ route('rooms.destroy', $room) }}" onsubmit="return confirm('Hapus kamar ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </div>
                    </td>
                    @endif
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align:center;padding:40px;color:var(--text-light);">
                        <div style="font-size:32px;margin-bottom:8px;">🏨</div>
                        Belum ada kamar
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($rooms->hasPages())
    <div style="padding-top:16px;border-top:1px solid var(--beige-mid);">
        {{ $rooms->links() }}
    </div>
    @endif
</div>
@endsection
