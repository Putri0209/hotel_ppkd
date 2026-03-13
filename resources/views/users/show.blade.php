@extends('layouts.app')
@section('title', 'Detail Pengguna — ' . $user->name)

@section('content')
<div class="topbar">
    <div>
        <h1 class="page-title">Detail Pengguna</h1>
        <p class="page-subtitle">Informasi lengkap akun {{ $user->name }}</p>
    </div>
    <div style="display:flex;gap:8px;">
        <a href="{{ route('users.edit', $user) }}" class="btn btn-sage">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" width="16" height="16">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
            </svg>
            Edit
        </a>
        <a href="{{ route('users.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>

<div style="display:grid;grid-template-columns:300px 1fr;gap:20px;align-items:start;">
    {{-- Left: Profile Card --}}
    <div>
        <div class="card" style="text-align:center;padding:28px 20px;">
            <div style="width:80px;height:80px;border-radius:50%;background:{{ $user->isAdmin() ? 'linear-gradient(135deg,var(--terracotta),var(--rose-dark))' : 'linear-gradient(135deg,var(--sage),var(--sage-dark))' }};display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:32px;margin:0 auto 16px;">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div style="font-family:var(--font-display);font-size:18px;font-weight:600;color:var(--text-dark);">{{ $user->name }}</div>
            <div style="font-size:13px;color:var(--text-light);margin-top:4px;">{{ $user->email }}</div>
            <div style="margin:12px 0;">
                @if($user->isAdmin())
                <span class="badge badge-terra" style="font-size:13px;padding:6px 14px;">👑 Admin</span>
                @else
                <span class="badge badge-sage" style="font-size:13px;padding:6px 14px;">🧑‍💼 Resepsionis</span>
                @endif
            </div>
            @if($user->is_active)
            <span class="badge" style="background:rgba(138,158,126,0.15);color:var(--sage-dark);">● Akun Aktif</span>
            @else
            <span class="badge" style="background:rgba(232,115,106,0.15);color:#c04040;">○ Akun Nonaktif</span>
            @endif

            <div style="margin-top:20px;padding-top:20px;border-top:1px solid var(--beige-mid);text-align:left;">
                <div style="display:flex;justify-content:space-between;padding:6px 0;font-size:13px;">
                    <span style="color:var(--text-light);">Bergabung</span>
                    <span style="font-weight:500;color:var(--text-dark);">{{ $user->created_at->format('d M Y') }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:6px 0;font-size:13px;">
                    <span style="color:var(--text-light);">Total Reservasi</span>
                    <span style="font-weight:700;color:var(--terracotta);font-family:var(--font-display);">{{ $user->reservations->count() }}</span>
                </div>
            </div>
        </div>

        {{-- Actions --}}
        @if($user->id !== auth()->id())
        <div class="card" style="padding:16px;">
            <p style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;color:var(--text-light);margin-bottom:12px;">Tindakan</p>
            <form method="POST" action="{{ route('users.toggle-status', $user) }}" style="margin-bottom:8px;">
                @csrf
                <button type="submit" class="btn {{ $user->is_active ? 'btn-secondary' : 'btn-sage' }}" style="width:100%;"
                    onclick="return confirm('{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }} pengguna ini?')">
                    @if($user->is_active)
                    🚫 Nonaktifkan Akun
                    @else
                    ✅ Aktifkan Akun
                    @endif
                </button>
            </form>
            <form method="POST" action="{{ route('users.destroy', $user) }}"
                onsubmit="return confirm('Hapus pengguna ini? Jika memiliki data reservasi, akun akan dinonaktifkan.')">
                @csrf @method('DELETE')
                <button type="submit" class="btn" style="width:100%;color:#c04040;border-color:rgba(232,115,106,0.4);">
                    🗑 Hapus Pengguna
                </button>
            </form>
        </div>
        @endif
    </div>

    {{-- Right: Reservations --}}
    <div>
        <div class="card" style="padding:0;overflow:hidden;">
            <div style="padding:18px 20px;border-bottom:1px solid var(--beige-mid);">
                <h3 class="card-title" style="margin:0;">Riwayat Reservasi</h3>
                <p style="font-size:12.5px;color:var(--text-light);margin-top:3px;">10 reservasi terakhir yang dicatat oleh {{ $user->name }}</p>
            </div>

            @if($reservations->isEmpty())
            <div style="text-align:center;padding:48px;color:var(--text-light);">
                <div style="font-size:32px;margin-bottom:10px;">📋</div>
                <div>Belum ada reservasi yang dicatat</div>
            </div>
            @else
            <table class="table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Tamu</th>
                        <th>Kamar</th>
                        <th>Check-in</th>
                        <th>Check-out</th>
                        <th>Status</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reservations as $res)
                    <tr>
                        <td>
                            <a href="{{ route('reservations.show', $res) }}"
                                style="font-family:var(--font-display);font-weight:600;color:var(--terracotta);font-size:12px;text-decoration:none;">
                                {{ $res->booking_code }}
                            </a>
                        </td>
                        <td style="font-size:13px;">{{ $res->guest->full_name }}</td>
                        <td>
                            <span class="badge badge-sage">{{ $res->room->room_number }}</span>
                        </td>
                        <td style="font-size:12.5px;color:var(--text-mid);">{{ \Carbon\Carbon::parse($res->check_in_date)->format('d M Y') }}</td>
                        <td style="font-size:12.5px;color:var(--text-mid);">{{ \Carbon\Carbon::parse($res->check_out_date)->format('d M Y') }}</td>
                        <td>
                            @php
                            $statusMap = [
                                'confirmed'   => ['label'=>'Konfirmasi', 'class'=>'badge-terra'],
                                'checked_in'  => ['label'=>'Check-In',   'class'=>'badge-sage'],
                                'checked_out' => ['label'=>'Check-Out',  'class'=>''],
                                'cancelled'   => ['label'=>'Batal',      'class'=>''],
                                'no_show'     => ['label'=>'No Show',    'class'=>''],
                            ];
                            $s = $statusMap[$res->status] ?? ['label'=>$res->status,'class'=>''];
                            @endphp
                            <span class="badge {{ $s['class'] }}">{{ $s['label'] }}</span>
                        </td>
                        <td style="font-weight:600;font-family:var(--font-display);font-size:13px;color:var(--text-dark);">
                            Rp {{ number_format($res->total_amount, 0, ',', '.') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
        </div>
    </div>
</div>
@endsection
