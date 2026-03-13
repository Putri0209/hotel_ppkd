@extends('layouts.app')
@section('title', 'Tipe Kamar')

@section('content')
<div class="topbar">
    <div>
        <h1 class="page-title">Tipe Kamar</h1>
        <p class="page-subtitle">Kelola kategori dan harga tipe kamar hotel</p>
    </div>
    <a href="{{ route('room_types.create') }}" class="btn btn-primary">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" width="16" height="16">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
        </svg>
        Tambah Tipe Kamar
    </a>
</div>

@if($roomTypes->isEmpty())
<div class="card" style="text-align:center;padding:60px;">
    <div style="font-size:40px;margin-bottom:14px;">🏨</div>
    <h3 style="color:var(--text-mid);margin-bottom:8px;">Belum ada tipe kamar</h3>
    <p style="color:var(--text-light);margin-bottom:20px;">Tambahkan tipe kamar terlebih dahulu sebelum membuat data kamar.</p>
    <a href="{{ route('room_types.create') }}" class="btn btn-primary">Tambah Sekarang</a>
</div>
@else
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:18px;">
    @foreach($roomTypes as $rt)
    <div class="card" style="padding:0;overflow:hidden;">
        {{-- Header --}}
        <div style="background:linear-gradient(135deg,var(--warm-beige),var(--beige-mid));padding:18px 20px;border-bottom:1px solid var(--beige-mid);">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;">
                <div>
                    <h3 style="font-family:var(--font-display);font-size:17px;font-weight:600;color:var(--brown-dark);margin:0;">{{ $rt->name }}</h3>
                    <div style="font-size:20px;font-weight:700;color:var(--terracotta);font-family:var(--font-display);margin-top:4px;">
                        {{ $rt->formatted_price }}
                        <span style="font-size:12px;font-weight:400;color:var(--text-light);">/malam</span>
                    </div>
                </div>
                <div style="text-align:right;">
                    <div class="badge badge-sage">{{ $rt->rooms_count }} kamar</div>
                    <div style="font-size:11.5px;color:var(--text-light);margin-top:5px;">Maks. {{ $rt->max_occupancy }} orang</div>
                </div>
            </div>
        </div>

        {{-- Body --}}
        <div style="padding:16px 20px;">
            @if($rt->description)
            <p style="font-size:13px;color:var(--text-mid);margin-bottom:12px;line-height:1.5;">{{ $rt->description }}</p>
            @endif

            @if($rt->facilities && count($rt->facilities) > 0)
            <div style="display:flex;flex-wrap:wrap;gap:6px;">
                @foreach($rt->facilities as $f)
                <span style="font-size:11.5px;background:rgba(138,158,126,0.12);color:var(--sage-dark);padding:3px 10px;border-radius:20px;border:1px solid rgba(138,158,126,0.25);">{{ $f }}</span>
                @endforeach
            </div>
            @else
            <p style="font-size:12.5px;color:var(--text-light);font-style:italic;">Belum ada fasilitas dicantumkan</p>
            @endif
        </div>

        {{-- Footer Actions --}}
        <div style="padding:12px 20px;border-top:1px solid var(--beige-mid);display:flex;gap:8px;">
            <a href="{{ route('room_types.edit', $rt) }}" class="btn btn-sage btn-sm" style="flex:1;justify-content:center;">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" width="13" height="13">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Edit
            </a>
            <form method="POST" action="{{ route('room_types.destroy', $rt) }}"
                onsubmit="return confirm('Hapus tipe kamar {{ $rt->name }}? Hanya bisa dihapus jika tidak ada kamar terdaftar.')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-sm" style="color:#c04040;border-color:rgba(232,115,106,0.4);">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" width="13" height="13">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </button>
            </form>
        </div>
    </div>
    @endforeach
</div>
@endif
@endsection
