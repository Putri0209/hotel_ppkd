@extends('layouts.app')
@section('title', 'Manajemen Pengguna')

@section('content')
<div class="topbar">
    <div>
        <h1 class="page-title">Manajemen Pengguna</h1>
        <p class="page-subtitle">Kelola akun admin dan resepsionis sistem</p>
    </div>
    <a href="{{ route('users.create') }}" class="btn btn-primary">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" width="16" height="16">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
        </svg>
        Tambah Pengguna
    </a>
</div>

{{-- Stats Cards --}}
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:24px;">
    <div class="card" style="padding:18px 20px;">
        <div style="display:flex;align-items:center;gap:12px;">
            <div class="section-icon terra" style="width:40px;height:40px;font-size:16px;">👑</div>
            <div>
                <div style="font-size:22px;font-weight:700;font-family:var(--font-display);color:var(--brown-dark);">{{ $totalAdmin }}</div>
                <div style="font-size:12px;color:var(--text-light);">Admin</div>
            </div>
        </div>
    </div>
    <div class="card" style="padding:18px 20px;">
        <div style="display:flex;align-items:center;gap:12px;">
            <div class="section-icon sage" style="width:40px;height:40px;font-size:16px;">🧑‍💼</div>
            <div>
                <div style="font-size:22px;font-weight:700;font-family:var(--font-display);color:var(--brown-dark);">{{ $totalReceptionist }}</div>
                <div style="font-size:12px;color:var(--text-light);">Resepsionis</div>
            </div>
        </div>
    </div>
    <div class="card" style="padding:18px 20px;">
        <div style="display:flex;align-items:center;gap:12px;">
            <div class="section-icon" style="width:40px;height:40px;font-size:16px;background:rgba(138,158,126,0.15);border-radius:10px;">✅</div>
            <div>
                <div style="font-size:22px;font-weight:700;font-family:var(--font-display);color:var(--brown-dark);">{{ $totalActive }}</div>
                <div style="font-size:12px;color:var(--text-light);">Aktif</div>
            </div>
        </div>
    </div>
    <div class="card" style="padding:18px 20px;">
        <div style="display:flex;align-items:center;gap:12px;">
            <div class="section-icon rose" style="width:40px;height:40px;font-size:16px;">🚫</div>
            <div>
                <div style="font-size:22px;font-weight:700;font-family:var(--font-display);color:var(--brown-dark);">{{ $totalInactive }}</div>
                <div style="font-size:12px;color:var(--text-light);">Nonaktif</div>
            </div>
        </div>
    </div>
</div>

{{-- Filter Bar --}}
<div class="filter-bar">
    <form method="GET" action="{{ route('users.index') }}" style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap;width:100%;">
        <div class="form-group" style="flex:2;min-width:200px;margin:0;">
            <label class="form-label">Cari Pengguna</label>
            <input type="text" name="search" class="form-control"
                placeholder="Nama atau email..."
                value="{{ request('search') }}"
                style="text-transform:uppercase;">
        </div>
        <div class="form-group" style="min-width:150px;margin:0;">
            <label class="form-label">Role</label>
            <select name="role" class="form-control">
                <option value="">Semua Role</option>
                <option value="admin"        {{ request('role') == 'admin'        ? 'selected' : '' }}>Admin</option>
                <option value="receptionist" {{ request('role') == 'receptionist' ? 'selected' : '' }}>Resepsionis</option>
            </select>
        </div>
        <div class="form-group" style="min-width:150px;margin:0;">
            <label class="form-label">Status</label>
            <select name="status" class="form-control">
                <option value="">Semua Status</option>
                <option value="active"   {{ request('status') == 'active'   ? 'selected' : '' }}>Aktif</option>
                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
            </select>
        </div>
        <div style="display:flex;gap:8px;">
            <button type="submit" class="btn btn-primary">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" width="15" height="15">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                Cari
            </button>
            @if(request()->hasAny(['search','role','status']))
            <a href="{{ route('users.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </div>
    </form>
</div>

{{-- Table --}}
<div class="card" style="padding:0;overflow:hidden;">
    <table class="table">
        <thead>
            <tr>
                <th>Pengguna</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
                <th>Reservasi</th>
                <th>Bergabung</th>
                <th style="text-align:center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr>
                <td>
                    <div style="display:flex;align-items:center;gap:10px;">
                        <div style="width:36px;height:36px;border-radius:50%;background:{{ $user->isAdmin() ? 'linear-gradient(135deg,var(--terracotta),var(--rose-dark))' : 'linear-gradient(135deg,var(--sage),var(--sage-dark))' }};display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:14px;flex-shrink:0;">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <div>
                            <div style="font-weight:600;color:var(--text-dark);font-size:13.5px;">{{ $user->name }}</div>
                            @if($user->id === auth()->id())
                            <div style="font-size:11px;color:var(--sage-dark);">● Anda</div>
                            @endif
                        </div>
                    </div>
                </td>
                <td style="color:var(--text-mid);font-size:13px;">{{ $user->email }}</td>
                <td>
                    @if($user->isAdmin())
                    <span class="badge badge-terra">👑 Admin</span>
                    @else
                    <span class="badge badge-sage">🧑‍💼 Resepsionis</span>
                    @endif
                </td>
                <td>
                    @if($user->is_active)
                    <span class="badge" style="background:rgba(138,158,126,0.15);color:var(--sage-dark);">● Aktif</span>
                    @else
                    <span class="badge" style="background:rgba(232,115,106,0.15);color:#c04040;">○ Nonaktif</span>
                    @endif
                </td>
                <td>
                    <span style="font-family:var(--font-display);font-weight:600;color:var(--text-dark);">
                        {{ $user->reservations->count() ?? 0 }}
                    </span>
                    <span style="font-size:11px;color:var(--text-light);"> reservasi</span>
                </td>
                <td style="color:var(--text-light);font-size:12.5px;">{{ $user->created_at->format('d M Y') }}</td>
                <td>
                    <div style="display:flex;gap:6px;justify-content:center;">
                        <a href="{{ route('users.show', $user) }}" class="btn btn-secondary btn-sm" title="Detail">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" width="13" height="13">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </a>
                        <a href="{{ route('users.edit', $user) }}" class="btn btn-sage btn-sm" title="Edit">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" width="13" height="13">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </a>
                        @if($user->id !== auth()->id())
                        <form method="POST" action="{{ route('users.toggle-status', $user) }}">
                            @csrf
                            <button type="submit" class="btn btn-sm {{ $user->is_active ? 'btn-secondary' : 'btn-primary' }}"
                                title="{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}"
                                onclick="return confirm('{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }} pengguna ini?')">
                                @if($user->is_active)
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" width="13" height="13">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                                </svg>
                                @else
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" width="13" height="13">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                @endif
                            </button>
                        </form>
                        <form method="POST" action="{{ route('users.destroy', $user) }}"
                            onsubmit="return confirm('Hapus pengguna {{ $user->name }}? Jika memiliki data reservasi, akun akan dinonaktifkan.')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm" style="color:#c04040;border-color:rgba(232,115,106,0.4);" title="Hapus">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" width="13" height="13">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center;padding:48px;color:var(--text-light);">
                    <div style="font-size:32px;margin-bottom:12px;">👥</div>
                    <div style="font-size:14px;">Tidak ada pengguna ditemukan</div>
                    @if(request()->hasAny(['search','role','status']))
                    <a href="{{ route('users.index') }}" class="btn btn-secondary" style="margin-top:12px;">Reset Filter</a>
                    @endif
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($users->hasPages())
    <div style="padding:16px 20px;border-top:1px solid var(--beige-mid);">
        {{ $users->links() }}
    </div>
    @endif
</div>
@endsection
