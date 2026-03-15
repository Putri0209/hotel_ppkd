@extends('layouts.app')
@section('title', 'Buat Reservasi Baru')

@section('content')
<div class="topbar">
    <div>
        <h1 class="page-title">Formulir Reservasi</h1>
        <p class="page-subtitle">Isi data tamu dan detail reservasi kamar</p>
    </div>
    <a href="{{ route('reservations.index') }}" class="btn btn-secondary">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" width="16" height="16"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Kembali
    </a>
</div>

<form method="POST" action="{{ route('reservations.store') }}" id="reservationForm">
@csrf
<div style="display:grid;grid-template-columns:1fr 320px;gap:20px;align-items:start;">

    {{-- LEFT COLUMN: Form --}}
    <div style="display:flex;flex-direction:column;gap:20px;">
        {{-- SECTION 1: Data Reservasi --}}
        <div class="card">
             @if ($errors->any())
                        <div class="alert alert-danger">{{ $errors->first() }}</div>
                    @endif
            <div class="section-header">
                <div class="section-icon sage">🛏</div>
                <div>
                    <div class="section-title">Form Reservasi</div>
                    <div class="text-sm text-muted">Pilih kamar dan tanggal menginap</div>
                </div>
            </div>

            {{-- Cek Ketersediaan --}}
            <div style="background:var(--warm-beige);border-radius:10px;padding:16px;margin-bottom:18px;border:1px solid var(--beige-mid);">
                <p style="font-size:12.5px;font-weight:600;color:var(--text-mid);margin-bottom:12px;text-transform:uppercase;letter-spacing:0.5px;">🔍 Cek Ketersediaan Kamar</p>
                <div style="display:grid;grid-template-columns:1fr 1fr 1fr auto;gap:10px;align-items:end;">
                    <div class="form-group" style="margin:0;">
                        <label class="form-label">Check-in</label>
                        <input type="date" id="avail_checkin" class="form-control" min="{{ date('Y-m-d') }}">
                    </div>
                    <div class="form-group" style="margin:0;">
                        <label class="form-label">Check-out</label>
                        <input type="date" id="avail_checkout" class="form-control">
                    </div>
                    <div class="form-group" style="margin:0;">
                        <label class="form-label">Tipe Kamar</label>
                        <select id="avail_type" class="form-control">
                            <option value="">Semua Tipe</option>
                            @foreach(\App\Models\RoomType::all() as $rt)
                            <option value="{{ $rt->id }}">{{ $rt->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="button" id="btnCheck" class="btn btn-sage">Cek</button>
                </div>
                <div id="availableRooms" style="margin-top:14px;display:none;">
                    <p style="font-size:12px;color:var(--text-light);margin-bottom:8px;">Pilih kamar:</p>
                    <div id="roomList" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(110px,1fr));gap:8px;"></div>
                </div>
            </div>

            <input type="hidden" name="room_id" id="room_id" value="{{ old('room_id', $selectedRoom?->id) }}">

            @if($selectedRoom)
            <div id="selectedRoomDisplay" style="background:rgba(138,158,126,0.12);border-radius:10px;padding:12px 16px;margin-bottom:16px;border:1px solid var(--sage-light);">
                <p style="font-size:12.5px;font-weight:600;color:var(--sage-dark);">✓ Kamar Dipilih</p>
                <p style="font-size:14px;color:var(--text-dark);margin-top:3px;">
                    Kamar <strong>{{ $selectedRoom->room_number }}</strong> — {{ $selectedRoom->roomType->name }}
                    <span class="text-muted">({{ $selectedRoom->roomType->formatted_price }}/malam)</span>
                </p>
            </div>
            @else
            <div id="selectedRoomDisplay" style="display:none;background:rgba(138,158,126,0.12);border-radius:10px;padding:12px 16px;margin-bottom:16px;border:1px solid var(--sage-light);">
                <p style="font-size:12.5px;font-weight:600;color:var(--sage-dark);">✓ Kamar Dipilih</p>
                <p id="selectedRoomText" style="font-size:14px;color:var(--text-dark);margin-top:3px;"></p>
            </div>
            @endif

            @error('room_id')<span class="form-error" style="display:block;margin-bottom:10px;">{{ $message }}</span>@enderror

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Tanggal Check-in <span class="required">*</span></label>
                    <input type="date" name="check_in_date" id="check_in_date" class="form-control"
                        value="{{ old('check_in_date') }}" min="{{ date('Y-m-d') }}" required>
                    @error('check_in_date')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Tanggal Check-out <span class="required">*</span></label>
                    <input type="date" name="check_out_date" id="check_out_date" class="form-control"
                        value="{{ old('check_out_date') }}" required>
                    @error('check_out_date')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
    <label class="form-label">Waktu Kedatangan</label>
    <input type="time" name="arrival_time" class="form-control" value="{{ old('arrival_time') }}">
</div>

                <div class="form-group">
                    <label class="form-label">Jumlah Orang <span class="required">*</span></label>
                    <input type="number" name="person" class="form-control" value="{{ old('num_adults', 1) }}" min="1" max="10" required>
                </div>


                <div class="form-group form-full">
                    <label class="form-label">Tujuan Kedatangan</label>
                    <select name="purpose" class="form-control">
                        <option value="leisure"   {{ old('purpose') == 'leisure'   ? 'selected' : '' }}>🌴 Wisata / Liburan</option>
                        <option value="business"  {{ old('purpose') == 'business'  ? 'selected' : '' }}>💼 Bisnis / Perjalanan Dinas</option>
                        <option value="family"    {{ old('purpose') == 'family'    ? 'selected' : '' }}>👨‍👩‍👧 Kunjungan Keluarga</option>
                        <option value="honeymoon" {{ old('purpose') == 'honeymoon' ? 'selected' : '' }}>💍 Bulan Madu</option>
                        <option value="other"     {{ old('purpose') == 'other'     ? 'selected' : '' }}>Lainnya</option>
                    </select>
                </div>

                <div class="form-group form-full">
                    <label class="form-label">Permintaan Khusus</label>
                    <textarea name="special_requests" class="form-control" rows="2"
                        placeholder="CONTOH: KAMAR NON-SMOKING, TEMPAT TIDUR TWIN, DLL."
                        style="text-transform:uppercase;"
                        oninput="this.value=this.value.toUpperCase()">{{ old('special_requests') }}</textarea>
                </div>
            </div>
        </div>
        {{-- SECTION 2: Data Tamu --}}
        <div class="card">
            <div class="section-header">
                <div class="section-icon terra">👤</div>
                <div>
                    <div class="section-title">Data Tamu</div>
                    <div class="text-sm text-muted">Identitas dan informasi tamu</div>
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Nama Lengkap <span class="required">*</span></label>
                    <input type="text" name="full_name" class="form-control" value="{{ old('full_name') }}"
                        placeholder="SESUAI IDENTITAS RESMI" required
                        style="text-transform:uppercase;"
                        oninput="this.value=this.value.toUpperCase()">
                    @error('full_name')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Pekerjaan <span class="required">*</span></label>
                    <input type="text" name="profession" class="form-control" value="{{ old('full_name') }}"
                        placeholder="INPUT PEKERJAAN TAMU"
                        style="text-transform:uppercase;"
                        oninput="this.value=this.value.toUpperCase()">
                    @error('profession')<span class="form-error">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Perusahaan <span class="required">*</span></label>
                    <input type="text" name="company" class="form-control" value="{{ old('full_name') }}"
                        placeholder="INPUT PERUSAHAAN"
                        style="text-transform:uppercase;"
                        oninput="this.value=this.value.toUpperCase()">
                    @error('company')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Kebangsaan</label>
                    <input type="text" name="nationality" class="form-control" value="{{ old('nationality') }}"
                    placeholder="KEBANGSAAN"
                        style="text-transform:uppercase;"
                        oninput="this.value=this.value.toUpperCase()">
                </div>

                <div class="form-group">
                    <label class="form-label">Jenis Identitas <span class="required">*</span></label>
                    <select name="id_type" class="form-control" required>
                        <option value="">-- Pilih --</option>
                        <option value="ktp"    {{ old('id_type') == 'ktp'    ? 'selected' : '' }}>KTP</option>
                        <option value="paspor" {{ old('id_type') == 'paspor' ? 'selected' : '' }}>Paspor</option>
                    </select>
                    @error('id_type')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Nomor Identitas <span class="required">*</span></label>
                    <input type="number" name="id_number" class="form-control" value="{{ old('id_number') }}"
                        placeholder="NOMOR KTP / PASPOR" required
                        style="text-transform:uppercase;"
                        oninput="this.value=this.value.toUpperCase()">
                    @error('id_number')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Jenis Kelamin</label>
                    <select name="gender" class="form-control">
                        <option value="">-- Pilih --</option>
                        <option value="male"   {{ old('gender') == 'male'   ? 'selected' : '' }}>Laki-laki</option>
                        <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Tanggal Lahir</label>
                    <input type="date" name="date_of_birth" class="form-control" value="{{ old('date_of_birth') }}">
                </div>

                <div class="form-group">
                    <label class="form-label">Nomor Telepon <span class="required">*</span></label>
                    <input type="number" name="phone" class="form-control" value="{{ old('phone') }}"
                        placeholder="08XX-XXXX-XXXX" required
                        style="text-transform:uppercase;"
                        oninput="this.value=this.value.toUpperCase()">
                    @error('phone')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}"
                        placeholder="email@contoh.com">
                </div>

                <div class="form-group form-full">
                    <label class="form-label">Alamat</label>
                    <textarea name="address" class="form-control" placeholder="ALAMAT LENGKAP"
                        style="text-transform:uppercase;"
                        oninput="this.value=this.value.toUpperCase()">{{ old('address') }}</textarea>
                </div>

                <div class="form-group form-full">
                    <label class="form-label">No. Member</label>
                    <input type="number" name="member" class="form-control" value="{{ old('member') }}" placeholder="NO. MEMBER (JIKA ADA)"
                        style="text-transform:uppercase;"
                        oninput="this.value=this.value.toUpperCase()">
                </div>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px; margin-top:15px;">
    <div class="form-group">
        <label class="form-label">No. Kotak Deposit</label>
        <input type="number" name="deposit_box_number" class="form-control" value="{{ old('deposit_box_number') }}"
            placeholder="NO. KOTAK DEPOSIT" style="text-transform:uppercase;"
            oninput="this.value=this.value.toUpperCase()">
    </div>
    <div class="form-group">
        <label class="form-label">Dikeluarkan Oleh</label>
        <input type="text" name="deposit_issued_by" class="form-control" value="{{ old('deposit_issued_by') }}"
            placeholder="NAMA PETUGAS" style="text-transform:uppercase;"
            oninput="this.value=this.value.toUpperCase()">
    </div>
    <div class="form-group">
        <label class="form-label">Tanggal</label>
        <input type="date" name="deposit_issued_date" class="form-control" value="{{ old('deposit_issued_date') }}">
    </div>
</div>
        </div>



        {{-- SECTION 3: Pembayaran --}}
        <div class="card">
            <div class="section-header">
                <div class="section-icon rose">💳</div>
                <div>
                    <div class="section-title">Informasi Pembayaran</div>
                    <div class="text-sm text-muted">Metode dan status pembayaran</div>
                </div>
            </div>

            {{-- Pilihan Metode --}}
            <div style="display:flex;gap:10px;margin-bottom:20px;">
                @foreach(['cash'=>['label'=>'💵 Tunai','color'=>'var(--sage)'], 'transfer'=>['label'=>'🏦 Transfer','color'=>'var(--terracotta)'], 'debit'=>['label'=>'💳 Debit Card','color'=>'#6b7ec4']] as $val=>$opt)
                <label style="flex:1;cursor:pointer;">
                    <input type="radio" name="payment_method" value="{{ $val }}"
                        {{ old('payment_method', 'cash') == $val ? 'checked' : '' }}
                        class="payment-radio" style="display:none;">
                    <div class="payment-method-card {{ old('payment_method','cash') == $val ? 'selected' : '' }}"
                        data-method="{{ $val }}"
                        style="border:2px solid var(--beige-mid);border-radius:10px;padding:14px 10px;text-align:center;transition:all 0.2s;font-size:13px;font-weight:600;color:var(--text-mid);user-select:none;">
                        {{ $opt['label'] }}
                    </div>
                </label>
                @endforeach
            </div>

            {{-- Panel: Tunai --}}
            <div id="panel-cash" class="payment-panel" style="display:none;">
                <div style="background:rgba(138,158,126,0.1);border:1px solid rgba(138,158,126,0.3);border-radius:10px;padding:14px 16px;">
                    <p style="font-size:13px;color:var(--sage-dark);font-weight:600;">💵 Pembayaran Tunai</p>
                    <p style="font-size:12.5px;color:var(--text-light);margin-top:4px;">Tamu membayar langsung di kasir hotel. Pastikan nominal sesuai tagihan.</p>
                </div>
            </div>

            {{-- Panel: Transfer --}}
            <div id="panel-transfer" class="payment-panel" style="display:none;">
                <div style="background:rgba(193,122,90,0.08);border:1px solid rgba(193,122,90,0.3);border-radius:10px;padding:16px;">
                    <p style="font-size:12.5px;font-weight:700;color:var(--terracotta);margin-bottom:10px;text-transform:uppercase;letter-spacing:0.5px;">🏦 Rekening Tujuan Transfer</p>
                    <table style="width:100%;font-size:13px;border-collapse:collapse;">
                        <tr>
                            <td style="padding:4px 0;color:var(--text-light);width:130px;">Bank</td>
                            <td style="padding:4px 0;color:var(--text-light);">:</td>
                            <td style="padding:4px 0;font-weight:600;color:var(--text-dark);">Bank Mandiri</td>
                        </tr>
                        <tr>
                            <td style="padding:4px 0;color:var(--text-light);">No. Rekening</td>
                            <td style="padding:4px 0;color:var(--text-light);">:</td>
                            <td style="padding:4px 0;font-weight:700;color:var(--terracotta);font-family:var(--font-display);font-size:15px;letter-spacing:1px;">1234-5678-9012</td>
                        </tr>
                        <tr>
                            <td style="padding:4px 0;color:var(--text-light);">Atas Nama</td>
                            <td style="padding:4px 0;color:var(--text-light);">:</td>
                            <td style="padding:4px 0;font-weight:600;color:var(--text-dark);">PPKD HOTEL</td>
                        </tr>
                    </table>
                    <p style="font-size:11.5px;color:var(--text-light);margin-top:10px;border-top:1px solid rgba(193,122,90,0.2);padding-top:8px;">
                        Harap transfer sesuai nominal tagihan dan simpan bukti transfer untuk konfirmasi.
                    </p>
                </div>
            </div>

            {{-- Panel: Debit Card --}}
            <div id="panel-debit" class="payment-panel" style="display:none;">
                <div style="background:rgba(107,126,196,0.08);border:1px solid rgba(107,126,196,0.3);border-radius:10px;padding:16px;">
                    <p style="font-size:12.5px;font-weight:700;color:#4a5fa8;margin-bottom:14px;text-transform:uppercase;letter-spacing:0.5px;">💳 Informasi Kartu Debit</p>
                    <div class="form-grid">
                        <div class="form-group form-full">
                            <label class="form-label">Card Number</label>
                            <input type="text" name="card_number" class="form-control"
                                value="{{ old('card_number') }}"
                                placeholder="XXXX XXXX XXXX XXXX"
                                maxlength="19"
                                oninput="this.value=this.value.replace(/\D/g,'').replace(/(.{4})/g,'$1 ').trim().toUpperCase()">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Card Holder Name</label>
                            <input type="text" name="card_holder_name" class="form-control"
                                value="{{ old('card_holder_name') }}"
                                placeholder="NAMA SESUAI KARTU"
                                style="text-transform:uppercase;"
                                oninput="this.value=this.value.toUpperCase()">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Card Type</label>
                            <select name="card_type" class="form-control">
                                <option value="">-- Pilih --</option>
                                <option value="Visa"       {{ old('card_type') == 'Visa'       ? 'selected' : '' }}>Visa</option>
                                <option value="Mastercard" {{ old('card_type') == 'Mastercard' ? 'selected' : '' }}>Mastercard</option>
                                <option value="GPN"        {{ old('card_type') == 'GPN'        ? 'selected' : '' }}>GPN</option>
                                <option value="JCB"        {{ old('card_type') == 'JCB'        ? 'selected' : '' }}>JCB</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Expired Date (MM/YY)</label>
                            <input type="text" name="card_expiry" class="form-control"
                                value="{{ old('card_expiry') }}"
                                placeholder="MM/YY" maxlength="5"
                                oninput="let v=this.value.replace(/\D/g,'');if(v.length>=3)v=v.substring(0,2)+'/'+v.substring(2,4);this.value=v;">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Or by Bank Transfer to</label>
                            <input type="text" name="bank_transfer_alt" class="form-control"
                                value="{{ old('bank_transfer_alt') }}"
                                placeholder="Nama bank / no. rek alternatif"
                                style="text-transform:uppercase;"
                                oninput="this.value=this.value.toUpperCase()">
                        </div>
                        <div class="form-group form-full">
                            <label class="form-label">Card Holder Signature</label>
                            <div style="border:1px solid var(--beige-mid);border-radius:8px;background:#fff;padding:4px;">
                                <canvas id="signatureCanvas" width="100%" height="80"
                                    style="width:100%;height:80px;border-radius:6px;cursor:crosshair;display:block;touch-action:none;"></canvas>
                            </div>
                            <input type="hidden" name="card_signature" id="card_signature" value="{{ old('card_signature') }}">
                            <div style="display:flex;justify-content:flex-end;margin-top:6px;">
                                <button type="button" id="clearSignature" class="btn btn-secondary btn-sm">Hapus Tanda Tangan</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div style="margin-top:18px;" class="form-grid">
                <div class="form-group">
                    <label class="form-label">Status Pembayaran <span class="required">*</span></label>
                    <select name="payment_status" class="form-control" required>
                        <option value="unpaid" {{ old('payment_status') == 'unpaid' ? 'selected' : '' }}>Belum Bayar</option>
                        <option value="dp"     {{ old('payment_status') == 'dp'     ? 'selected' : '' }}>DP / Uang Muka</option>
                        <option value="paid"   {{ old('payment_status') == 'paid'   ? 'selected' : '' }}>Lunas</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Jumlah DP / Deposit (Rp)</label>
                    <input type="number" name="deposit_amount" class="form-control" value="{{ old('deposit_amount', 0) }}" min="0" step="50000" placeholder="0">
                </div>

                <div class="form-group form-full">
                    <label class="form-label">Catatan Internal</label>
                    <textarea name="notes" class="form-control" rows="2"
                        placeholder="CATATAN UNTUK STAF HOTEL..."
                        style="text-transform:uppercase;"
                        oninput="this.value=this.value.toUpperCase()">{{ old('notes') }}</textarea>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-lg" style="width:100%;justify-content:center;">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            Simpan Reservasi
        </button>
    </div>

    {{-- RIGHT COLUMN: Summary --}}
    <div style="position:sticky;top:24px;">
        <div class="card">
            <h3 class="card-title">Ringkasan Reservasi</h3>

            <div class="booking-summary">
                <div class="summary-row">
                    <span class="summary-label">Kamar</span>
                    <span class="summary-value" id="sum-room">—</span>
                </div>
                <div class="summary-row">
                    <span class="summary-label">Tipe</span>
                    <span class="summary-value" id="sum-type">—</span>
                </div>
                <div class="summary-row">
                    <span class="summary-label">Harga/Malam</span>
                    <span class="summary-value" id="sum-rate">—</span>
                </div>
                <div class="summary-row">
                    <span class="summary-label">Check-in</span>
                    <span class="summary-value" id="sum-checkin">—</span>
                </div>
                <div class="summary-row">
                    <span class="summary-label">Check-out</span>
                    <span class="summary-value" id="sum-checkout">—</span>
                </div>
                <div class="summary-row">
                    <span class="summary-label">Lama Menginap</span>
                    <span class="summary-value" id="sum-nights">—</span>
                </div>
                <div class="summary-row summary-total" style="padding-top:10px;margin-top:4px;">
                    <span class="summary-label">Total</span>
                    <span class="summary-value" id="sum-total">—</span>
                </div>
            </div>

            <div style="margin-top:16px;padding-top:16px;border-top:1px solid var(--beige-mid);">
                <p style="font-size:11.5px;color:var(--text-light);text-align:center;">Dicatat oleh: <strong>{{ auth()->user()->name }}</strong></p>
                <p style="font-size:11px;color:var(--text-light);text-align:center;margin-top:3px;">{{ now()->setTimezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</p>
            </div>
        </div>
    </div>
</div>
</form>

@push('scripts')
<script>
// ── Payment Method Toggle ──────────────────────────────
const methodColors = { cash: 'var(--sage)', transfer: 'var(--terracotta)', debit: '#6b7ec4' };

function switchPaymentMethod(method) {
    // Update card visual
    document.querySelectorAll('.payment-method-card').forEach(card => {
        const m = card.dataset.method;
        if (m === method) {
            card.style.borderColor = methodColors[m];
            card.style.background  = m === 'cash' ? 'rgba(138,158,126,0.1)'
                                   : m === 'transfer' ? 'rgba(193,122,90,0.1)'
                                   : 'rgba(107,126,196,0.1)';
            card.style.color = methodColors[m];
        } else {
            card.style.borderColor = 'var(--beige-mid)';
            card.style.background  = '';
            card.style.color       = 'var(--text-mid)';
        }
    });

    // Show correct panel
    document.querySelectorAll('.payment-panel').forEach(p => p.style.display = 'none');
    const panel = document.getElementById('panel-' + method);
    if (panel) {
        panel.style.display = 'block';
        if (method === 'debit') initSignatureCanvas();
    }
}

// Bind radio + card click
document.querySelectorAll('.payment-method-card').forEach(card => {
    card.addEventListener('click', function() {
        const method = this.dataset.method;
        const radio = document.querySelector(`input[name="payment_method"][value="${method}"]`);
        if (radio) radio.checked = true;
        switchPaymentMethod(method);
    });
});

// Init on page load (respect old() value)
const initialMethod = '{{ old('payment_method', 'cash') }}';
switchPaymentMethod(initialMethod || 'cash');

// ── Signature Canvas ───────────────────────────────────
let signatureInitialized = false;

function initSignatureCanvas() {
    if (signatureInitialized) return;
    signatureInitialized = true;

    const canvas = document.getElementById('signatureCanvas');
    if (!canvas) return;
    canvas.width  = canvas.offsetWidth;
    canvas.height = 80;

    const ctx = canvas.getContext('2d');
    ctx.strokeStyle = '#1a1a1a';
    ctx.lineWidth   = 1.8;
    ctx.lineCap     = 'round';
    ctx.lineJoin    = 'round';

    let drawing = false;
    let lastX = 0, lastY = 0;

    function getPos(e) {
        const rect = canvas.getBoundingClientRect();
        const src  = e.touches ? e.touches[0] : e;
        return { x: src.clientX - rect.left, y: src.clientY - rect.top };
    }

    function startDraw(e) { e.preventDefault(); drawing = true; const p = getPos(e); lastX = p.x; lastY = p.y; }
    function draw(e) {
        if (!drawing) return; e.preventDefault();
        const p = getPos(e);
        ctx.beginPath();
        ctx.moveTo(lastX, lastY);
        ctx.lineTo(p.x, p.y);
        ctx.stroke();
        lastX = p.x; lastY = p.y;
        document.getElementById('card_signature').value = canvas.toDataURL();
    }
    function stopDraw() { drawing = false; }

    canvas.addEventListener('mousedown',  startDraw);
    canvas.addEventListener('mousemove',  draw);
    canvas.addEventListener('mouseup',    stopDraw);
    canvas.addEventListener('mouseleave', stopDraw);
    canvas.addEventListener('touchstart', startDraw, { passive: false });
    canvas.addEventListener('touchmove',  draw,      { passive: false });
    canvas.addEventListener('touchend',   stopDraw);

    document.getElementById('clearSignature').addEventListener('click', function() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        document.getElementById('card_signature').value = '';
    });
}

// State
let selectedRoom = null;
@if($selectedRoom)
selectedRoom = {
    id: {{ $selectedRoom->id }},
    room_number: "{{ $selectedRoom->room_number }}",
    room_type: { name: "{{ $selectedRoom->roomType->name }}", price_per_night: {{ $selectedRoom->roomType->price_per_night }} }
};
@endif

// Format currency
function formatRp(n) {
    return 'Rp ' + parseInt(n).toLocaleString('id-ID');
}
function formatDate(d) {
    if (!d) return '—';
    const dt = new Date(d);
    return dt.toLocaleDateString('id-ID', { day:'2-digit', month:'short', year:'numeric' });
}

// Update summary panel
function updateSummary() {
    const ci = document.getElementById('check_in_date').value;
    const co = document.getElementById('check_out_date').value;

    document.getElementById('sum-checkin').textContent  = ci ? formatDate(ci) : '—';
    document.getElementById('sum-checkout').textContent = co ? formatDate(co) : '—';

    if (ci && co) {
        const diff = (new Date(co) - new Date(ci)) / (1000*60*60*24);
        document.getElementById('sum-nights').textContent = diff > 0 ? diff + ' malam' : '—';

        if (selectedRoom && diff > 0) {
            const rate  = selectedRoom.room_type.price_per_night;
            const total = rate * diff;
            document.getElementById('sum-room').textContent  = 'No. ' + selectedRoom.room_number;
            document.getElementById('sum-type').textContent  = selectedRoom.room_type.name;
            document.getElementById('sum-rate').textContent  = formatRp(rate);
            document.getElementById('sum-total').textContent = formatRp(total);
        }
    }
    if (selectedRoom) {
        document.getElementById('sum-room').textContent = 'No. ' + selectedRoom.room_number;
        document.getElementById('sum-type').textContent = selectedRoom.room_type.name;
        document.getElementById('sum-rate').textContent = formatRp(selectedRoom.room_type.price_per_night);
    }
}

// Check availability
document.getElementById('btnCheck').addEventListener('click', async () => {
    const ci   = document.getElementById('avail_checkin').value;
    const co   = document.getElementById('avail_checkout').value;
    const type = document.getElementById('avail_type').value;

    if (!ci || !co) { alert('Isi tanggal check-in dan check-out terlebih dahulu.'); return; }

    const btn = document.getElementById('btnCheck');
    btn.textContent = '...';
    btn.disabled = true;

    try {
        const params = new URLSearchParams({ check_in_date: ci, check_out_date: co });
        if (type) params.append('room_type_id', type);

        const res = await fetch(`/rooms/check-availability?${params}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });

        const data = await res.json();

        // Handle validation error response
        if (!res.ok) {
            const msg = data.error || data.message || 'Terjadi kesalahan validasi.';
            alert(msg);
            btn.textContent = 'Cek';
            btn.disabled = false;
            return;
        }

        const rooms = data;
        const list  = document.getElementById('roomList');
        list.innerHTML = '';

        if (rooms.length === 0) {
            list.innerHTML = '<p style="color:var(--text-light);font-size:12px;white-space:nowrap;width:max-content;">Tidak ada kamar yang tersedia di tanggal tersebut.</p>';
        } else {
            rooms.forEach(room => {
                const card = document.createElement('div');
                card.className = 'room-card available';
                card.style.cursor = 'pointer';
                card.innerHTML = `
                    <div class="room-number">${room.room_number}</div>
                    <div style="font-size:10px;color:var(--text-light);">${room.room_type.name}</div>
                    <div style="font-size:11px;color:var(--terracotta);margin-top:4px;">${formatRp(room.room_type.price_per_night)}</div>
                `;
                card.addEventListener('click', () => selectRoom(room, card));
                list.appendChild(card);
            });

            // Pre-fill dates
            if (ci) document.getElementById('check_in_date').value  = ci;
            if (co) document.getElementById('check_out_date').value = co;
            updateSummary();
        }
        document.getElementById('availableRooms').style.display = 'block';
    } catch(e) {
        console.error(e);
        alert('Gagal terhubung ke server. Pastikan Anda sudah login dan coba lagi.');
    } finally {
        btn.textContent = 'Cek';
        btn.disabled = false;
    }
});

function selectRoom(room, card) {
    // Remove previous selection
    document.querySelectorAll('#roomList .room-card').forEach(c => c.style.outline = 'none');
    card.style.outline = '2px solid var(--sage-dark)';

    selectedRoom = room;
    document.getElementById('room_id').value = room.id;

    const display = document.getElementById('selectedRoomDisplay');
    const text    = document.getElementById('selectedRoomText');
    if (text) text.innerHTML = `Kamar <strong>${room.room_number}</strong> — ${room.room_type.name} <span style="color:var(--text-light)">(${formatRp(room.room_type.price_per_night)}/malam)</span>`;
    display.style.display = 'block';
    updateSummary();
}

// Live date update
document.getElementById('check_in_date').addEventListener('change', () => {
    const ci = document.getElementById('check_in_date').value;
    document.getElementById('check_out_date').min = ci;
    updateSummary();
});
document.getElementById('check_out_date').addEventListener('change', updateSummary);

// Init summary if room pre-selected
if (selectedRoom) updateSummary();
</script>
@endpush
@endsection
