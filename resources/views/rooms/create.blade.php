@extends('layouts.app')
@section('title', isset($room) ? 'Edit Kamar' : 'Tambah Kamar')

@section('content')
<div class="topbar">
    <div>
        <h1 class="page-title">{{ isset($room) ? 'Edit Kamar' : 'Tambah Kamar Baru' }}</h1>
        <p class="page-subtitle">{{ isset($room) ? 'Perbarui informasi kamar' : 'Tambahkan kamar baru ke sistem' }}</p>
    </div>
    <a href="{{ route('rooms.index') }}" class="btn btn-secondary">← Kembali</a>
</div>

<div style="max-width:640px;">
<form method="POST" action="{{ isset($room) ? route('rooms.update', $room) : route('rooms.store') }}">
    @csrf
    @if(isset($room)) @method('PUT') @endif

    <div class="card">
        <div class="form-grid">
            <div class="form-group">
                <label class="form-label">Nomor Kamar <span class="required">*</span></label>
                <input type="text" name="room_number" class="form-control"
                    value="{{ old('room_number', $room->room_number ?? '') }}"
                    placeholder="Contoh: 101, 205, Suite-A" required>
                @error('room_number')<span class="form-error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">Tipe Kamar <span class="required">*</span></label>
                <select name="room_type_id" class="form-control" required>
                    <option value="">-- Pilih Tipe --</option>
                    @foreach($roomTypes as $rt)
                    <option value="{{ $rt->id }}" {{ old('room_type_id', $room->room_type_id ?? '') == $rt->id ? 'selected' : '' }}>
                        {{ $rt->name }} — {{ $rt->formatted_price }}/malam
                    </option>
                    @endforeach
                </select>
                @error('room_type_id')<span class="form-error">{{ $message }}</span>@enderror
                @if($roomTypes->isEmpty())
                <div style="margin-top:8px;padding:10px 14px;background:rgba(193,122,90,0.1);border-radius:8px;border:1px solid rgba(193,122,90,0.3);">
                    <p style="font-size:12.5px;color:var(--terracotta);">⚠ Belum ada tipe kamar.</p>
                    <a href="{{ route('room_types.create') }}" style="font-size:12.5px;color:var(--terra-dark);font-weight:600;">+ Buat tipe kamar sekarang →</a>
                </div>
                @else
                <a href="{{ route('room_types.index') }}" style="font-size:12px;color:var(--text-light);margin-top:5px;display:block;">
                    Kelola tipe kamar →
                </a>
                @endif
            </div>

            <div class="form-group">
                <label class="form-label">Lantai <span class="required">*</span></label>
                <input type="number" name="floor" class="form-control"
                    value="{{ old('floor', $room->floor ?? 1) }}" min="1" required>
                @error('floor')<span class="form-error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">Status <span class="required">*</span></label>
                <select name="status" class="form-control" required>
                    <option value="available"   {{ old('status', $room->status ?? 'available') == 'available'   ? 'selected' : '' }}>Tersedia</option>
                    <option value="occupied"    {{ old('status', $room->status ?? '') == 'occupied'    ? 'selected' : '' }}>Terisi</option>
                    <option value="maintenance" {{ old('status', $room->status ?? '') == 'maintenance' ? 'selected' : '' }}>Perbaikan</option>
                    <option value="cleaning"    {{ old('status', $room->status ?? '') == 'cleaning'    ? 'selected' : '' }}>Dibersihkan</option>
                </select>
            </div>

            <div class="form-group form-full">
                <label class="form-label">Catatan</label>
                <textarea name="notes" class="form-control" rows="3" placeholder="Catatan tambahan tentang kamar ini...">{{ old('notes', $room->notes ?? '') }}</textarea>
            </div>
        </div>

        <div style="margin-top:20px;display:flex;gap:10px;">
            <button type="submit" class="btn btn-primary">
                {{ isset($room) ? 'Simpan Perubahan' : 'Tambah Kamar' }}
            </button>
            <a href="{{ route('rooms.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </div>
</form>
</div>
@endsection
