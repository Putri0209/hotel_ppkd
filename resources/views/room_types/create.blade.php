@extends('layouts.app')
@section('title', isset($roomType) ? 'Edit Tipe Kamar' : 'Tambah Tipe Kamar')

@section('content')
<div class="topbar">
    <div>
        <h1 class="page-title">{{ isset($roomType) ? 'Edit Tipe Kamar' : 'Tambah Tipe Kamar Baru' }}</h1>
        <p class="page-subtitle">{{ isset($roomType) ? 'Perbarui informasi tipe kamar ' . $roomType->name : 'Definisikan kategori kamar baru' }}</p>
    </div>
    <a href="{{ route('room_types.index') }}" class="btn btn-secondary">← Kembali</a>
</div>

<div style="max-width:640px;">
    <form method="POST" action="{{ isset($roomType) ? route('room_types.update', $roomType) : route('room_types.store') }}">
        @csrf
        @if(isset($roomType)) @method('PUT') @endif

        <div class="card">
            <div class="section-header">
                <div class="section-icon terra">🏨</div>
                <div>
                    <div class="section-title">Informasi Tipe Kamar</div>
                    <div class="text-sm text-muted">Nama, harga, dan kapasitas</div>
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group form-full">
                    <label class="form-label">Nama Tipe <span class="required">*</span></label>
                    <input type="text" name="name" class="form-control"
                        value="{{ old('name', $roomType->name ?? '') }}"
                        placeholder="Contoh: Standard, Deluxe, Suite, Presidential" required>
                    @error('name')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Harga Per Malam (Rp) <span class="required">*</span></label>
                    <input type="number" name="price_per_night" class="form-control"
                        value="{{ old('price_per_night', $roomType->price_per_night ?? '') }}"
                        placeholder="0" min="0" step="10000" required>
                    @error('price_per_night')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Kapasitas Maksimum <span class="required">*</span></label>
                    <input type="number" name="max_occupancy" class="form-control"
                        value="{{ old('max_occupancy', $roomType->max_occupancy ?? 2) }}"
                        min="1" max="20" required>
                    <span class="text-sm text-muted" style="margin-top:4px;display:block;">Jumlah tamu maksimal per kamar</span>
                    @error('max_occupancy')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group form-full">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="3"
                        placeholder="Deskripsi singkat tentang tipe kamar ini...">{{ old('description', $roomType->description ?? '') }}</textarea>
                </div>
            </div>

            {{-- Facilities --}}
            <div style="border-top:1px solid var(--beige-mid);margin-top:20px;padding-top:20px;">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
                    <div>
                        <p style="font-size:12.5px;font-weight:600;color:var(--text-mid);text-transform:uppercase;letter-spacing:0.5px;">🛎 Fasilitas Kamar</p>
                        <p style="font-size:12px;color:var(--text-light);margin-top:2px;">Tambahkan fasilitas yang tersedia di tipe kamar ini</p>
                    </div>
                    <button type="button" id="addFacility" class="btn btn-sage btn-sm">+ Tambah</button>
                </div>

                <div id="facilitiesContainer" style="display:flex;flex-direction:column;gap:8px;">
                    @php
                        $facilities = old('facilities', isset($roomType) ? ($roomType->facilities ?? []) : []);
                        if (empty($facilities)) $facilities = [''];
                    @endphp
                    @foreach($facilities as $i => $f)
                    <div class="facility-row" style="display:flex;gap:8px;align-items:center;">
                        <input type="text" name="facilities[]" class="form-control"
                            value="{{ $f }}" placeholder="Contoh: AC, WiFi, TV, Bathtub, Balkon...">
                        <button type="button" class="btn btn-sm remove-facility"
                            style="color:#c04040;border-color:rgba(232,115,106,0.4);flex-shrink:0;">✕</button>
                    </div>
                    @endforeach
                </div>

                {{-- Preset chips --}}
                <div style="margin-top:12px;">
                    <p style="font-size:11.5px;color:var(--text-light);margin-bottom:8px;">Pilih cepat:</p>
                    <div style="display:flex;flex-wrap:wrap;gap:6px;" id="presetChips">
                        @foreach(['AC','WiFi','TV','Kulkas','Safe Box','Bathtub','Shower','Balkon','View Laut','View Kota','Sofa','Mini Bar','Dapur Kecil','Meja Kerja','Brankas'] as $preset)
                        <span class="preset-chip" data-value="{{ $preset }}"
                            style="cursor:pointer;font-size:11.5px;background:var(--warm-beige);color:var(--text-mid);padding:4px 12px;border-radius:20px;border:1px solid var(--beige-mid);transition:all 0.2s;"
                            onmouseover="this.style.background='rgba(138,158,126,0.2)'"
                            onmouseout="this.style.background='var(--warm-beige)'">
                            {{ $preset }}
                        </span>
                        @endforeach
                    </div>
                </div>
            </div>

            <div style="display:flex;gap:10px;margin-top:24px;">
                <button type="submit" class="btn btn-primary">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" width="16" height="16">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    {{ isset($roomType) ? 'Simpan Perubahan' : 'Tambah Tipe Kamar' }}
                </button>
                <a href="{{ route('room_types.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
function addFacilityRow(value) {
    const container = document.getElementById('facilitiesContainer');
    const row = document.createElement('div');
    row.className = 'facility-row';
    row.style.cssText = 'display:flex;gap:8px;align-items:center;';
    row.innerHTML = `
        <input type="text" name="facilities[]" class="form-control" value="${value || ''}" placeholder="Contoh: AC, WiFi, TV, Bathtub, Balkon...">
        <button type="button" class="btn btn-sm remove-facility" style="color:#c04040;border-color:rgba(232,115,106,0.4);flex-shrink:0;">✕</button>
    `;
    container.appendChild(row);
    row.querySelector('input').focus();
    bindRemove(row.querySelector('.remove-facility'));
}

function bindRemove(btn) {
    btn.addEventListener('click', function() {
        const rows = document.querySelectorAll('.facility-row');
        if (rows.length > 1) this.closest('.facility-row').remove();
        else this.closest('.facility-row').querySelector('input').value = '';
    });
}

document.getElementById('addFacility').addEventListener('click', () => addFacilityRow());
document.querySelectorAll('.remove-facility').forEach(bindRemove);

document.querySelectorAll('.preset-chip').forEach(chip => {
    chip.addEventListener('click', function() {
        const val = this.dataset.value;
        // Check if already added
        const existing = [...document.querySelectorAll('input[name="facilities[]"]')]
            .find(i => i.value.toLowerCase() === val.toLowerCase());
        if (existing) { existing.focus(); return; }

        // Add to first empty input or new row
        const empty = [...document.querySelectorAll('input[name="facilities[]"]')].find(i => !i.value.trim());
        if (empty) { empty.value = val; empty.focus(); }
        else addFacilityRow(val);
    });
});
</script>
@endpush
@endsection
