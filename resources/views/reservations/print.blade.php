<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservation Confirmation — {{ $reservation->booking_code }}</title>
    <link rel="stylesheet" href="{{ asset('css/print.css') }}">
</head>
<body>
<div class="page">

    {{-- ═══ HEADER ═══ --}}
    <div class="header">
        <img src="{{asset('img/logo.jpeg')}}" alt="" width="120"><br>
        <span class="hotel-name">PPKD HOTEL</span><br>
    </div><br>

    <p style="font-size:11pt;font-weight:bold;margin-bottom:10px;">Reservation Confirmation</p>
    <hr class="hr-thin">

    {{-- ═══ SECTION 1 : To / Booker ═══ --}}
    <div class="hdr-wrap">
        <div class="hdr-left">
            <table class="dt" style="margin-bottom:5px;">
                <tr>
                    <td class="lbl">To.</td>
                    <td class="col">:</td>
                    <td class="val">{{ strtoupper($reservation->guest->full_name) }}</td>
                </tr>
            </table><br>
            <table class="dt">
                <tr>
                    <td class="lbl">Company / Agent</td>
                    <td class="col">:</td>
                    <td class="val">{{ $reservation->guest->company }}</td>
                </tr>
                <tr>
                    <td class="lbl">Booking No.</td>
                    <td class="col">:</td>
                    <td class="val">{{ $reservation->booking_code }}</td>
                </tr>
                <tr>
                    <td class="lbl">Book By</td>
                    <td class="col">:</td>
                    <td class="val">{{ strtoupper($reservation->receptionist->name) }}</td>
                </tr>
                <tr>
                    <td class="lbl">Phone</td>
                    <td class="col">:</td>
                    <td class="val">{{ $reservation->guest->phone }}</td>
                </tr>
                <tr>
                    <td class="lbl">Email</td>
                    <td class="col">:</td>
                    <td class="val">{{ $reservation->guest->email ?? '' }}&nbsp;</td>
                </tr>
            </table>
        </div>
        <div class="hdr-right">
            <table class="dt">
                <tr style="height:45px;">
                    <td class="lbl" colspan="3" style="border-bottom:none;"></td>
                </tr>
                <tr>
                    <td class="lbl">Telp</td>
                    <td class="col">:</td>
                    <td class="val">{{ $reservation->guest->phone }}</td>
                </tr>
                <tr>
                    <td class="lbl">Fax</td>
                    <td class="col">:</td>
                    <td class="val">&nbsp;</td>
                </tr>
                <tr>
                    <td class="lbl">Email</td>
                    <td class="col">:</td>
                    <td class="val">{{ $reservation->guest->email ?? '' }}&nbsp;</td>
                </tr>
                <tr>
                    <td class="lbl">Date</td>
                    <td class="col">:</td>
                    <td class="val">{{ $reservation->created_at->format('d/m/Y') }}</td>
                </tr>
            </table>
        </div>
    </div>
    <hr class="hr-thin">

    {{-- ═══ SECTION 2 : Reservation Detail ═══ --}}
    <table class="dt">
        <tr>
            <td class="lbl">First Name</td>
            <td class="col">:</td>
            <td class="val">{{ strtoupper($reservation->guest->full_name) }}</td>
        </tr>
        <tr>
            <td class="lbl">Arrival Date</td>
            <td class="col">:</td>
            <td class="val">{{ $reservation->check_in_date->format('d F Y') }} &nbsp;—&nbsp; {{ $reservation->arrival_time }} WIB</td>
        </tr>
        <tr>
            <td class="lbl">Departure Date :</td>
            <td class="col"></td>
            <td class="val">{{ $reservation->check_out_date->format('d F Y') }}</td>
        </tr>
        <tr>
            <td class="lbl">Total Night</td>
            <td class="col">:</td>
            <td class="val">{{ $reservation->total_nights }} Night(s)</td>
        </tr>
        <tr>
            <td class="lbl">Room/Unit Type</td>
            <td class="col">:</td>
            <td class="val">{{ $reservation->room->roomType->name }} &nbsp;—&nbsp; Room No. {{ $reservation->room->room_number }}</td>
        </tr>
        <tr>
            <td class="lbl">Person Pax</td>
            <td class="col">:</td>
            <td class="val">
                {{ $reservation->person }} Person
            </td>
        </tr>
        <tr>
            <td class="lbl">Room Rate Net :</td>
            <td class="col"></td>
            <td class="val">
                Rp {{ number_format($reservation->room_rate, 0, ',', '.') }} / Night
                &nbsp;—&nbsp;
                <strong>Total : Rp {{ number_format($reservation->total_amount, 0, ',', '.') }}</strong>
            </td>
        </tr>
    </table>
    <hr class="hr-thin">

    {{-- ═══ SECTION 3 : Payment note + Bank Transfer info ═══ --}}
    <p class="note">
        Please guarantee this booking with credit card number with clear copy of the card both sides and card holder
        signature in the column provided the copy of credit card both sides should be faxed to hotel fax number.<br>
        Please settle your outstanding to or account:
    </p>

    <table class="dt" style="margin-bottom:8px;">
        <tr>
            <td class="lbl">Bank Transfer</td>
            <td class="col"></td>
            <td class="val plain"></td>
        </tr>
        <tr>
            <td class="lbl">Mandiri Account</td>
            <td class="col">:</td>
            {{-- Isi nomor rekening jika metode transfer --}}
            <td class="val">
                @if($reservation->payment_method === 'transfer')
                    1234-5678-9012
                @endif
                &nbsp;
            </td>
        </tr>
        <tr>
            <td class="lbl">Mandiri Name Account</td>
            <td class="col">:</td>
            {{-- Isi nama rekening jika metode transfer --}}
            <td class="val">
                @if($reservation->payment_method === 'transfer')
                    PPKD HOTEL
                @endif
                &nbsp;
            </td>
        </tr>
    </table>
    <hr class="hr-thin">

    {{-- ═══ SECTION 4 : Credit Card / Payment Detail (conditional) ═══ --}}
    @if($reservation->payment_method === 'cash')
        <p style="font-size:9.5pt;font-style:italic;margin-bottom:5px;">Reservation guaranteed by the following credit card:</p>
        <table class="dt">
            <tr><td class="lbl">Card Number</td><td class="col">:</td><td class="val">&nbsp;</td></tr>
            <tr><td class="lbl">Card holder name</td><td class="col">:</td><td class="val">&nbsp;</td></tr>
            <tr><td class="lbl">Card Type</td><td class="col">:</td><td class="val">&nbsp;</td></tr>
            <tr><td class="lbl">Or by Bank Transfer to</td><td class="col">:</td><td class="val">&nbsp;</td></tr>
            <tr><td class="lbl">Expired date/month/year</td><td class="col">:</td><td class="val">&nbsp;</td></tr>
            <tr>
                <td class="lbl">Card holder signature</td>
                <td class="col">:</td>
                <td class="val" style="height:44px;">&nbsp;</td>
            </tr>
        </table>

    @elseif($reservation->payment_method === 'transfer')
        {{-- Transfer: section credit card dikosongkan, info rekening sudah di atas --}}
        <p style="font-size:9.5pt;font-style:italic;margin-bottom:5px;">Reservation guaranteed by the following credit card:</p>
        <table class="dt">
            <tr><td class="lbl">Card Number</td><td class="col">:</td><td class="val">&nbsp;</td></tr>
            <tr><td class="lbl">Card holder name</td><td class="col">:</td><td class="val">&nbsp;</td></tr>
            <tr><td class="lbl">Card Type</td><td class="col">:</td><td class="val">&nbsp;</td></tr>
            <tr><td class="lbl">Or by Bank Transfer to</td><td class="col">:</td><td class="val">&nbsp;</td></tr>
            <tr><td class="lbl">Expired date/month/year</td><td class="col">:</td><td class="val">&nbsp;</td></tr>
            <tr>
                <td class="lbl">Card holder signature</td>
                <td class="col">:</td>
                <td class="val" style="height:44px;">&nbsp;</td>
            </tr>
        </table>

    @else
        {{-- Debit Card --}}
        <p style="font-size:9.5pt;font-style:italic;margin-bottom:5px;">Reservation guaranteed by the following credit card:</p>
        <table class="dt">
            <tr>
                <td class="lbl">Card Number</td>
                <td class="col">:</td>
                <td class="val">{{ $reservation->card_number ?? '' }}&nbsp;</td>
            </tr>
            <tr>
                <td class="lbl">Card holder name</td>
                <td class="col">:</td>
                <td class="val">{{ $reservation->card_holder_name ?? strtoupper($reservation->guest->full_name) }}</td>
            </tr>
            <tr>
                <td class="lbl">Card Type</td>
                <td class="col">:</td>
                <td class="val">{{ $reservation->card_type ?? '' }}&nbsp;</td>
            </tr>
            <tr>
                <td class="lbl">Or by Bank Transfer to</td>
                <td class="col">:</td>
                <td class="val">{{ $reservation->bank_transfer_alt ?? '' }}&nbsp;</td>
            </tr>
            <tr>
                <td class="lbl">Expired date/month/year</td>
                <td class="col">:</td>
                <td class="val">{{ $reservation->card_expiry ?? '' }}&nbsp;</td>
            </tr>
            <tr>
                <td class="lbl">Card holder signature</td>
                <td class="col">:</td>
                <td class="val" style="height:20px; vertical-align:bottom; padding-bottom:2px;">
                    @if($reservation->card_signature)
                        <img src="{{ $reservation->card_signature }}" style="height:36px;max-width:220px;display:block;">
                    @endif
                </td>
            </tr>
        </table>
    @endif
    <hr class="hr-thin">

    {{-- ═══ SECTION 5 : Cancellation Policy ═══ --}}
    <p style="font-size:10pt;font-style:italic;margin-bottom:4px;">Cancellation policy:</p>
    <ol class="policy-ol">
        <li>Please note that check in time is 02.00 pm and check out time 12.00 pm.</li>
        <li>All non guaranteed reservations will automatically be released on 6 pm.</li>
        <li>The Hotel will charge 1 night for guaranteed reservations that have not been canceling before the day of arrival. Please carefully note your cancellation number.</li>
    </ol>

    @if($reservation->special_requests)
    <p style="font-size:9.5pt;margin-top:8px;"><strong>Special Requests :</strong> {{ $reservation->special_requests }}</p>
    @endif

    {{-- Signature line bottom-right --}}
    <div style="margin-top:28px;text-align:right;padding-right:16px;">
        <div style="display:inline-block;width:200px;text-align:center;">
    <div style="border-bottom:1px solid #333;margin-top:52px;margin-bottom:6px;"></div>
    <div style="font-size:10pt;">{{ strtoupper($reservation->guest->full_name) }}</div>
</div>
    </div>

</div>

{{-- Screen-only buttons --}}
<div class="print-bar">
    <a href="{{ route('reservations.show', $reservation) }}" class="btn-b">← Kembali</a>
    <button onclick="window.print()" class="btn-p">🖨&nbsp; Print / Save PDF</button>
</div>
</body>
</html>
