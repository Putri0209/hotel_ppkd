<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReservationController extends Controller
{
    public function index(Request $request)
    {
        $query = Reservation::with(['guest', 'room.roomType', 'receptionist']);

        if ($request->status) {
            $query->where('status', $request->status);
        }
        if ($request->date_from) {
            $query->whereDate('check_in_date', '>=', $request->date_from);
        }
        if ($request->date_to) {
            $query->whereDate('check_in_date', '<=', $request->date_to);
        }
        if ($request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'like', "%$search%")
                  ->orWhereHas('guest', fn($g) => $g->where('full_name', 'like', "%$search%")
                                                     ->orWhere('id_number', 'like', "%$search%"));
            });
        }

        $reservations = $query->latest()->paginate(15)->withQueryString();
        return view('reservations.index', compact('reservations'));
    }

    public function create(Request $request)
    {
        $roomTypes     = RoomType::all();
        $selectedRoom  = $request->room_id ? Room::with('roomType')->find($request->room_id) : null;
        return view('reservations.create', compact('roomTypes', 'selectedRoom'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            // Data Tamu
            'full_name'       => 'required|string|max:255',
            'id_type'         => 'required|in:ktp,sim,paspor,kitas',
            'id_number'       => 'required|string|max:50',
            'gender'          => 'nullable|in:male,female',
            'date_of_birth'   => 'nullable|date',
            'nationality'     => 'nullable|string',
            'phone'           => 'required|string|max:20',
            'email'           => 'nullable|email|max:255',
            'address'         => 'nullable|string',
            'profession'            => 'nullable|string',
            'company'            => 'nullable|string',
            'member'        => 'nullable|string',
            // Data Reservasi
            'room_id'         => 'required|exists:rooms,id',
            'check_in_date'   => 'required|date',
            'check_out_date'  => 'required|date|after:check_in_date',
            'arrival_time'  => 'nullable|date_format:H:i',
            'person'      => 'required|integer|min:1',
            'purpose'         => 'required|in:leisure,business,family,honeymoon,other',
            'deposit_amount'  => 'nullable|numeric|min:0',
            'payment_method'  => 'nullable|in:cash,transfer,debit,credit',
            'payment_status'  => 'required|in:unpaid,dp,paid',
            'special_requests'=> 'nullable|string',
            'notes'           => 'nullable|string',
            'card_number'      => 'nullable|string|max:25',
            'card_holder_name' => 'nullable|string|max:100',
            'card_type'        => 'nullable|string|max:30',
            'card_expiry'      => 'nullable|string|max:7',
            'bank_transfer_alt'=> 'nullable|string|max:200',
            'card_signature'   => 'nullable|string',
            'deposit_box_number'  => 'nullable|string|max:50',
            'deposit_issued_by'   => 'nullable|string|max:100',
            'deposit_issued_date' => 'nullable|date',
        ]);

        DB::transaction(function () use ($validated, $request) {
            // Upsert guest by id_number
            $guest = Guest::updateOrCreate(
                ['id_number' => $validated['id_number']],
                [
                    'full_name'     => $validated['full_name'],
                    'id_type'       => $validated['id_type'],
                    'gender'        => $validated['gender'] ?? null,
                    'date_of_birth' => $validated['date_of_birth'] ?? null,
                    'nationality'   => $validated['nationality'] ?? 'Indonesia',
                    'phone'         => $validated['phone'],
                    'email'         => $validated['email'] ?? null,
                    'address'       => $validated['address'] ?? null,
                    'profession'          => $validated['profession'] ?? null,
                    'company'          => $validated['company'] ?? null,
                    'member'      => $validated['member'] ?? null,
                ]
            );

            $room       = Room::with('roomType')->findOrFail($validated['room_id']);
            $checkIn    = \Carbon\Carbon::parse($validated['check_in_date']);
            $checkOut   = \Carbon\Carbon::parse($validated['check_out_date']);
            $nights     = $checkIn->diffInDays($checkOut);
            $rate       = $room->roomType->price_per_night;
            $total      = $rate * $nights;

            Reservation::create([
                'guest_id'         => $guest->id,
                'room_id'          => $validated['room_id'],
                'receptionist_id'  => Auth::id(),
                'check_in_date'    => $validated['check_in_date'],
                'check_out_date'   => $validated['check_out_date'],
                'arrival_time'   => $validated['arrival_time'],
                'person'       => $validated['person'],
                'purpose'          => $validated['purpose'],
                'room_rate'        => $rate,
                'total_nights'     => $nights,
                'total_amount'     => $total,
                'deposit_amount'   => $validated['deposit_amount'] ?? 0,
                'payment_method'   => $validated['payment_method'] ?? null,
                'payment_status'   => $validated['payment_status'],
                'status'           => 'confirmed',
                'special_requests' => $validated['special_requests'] ?? null,
                'notes'            => $validated['notes'] ?? null,
                'card_number'      => $validated['card_number'] ?? null,
                'card_holder_name' => $validated['card_holder_name'] ?? null,
                'card_type'        => $validated['card_type'] ?? null,
                'card_expiry'      => $validated['card_expiry'] ?? null,
                'bank_transfer_alt'=> $validated['bank_transfer_alt'] ?? null,
                'card_signature'   => $validated['card_signature'] ?? null,
                'deposit_box_number'  => $validated['deposit_box_number'] ?? null,
                'deposit_issued_by'   => $validated['deposit_issued_by'] ?? null,
                'deposit_issued_date' => $validated['deposit_issued_date'] ?? null,
            ]);

            // Update status kamar
            $room->update(['status' => 'occupied']);
        });

        return redirect()->route('reservations.index')->with('success', 'Reservasi berhasil dibuat!');
    }

    public function show(Reservation $reservation)
    {
        $reservation->load(['guest', 'room.roomType', 'receptionist']);
        return view('reservations.show', compact('reservation'));
    }

    public function print(Reservation $reservation)
    {
        $reservation->load(['guest', 'room.roomType', 'receptionist']);
        return view('reservations.print', compact('reservation'));
    }

    public function edit(Reservation $reservation)
    {
        $reservation->load(['guest', 'room.roomType']);
        $roomTypes = RoomType::all();
        return view('reservations.edit', compact('reservation', 'roomTypes'));
    }

    public function update(Request $request, Reservation $reservation)
    {
        $validated = $request->validate([
            'status'          => 'required|in:confirmed,checked_in,checked_out,cancelled,no_show',
            'payment_method'  => 'nullable|in:cash,transfer,debit,credit',
            'payment_status'  => 'required|in:unpaid,dp,paid',
            'deposit_amount'  => 'nullable|numeric|min:0',
            'check_in_time'   => 'nullable|date_format:H:i',
            'check_out_time'  => 'nullable|date_format:H:i',
            'special_requests'=> 'nullable|string',
            'notes'           => 'nullable|string',
        ]);

        DB::transaction(function () use ($reservation, $validated) {
            $oldStatus = $reservation->status;
            $reservation->update($validated);

            // Update room status
            if ($validated['status'] === 'checked_out' || in_array($validated['status'], ['cancelled', 'no_show'])) {
                $reservation->room->update(['status' => 'available']);
            } elseif ($validated['status'] === 'checked_in') {
                $reservation->room->update(['status' => 'occupied']);
            }
        });

        return redirect()->route('reservations.show', $reservation)->with('success', 'Reservasi berhasil diperbarui.');
    }

    public function destroy(Reservation $reservation)
    {
        if (in_array($reservation->status, ['checked_in'])) {
            return back()->with('error', 'Reservasi yang sedang check-in tidak dapat dihapus.');
        }
        $reservation->room->update(['status' => 'available']);
        $reservation->delete();
        return redirect()->route('reservations.index')->with('success', 'Reservasi berhasil dihapus.');
    }
}
