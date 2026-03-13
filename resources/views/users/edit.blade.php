@extends('layouts.app')
@section('title', 'Edit Pengguna — ' . $user->name)

@section('content')
<div class="topbar">
    <div>
        <h1 class="page-title">Edit Pengguna</h1>
        <p class="page-subtitle">Perbarui data akun {{ $user->name }}</p>
    </div>
    <a href="{{ route('users.index') }}" class="btn btn-secondary">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" width="16" height="16">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Kembali
    </a>
</div>

<div style="max-width:640px;">
    <form method="POST" action="{{ route('users.update', $user) }}">
        @csrf @method('PUT')
        <div class="card">
            {{-- User Header --}}
            <div style="display:flex;align-items:center;gap:14px;margin-bottom:24px;padding-bottom:20px;border-bottom:1px solid var(--beige-mid);">
                <div style="width:56px;height:56px;border-radius:50%;background:{{ $user->isAdmin() ? 'linear-gradient(135deg,var(--terracotta),var(--rose-dark))' : 'linear-gradient(135deg,var(--sage),var(--sage-dark))' }};display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:22px;flex-shrink:0;">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <div style="font-size:16px;font-weight:700;color:var(--text-dark);">{{ $user->name }}</div>
                    <div style="font-size:12.5px;color:var(--text-light);">{{ $user->email }}</div>
                    <div style="margin-top:5px;">
                        @if($user->is_active)
                        <span class="badge" style="background:rgba(138,158,126,0.15);color:var(--sage-dark);">● Aktif</span>
                        @else
                        <span class="badge" style="background:rgba(232,115,106,0.15);color:#c04040;">○ Nonaktif</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="section-header" style="margin-bottom:18px;">
                <div class="section-icon terra">✏️</div>
                <div>
                    <div class="section-title">Informasi Akun</div>
                    <div class="text-sm text-muted">Perbarui data pengguna</div>
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group form-full">
                    <label class="form-label">Nama Lengkap <span class="required">*</span></label>
                    <input type="text" name="name" class="form-control"
                        value="{{ old('name', $user->name) }}"
                        style="text-transform:uppercase;"
                        oninput="this.value=this.value.toUpperCase()"
                        required>
                    @error('name')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group form-full">
                    <label class="form-label">Alamat Email <span class="required">*</span></label>
                    <input type="email" name="email" class="form-control"
                        value="{{ old('email', $user->email) }}" required>
                    @error('email')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Role <span class="required">*</span></label>
                    <select name="role" class="form-control" required
                        {{ $user->id === auth()->id() ? 'disabled' : '' }}>
                        <option value="admin"        {{ old('role', $user->role) == 'admin'        ? 'selected' : '' }}>👑 Admin</option>
                        <option value="receptionist" {{ old('role', $user->role) == 'receptionist' ? 'selected' : '' }}>🧑‍💼 Resepsionis</option>
                    </select>
                    @if($user->id === auth()->id())
                    <input type="hidden" name="role" value="{{ $user->role }}">
                    <span class="text-sm text-muted" style="margin-top:4px;display:block;">Role tidak dapat diubah untuk akun sendiri</span>
                    @endif
                    @error('role')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Status Akun</label>
                    <select name="is_active" class="form-control"
                        {{ $user->id === auth()->id() ? 'disabled' : '' }}>
                        <option value="1" {{ old('is_active', $user->is_active ? '1' : '0') == '1' ? 'selected' : '' }}>✅ Aktif</option>
                        <option value="0" {{ old('is_active', $user->is_active ? '1' : '0') == '0' ? 'selected' : '' }}>🚫 Nonaktif</option>
                    </select>
                    @if($user->id === auth()->id())
                    <input type="hidden" name="is_active" value="{{ $user->is_active ? '1' : '0' }}">
                    @endif
                </div>
            </div>

            {{-- Password Section --}}
            <div style="border-top:1px solid var(--beige-mid);margin:20px 0;padding-top:20px;">
                <p style="font-size:12.5px;font-weight:600;color:var(--text-mid);margin-bottom:4px;text-transform:uppercase;letter-spacing:0.5px;">🔒 Ganti Password</p>
                <p style="font-size:12px;color:var(--text-light);margin-bottom:14px;">Kosongkan jika tidak ingin mengganti password</p>

                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Password Baru</label>
                        <div style="position:relative;">
                            <input type="password" name="password" id="newPass" class="form-control"
                                placeholder="Minimal 8 karakter">
                            <button type="button" onclick="togglePass('newPass')"
                                style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--text-light);">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" width="16" height="16">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>
                        @error('password')<span class="form-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Konfirmasi Password Baru</label>
                        <div style="position:relative;">
                            <input type="password" name="password_confirmation" id="passConf" class="form-control"
                                placeholder="Ulangi password baru">
                            <button type="button" onclick="togglePass('passConf')"
                                style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--text-light);">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" width="16" height="16">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div style="display:flex;gap:10px;margin-top:8px;">
                <button type="submit" class="btn btn-primary">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" width="16" height="16">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    Simpan Perubahan
                </button>
                <a href="{{ route('users.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
function togglePass(fieldId) {
    const f = document.getElementById(fieldId);
    f.type = f.type === 'password' ? 'text' : 'password';
}
</script>
@endpush
@endsection
