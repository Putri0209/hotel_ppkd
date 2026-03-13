<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservation Confirmation — {{ $reservation->booking_code }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 11pt;
            color: #1a1a1a;
            background: #fff;
        }

        .page {
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            padding: 18mm 18mm 14mm 18mm;
        }

        /* Header */
        .header {
            text-align: center;
            margin-bottom: 10px;
            padding-bottom: 6px;
        }
        .header img {
            width: 62px;
            height: 62px;
            margin-bottom: 4px;
        }
        .header .hotel-logo-placeholder {
            width: 62px;
            height: 62px;
            border-radius: 50%;
            border: 2px solid #2c4a8c;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 9pt;
            color: #2c4a8c;
            font-weight: bold;
            margin-bottom: 6px;
            text-align: center;
            line-height: 1.2;
        }
        .header h1 {
            font-size: 13pt;
            font-weight: bold;
            letter-spacing: 1px;
            color: #1a1a1a;
            margin-top: 4px;
        }

        hr.header-line {
            border: none;
            border-top: 1.5px solid #333;
            margin: 6px 0 10px 0;
        }

        /* Title */
        .doc-title {
            font-size: 11pt;
            font-weight: bold;
            margin-bottom: 10px;
        }

        /* Section divider */
        hr.section-line {
            border: none;
            border-top: 1px solid #555;
            margin: 8px 0;
        }

        /* Data rows */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 4px;
        }
        .data-table td {
            padding: 2.5px 0;
            vertical-align: top;
            font-size: 10.5pt;
        }
        .data-table td.label {
            width: 145px;
            color: #1a1a1a;
        }
        .data-table td.colon {
            width: 10px;
            color: #1a1a1a;
        }
        .data-table td.value {
            color: #1a1a1a;
            border-bottom: 1px solid #ccc;
            padding-bottom: 1px;
        }
        .data-table td.value.no-underline {
            border-bottom: none;
        }

        /* Two-column layout */
        .two-col {
            display: flex;
            gap: 20px;
        }
        .two-col .col-left  { flex: 1; }
        .two-col .col-right { width: 180px; }

        /* Section heading */
        .section-note {
            font-size: 9.5pt;
            color: #1a1a1a;
            margin: 8px 0 6px 0;
            line-height: 1.5;
        }

        /* Bank transfer area */
        .bank-area {
            margin: 6px 0 8px 0;
        }

        /* Credit card section */
        .cc-title {
            font-size: 10pt;
            font-style: italic;
            margin-bottom: 4px;
        }

        /* Cancellation policy */
        .policy-title {
            font-size: 10pt;
            font-style: italic;
            margin: 10px 0 4px 0;
        }
        .policy-list {
            padding-left: 20px;
            font-size: 9.5pt;
            line-height: 1.7;
        }

        /* Signature */
        .signature-area {
            margin-top: 20px;
            text-align: right;
            padding-right: 20px;
        }
        .signature-line {
            display: inline-block;
            width: 180px;
            border-bottom: 1px solid #333;
            margin-top: 40px;
        }

        /* Print button — hidden when printing */
        .print-actions {
            position: fixed;
            bottom: 30px;
            right: 30px;
            display: flex;
            gap: 10px;
            z-index: 999;
        }
        .btn-print {
            background: #2c4a8c;
            color: white;
            border: none;
            padding: 10px 22px;
            font-size: 13px;
            border-radius: 8px;
            cursor: pointer;
            font-family: Arial, sans-serif;
            box-shadow: 0 3px 12px rgba(0,0,0,0.2);
        }
        .btn-back {
            background: #fff;
            color: #333;
            border: 1px solid #ccc;
            padding: 10px 20px;
            font-size: 13px;
            border-radius: 8px;
            cursor: pointer;
            font-family: Arial, sans-serif;
            text-decoration: none;
            display: inline-block;
        }

        @media print {
            .print-actions { display: none !important; }
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .page { margin: 0; padding: 14mm 16mm 10mm 16mm; width: 100%; }
        }
    </style>
</head>
<body>

<div class="page">

    {{-- ===== HEADER ===== --}}
    <div class="header">
        <div class="hotel-logo-placeholder">GRAND<br>SERENO</div>
        <h1>GRAND SERENO HOTEL</h1>
    </div>
    <hr class="header-line">

    <div class="doc-title">Reservation Confirmation</div>
    <hr class="section-line">

    {{-- ===== SECTION 1: Booker Info ===== --}}
    <div class="two-col">
        <div class="col-left">
            <table class="data-table">
                <tr>
                    <td class="label">To.</td>
                    <td class="colon">:</td>
                    <td class="value">{{ strtoupper($reservation->guest->full_name) }}</td>
                </tr>
            </table>
            <br>
            <table class="data-table">
                <tr>
                    <td class="label">Company / Agent</td>
                    <td class="colon">:</td>
                    <td class="value">&nbsp;</td>
                </tr>
                <tr>
                    <td class="label">Booking No.</td>
                    <td class="colon">:</td>
                    <td class="value">{{ $reservation->booking_code }}</td>
                </tr>
                <tr>
                    <td class="label">Book By</td>
                    <td class="colon">:</td>
                    <td class="value">{{ strtoupper($reservation->receptionist->name) }}</td>
                </tr>
                <tr>
                    <td class="label">Phone</td>
                    <td class="colon">:</td>
                    <td class="value">{{ $reservation->guest->phone }}</td>
                </tr>
                <tr>
                    <td class="label">Email</td>
                    <td class="colon">:</td>
                    <td class="value">{{ $reservation->guest->email ?? '' }}</td>
                </tr>
            </table>
        </div>
        <div class="col-right">
            <table class="data-table">
                <tr>
                    <td class="label" style="width:55px;">Telp</td>
                    <td class="colon">:</td>
                    <td class="value">{{ $reservation->guest->phone }}</td>
                </tr>
                <tr>
                    <td class="label" style="width:55px;">Fax</td>
                    <td class="colon">:</td>
                    <td class="value">&nbsp;</td>
                </tr>
                <tr>
                    <td class="label" style="width:55px;">Email</td>
                    <td class="colon">:</td>
                    <td class="value">{{ $reservation->guest->email ?? '' }}</td>
                </tr>
                <tr>
                    <td class="label" style="width:55px;">Date</td>
                    <td class="colon">:</td>
                    <td class="value">{{ $reservation->created_at->format('d/m/Y') }}</td>
                </tr>
            </table>
        </div>
    </div>

    <hr class="section-line">

    {{-- ===== SECTION 2: Reservation Detail ===== --}}
    <table class="data-table">
        <tr>
            <td class="label">First Name</td>
            <td class="colon">:</td>
            <td class="value">{{ strtoupper($reservation->guest->full_name) }}</td>
        </tr>
        <tr>
            <td class="label">Arrival Date</td>
            <td class="colon">:</td>
            <td class="value">{{ $reservation->check_in_date->format('d F Y') }}</td>
        </tr>
        <tr>
            <td class="label">Departure Date</td>
            <td class="colon">:</td>
            <td class="value">{{ $reservation->check_out_date->format('d F Y') }}</td>
        </tr>
        <tr>
            <td class="label">Total Night</td>
            <td class="colon">:</td>
            <td class="value">{{ $reservation->total_nights }} Night(s)</td>
        </tr>
        <tr>
            <td class="label">Room/Unit Type</td>
            <td class="colon">:</td>
            <td class="value">{{ $reservation->room->roomType->name }} — Room No. {{ $reservation->room->room_number }}</td>
        </tr>
        <tr>
            <td class="label">Person Pax</td>
            <td class="colon">:</td>
            <td class="value">{{ $reservation->num_adults }} Adult(s){{ $reservation->num_children > 0 ? ', ' . $reservation->num_children . ' Child(ren)' : '' }}</td>
        </tr>
        <tr>
            <td class="label">Room Rate Net</td>
            <td class="colon">:</td>
            <td class="value">Rp {{ number_format($reservation->room_rate, 0, ',', '.') }} / Night &nbsp;&nbsp;|&nbsp;&nbsp; Total : Rp {{ number_format($reservation->total_amount, 0, ',', '.') }}</td>
        </tr>
    </table>

    <hr class="section-line">

    {{-- ===== SECTION 3: Payment Note ===== --}}
    <p class="section-note">
        Please guarantee this booking with credit card number with clear copy of the card both sides and card holder
        signature in the column provided the copy of credit card both sides should be faxed to hotel fax number.<br>
        Please settle your outstanding to or account:
    </p>

    <div class="bank-area">
        <table class="data-table">
            <tr>
                <td class="label" style="width:160px;">Bank Transfer</td>
                <td class="colon"></td>
                <td class="value no-underline"></td>
            </tr>
            <tr>
                <td class="label">Mandiri Account</td>
                <td class="colon">:</td>
                <td class="value">&nbsp;</td>
            </tr>
            <tr>
                <td class="label">Mandiri Name Account</td>
                <td class="colon">:</td>
                <td class="value">&nbsp;</td>
            </tr>
        </table>
    </div>

    <hr class="section-line">

    {{-- ===== SECTION 4: Credit Card / Transfer Detail ===== --}}
    @if($reservation->payment_method === 'transfer')
    <p class="cc-title">Pembayaran via Bank Transfer:</p>
    <table class="data-table">
        <tr>
            <td class="label">Bank</td>
            <td class="colon">:</td>
            <td class="value">Bank Mandiri</td>
        </tr>
        <tr>
            <td class="label">No. Rekening</td>
            <td class="colon">:</td>
            <td class="value">1234-5678-9012</td>
        </tr>
        <tr>
            <td class="label">Atas Nama</td>
            <td class="colon">:</td>
            <td class="value">GRAND SERENO HOTEL</td>
        </tr>
        <tr>
            <td class="label">Or by Bank Transfer to</td>
            <td class="colon">:</td>
            <td class="value">{{ $reservation->bank_transfer_alt ?? '&nbsp;' }}</td>
        </tr>
    </table>
    @else
    <p class="cc-title">Reservation guaranteed by the following credit card:</p>
    <table class="data-table">
        <tr>
            <td class="label">Card Number</td>
            <td class="colon">:</td>
            <td class="value">{{ $reservation->card_number ?? '&nbsp;' }}</td>
        </tr>
        <tr>
            <td class="label">Card holder name</td>
            <td class="colon">:</td>
            <td class="value">{{ $reservation->card_holder_name ?? ($reservation->payment_method === 'debit' ? strtoupper($reservation->guest->full_name) : '&nbsp;') }}</td>
        </tr>
        <tr>
            <td class="label">Card Type</td>
            <td class="colon">:</td>
            <td class="value">{{ $reservation->card_type ?? '&nbsp;' }}</td>
        </tr>
        <tr>
            <td class="label">Or by Bank Transfer to</td>
            <td class="colon">:</td>
            <td class="value">{{ $reservation->bank_transfer_alt ?? '&nbsp;' }}</td>
        </tr>
        <tr>
            <td class="label">Expired date/month/year</td>
            <td class="colon">:</td>
            <td class="value">{{ $reservation->card_expiry ?? '&nbsp;' }}</td>
        </tr>
        <tr>
            <td class="label">Card holder signature</td>
            <td class="colon">:</td>
            <td class="value" style="padding:0;border-bottom:1px solid #ccc;">
                @if($reservation->card_signature)
                <img src="{{ $reservation->card_signature }}" style="height:36px;max-width:220px;display:block;">
                @else
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                @endif
            </td>
        </tr>
    </table>
    @endif

    <hr class="section-line">

    {{-- ===== SECTION 5: Cancellation Policy ===== --}}
    <p class="policy-title">Cancellation policy:</p>
    <ol class="policy-list">
        <li>Please note that check in time is 02.00 pm and check out time 12.00 pm.</li>
        <li>All non guaranteed reservations will automatically be released on 6 pm.</li>
        <li>The Hotel will charge 1 night for guaranteed reservations that have not been canceling before the day of arrival. Please carefully note your cancellation number.</li>
    </ol>

    @if($reservation->special_requests)
    <div style="margin-top:10px;font-size:9.5pt;">
        <strong>Special Requests:</strong> {{ $reservation->special_requests }}
    </div>
    @endif

    {{-- ===== SIGNATURE ===== --}}
    <div class="signature-area">
        <div class="signature-line"></div>
    </div>

</div>

{{-- Print Actions --}}
<div class="print-actions">
    <a href="{{ route('reservations.show', $reservation) }}" class="btn-back">← Kembali</a>
    <button onclick="window.print()" class="btn-print">🖨 Print / Save PDF</button>
</div>

</body>
</html>
