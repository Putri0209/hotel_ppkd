@extends('layouts.app')
@section('title', 'Tambah Pengguna')

@section('content')
<div class="topbar">
    <div>
        <h1 class="page-title">Tambah Pengguna Baru</h1>
        <p class="page-subtitle">Buat akun admin atau resepsionis baru</p>
    </div>
    <a href="{{ route('users.index') }}" class="btn btn-secondary">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" width="16" height="16">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Kembali
    </a>
</div>

<div style="max-width:640px;">
    <form method="POST" action="{{ route('users.store') }}">
        @csrf
        <div class="card">
            <div class="section-header">
                <div class="section-icon terra">👤</div>
                <div>
                    <div class="section-title">Informasi Akun</div>
                    <div class="text-sm text-muted">Data login pengguna baru</div>
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group form-full">
                    <label class="form-label">Nama Lengkap <span class="required">*</span></label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}"
                        placeholder="NAMA LENGKAP" required
                        style="text-transform:uppercase;"
                        oninput="this.value=this.value.toUpperCase()">
                    <span class="text-sm text-muted" style="margin-top:4px;display:block;">Nama akan disimpan dalam huruf kapital</span>
                    @error('name')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group form-full">
                    <label class="form-label">Alamat Email <span class="required">*</span></label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}"
                        placeholder="email@grandsereno.com" required>
                    @error('email')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Role <span class="required">*</span></label>
                    <select name="role" class="form-control" required>
                        <option value="">-- Pilih Role --</option>
                        <option value="admin"        {{ old('role') == 'admin'        ? 'selected' : '' }}>👑 Admin</option>
                        <option value="receptionist" {{ old('role') == 'receptionist' ? 'selected' : '' }}>🧑‍💼 Resepsionis</option>
                    </select>
                    @error('role')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Status Akun</label>
                    <select name="is_active" class="form-control">
                        <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>✅ Aktif</option>
                        <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>🚫 Nonaktif</option>
                    </select>
                </div>
            </div>

            {{-- Password --}}
            <div style="border-top:1px solid var(--beige-mid);margin:20px 0;padding-top:20px;">
                <p style="font-size:12.5px;font-weight:600;color:var(--text-mid);margin-bottom:14px;text-transform:uppercase;letter-spacing:0.5px;">🔒 Password</p>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Password <span class="required">*</span></label>
                        <div style="position:relative;">
                            <input type="password" name="password" id="password" class="form-control"
                                placeholder="Minimal 8 karakter" required>
                            <button type="button" onclick="togglePass('password','eyePass')"
                                style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--text-light);">
                                <svg id="eyePass" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" width="16" height="16">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>
                        @error('password')<span class="form-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Konfirmasi Password <span class="required">*</span></label>
                        <div style="position:relative;">
                            <input type="password" name="password_confirmation" id="passConfirm" class="form-control"
                                placeholder="Ulangi password" required>
                            <button type="button" onclick="togglePass('passConfirm','eyeConfirm')"
                                style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--text-light);">
                                <svg id="eyeConfirm" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" width="16" height="16">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Password Strength --}}
                <div style="margin-top:6px;">
                    <div style="height:4px;border-radius:2px;background:var(--beige-mid);overflow:hidden;">
                        <div id="strengthBar" style="height:100%;width:0;border-radius:2px;transition:all 0.3s;"></div>
                    </div>
                    <span id="strengthText" style="font-size:11.5px;color:var(--text-light);"></span>
                </div>
            </div>

            <div style="display:flex;gap:10px;margin-top:8px;">
                <button type="submit" class="btn btn-primary">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" width="16" height="16">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                    </svg>
                    Buat Pengguna
                </button>
                <a href="{{ route('users.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
function togglePass(fieldId, eyeId) {
    const f = document.getElementById(fieldId);
    f.type = f.type === 'password' ? 'text' : 'password';
}

document.getElementById('password').addEventListener('input', function() {
    const v = this.value;
    const bar = document.getElementById('strengthBar');
    const txt = document.getElementById('strengthText');
    let score = 0;
    if (v.length >= 8) score++;
    if (/[A-Z]/.test(v)) score++;
    if (/[0-9]/.test(v)) score++;
    if (/[^A-Za-z0-9]/.test(v)) score++;

    const levels = [
        { w: '25%', c: '#e8736a', t: 'Lemah' },
        { w: '50%', c: '#f0a868', t: 'Cukup' },
        { w: '75%', c: '#c1a560', t: 'Kuat' },
        { w: '100%',c: 'var(--sage-dark)', t: 'Sangat Kuat' },
    ];
    if (v.length === 0) { bar.style.width = '0'; txt.textContent = ''; return; }
    const l = levels[score - 1] || levels[0];
    bar.style.width = l.w;
    bar.style.background = l.c;
    txt.textContent = l.t;
    txt.style.color = l.c;
});
</script>
@endpush
@endsection
